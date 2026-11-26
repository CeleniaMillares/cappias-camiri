<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Venta;
use App\Models\Producto;
use App\Models\Feria;
use App\Models\DetalleVenta;
use App\Models\Pago;
use App\Models\Parametro; //  IMPORTANTE
use App\Support\InsensitiveSearch;
use App\Events\VentaConfirmada;
use App\Notifications\PagoPendienteConfirmacion;
use App\Support\RoleNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class VentaController extends Controller
{
    public function index(Request $request) {
        /** @var \App\Models\Usuario $user */
        $user = Auth::user();
        $esGestion = $user->hasRole('Directiva');
        $soloMios = $request->boolean('mis') && $user->hasRole('Socio/Instructor');
        $esSocio = ($user->hasRole('Socio/Instructor') && ! $esGestion) || $soloMios;
        $idSocio = $user->id_usuario;
        $query = Venta::with([
            'directiva', 'feria',
            'detalles' => fn ($q) => $q->with('producto')->when($esSocio, fn ($q) => $q->whereHas('producto', fn ($p) => $p->where('id_usuario_socio', $idSocio))),
            'pagos' => fn ($q) => $q->orderByDesc('created_at'),
        ]);

        if ($esSocio) {
            $query->whereHas('detalles.producto', fn($q) => $q->where('id_usuario_socio', $idSocio));
        }
        if ($request->filled('fecha_inicio')) $query->whereDate('created_at', '>=', $request->fecha_inicio);
        if ($request->filled('fecha_fin')) $query->whereDate('created_at', '<=', $request->fecha_fin);
        if ($request->filled('estado')) $query->where('estado', $request->estado);
        if ($request->filled('origen')) {
            if ($request->origen === 'sede') $query->whereNull('id_feria');
            elseif ($request->origen === 'feria') $query->whereNotNull('id_feria');
        }
        if ($request->filled('producto')) {
            $query->whereHas('detalles.producto', function ($q) use ($request, $esSocio, $idSocio) {
                InsensitiveSearch::whereContains($q, 'nombre', $request->producto);
                if ($esSocio) $q->where('id_usuario_socio', $idSocio);
            });
        }

        $totalesQuery = clone $query;
        if ($esSocio) {
            $baseTotales = \App\Models\DetalleVenta::query()
                ->join('ventas', 'ventas.id_venta', '=', 'detalle_ventas.id_venta')
                ->join('productos', 'productos.id_producto', '=', 'detalle_ventas.id_producto')
                ->where('productos.id_usuario_socio', $idSocio)
                ->when($request->filled('fecha_inicio'), fn ($q) => $q->whereDate('ventas.created_at', '>=', $request->fecha_inicio))
                ->when($request->filled('fecha_fin'), fn ($q) => $q->whereDate('ventas.created_at', '<=', $request->fecha_fin))
                ->when($request->filled('estado'), fn ($q) => $q->where('ventas.estado', $request->estado))
                ->when($request->filled('origen') && $request->origen === 'sede', fn ($q) => $q->whereNull('ventas.id_feria'))
                ->when($request->filled('origen') && $request->origen === 'feria', fn ($q) => $q->whereNotNull('ventas.id_feria'))
                ->when($request->filled('producto'), function ($q) use ($request) {
                    InsensitiveSearch::whereContains($q, 'productos.nombre', $request->producto);
                });
            $totalFiltrado = round((float) (clone $baseTotales)->whereIn('ventas.estado', ['PAGADA', 'LIQUIDADA'])->sum('detalle_ventas.subtotal'), 2);
            $totalPendiente = round((float) (clone $baseTotales)->where('ventas.estado', 'PENDIENTE_PAGO')->sum('detalle_ventas.subtotal'), 2);
        } else {
            $totalFiltrado = (clone $totalesQuery)->whereIn('estado', ['PAGADA', 'LIQUIDADA'])->sum('total');
            $totalPendiente = (clone $totalesQuery)->where('estado', 'PENDIENTE_PAGO')->sum('total');
        }

        $orden = $request->input('orden', 'recientes');
        if ($orden === 'antiguos') {
            $query->orderBy('ventas.created_at', 'asc')->orderBy('ventas.id_venta', 'asc');
        } elseif ($orden === 'monto_desc') {
            $query->orderBy('ventas.total', 'desc')->orderByDesc('ventas.created_at');
        } elseif ($orden === 'monto_asc') {
            $query->orderBy('ventas.total', 'asc')->orderByDesc('ventas.created_at');
        } else {
            $query->orderByDesc('ventas.created_at')->orderByDesc('ventas.id_venta');
        }

        $ventas = $query->paginate(15)->withQueryString();

        if ($esSocio) {
            foreach ($ventas as $venta) {
                $venta->total_visible = round((float) $venta->detalles->sum('subtotal'), 2);
            }
        }

        return view('admin.ventas.index', compact('ventas', 'totalFiltrado', 'totalPendiente', 'orden'));
    }

    public function create() {
        $productos = Producto::with('socio')->where('activo', true)->where('stock_actual', '>', 0)->get();
        $hoy = now()->toDateString();
        $feriasActivas = Feria::query()
            ->whereDate('fecha', '<=', $hoy)
            ->where(function ($q) use ($hoy) {
                $q->where(function ($q) use ($hoy) {
                    $q->whereNotNull('fecha_fin')->whereDate('fecha_fin', '>=', $hoy);
                })->orWhere(function ($q) use ($hoy) {
                    $q->whereNull('fecha_fin')->whereDate('fecha', '=', $hoy);
                });
            })
            ->orderBy('fecha', 'desc')
            ->get();
        $feriasTerminadas = Feria::query()
            ->where(function ($q) use ($hoy) {
                $q->where(function ($q) use ($hoy) {
                    $q->whereNotNull('fecha_fin')->whereDate('fecha_fin', '<', $hoy);
                })->orWhere(function ($q) use ($hoy) {
                    $q->whereNull('fecha_fin')->whereDate('fecha', '<', $hoy);
                });
            })
            ->orderBy('fecha', 'desc')
            ->get();
        // Cargamos el QR oficial de la directiva
        $qr_oficial = Parametro::where('clave', 'qr_oficial')->value('valor')
            ?: Parametro::where('clave', 'qr_image_url')->value('valor');
        $qrImage = $qr_oficial;
        return view('admin.ventas.create', compact('productos', 'feriasActivas', 'feriasTerminadas', 'qrImage', 'qr_oficial'));
    }

    public function store(Request $request) {
        $request->validate([
            'id_feria' => 'nullable|exists:ferias,id_feria',
            'registro_tardio' => 'nullable|boolean',
            'metodo_pago' => 'required|in:EFECTIVO,QR,MIXTO',
            'monto_efectivo' => 'required_if:metodo_pago,MIXTO|nullable|numeric|min:0',
            'qr_alternativo' => 'nullable|image|max:2048',
            'productos' => 'required|array|min:1',
            'productos.*.id_producto' => 'required|exists:productos,id_producto',
            'productos.*.cantidad' => 'required|integer|min:1',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $feriaSeleccionada = null;
                if ($request->filled('id_feria')) {
                    $feriaSeleccionada = Feria::findOrFail($request->id_feria);
                    $hoy = now()->startOfDay();
                    $inicio = $feriaSeleccionada->fecha ? \Carbon\Carbon::parse($feriaSeleccionada->fecha)->startOfDay() : null;

                    if ($inicio && $inicio->gt($hoy)) {
                        throw ValidationException::withMessages([
                            'id_feria' => 'La feria seleccionada aún no ha iniciado.',
                        ]);
                    }

                    if ($feriaSeleccionada->estado === 'TERMINADO' && ! $request->boolean('registro_tardio')) {
                        throw ValidationException::withMessages([
                            'registro_tardio' => 'Para una feria finalizada debe confirmar que es un registro tardío.',
                        ]);
                    }
                }
                $productosAgrupados = collect($request->input('productos'))
                    ->groupBy('id_producto')
                    ->map(fn ($items) => $items->sum('cantidad'))
                    ->sortKeys();
                $productosBloqueados = collect();

                foreach ($productosAgrupados as $idProducto => $cantidadTotal) {
                    $producto = Producto::where('activo', true)
                        ->whereKey($idProducto)
                        ->lockForUpdate()
                        ->first();
                    if (!$producto) {
                        throw ValidationException::withMessages([
                            'productos' => 'Uno de los productos seleccionados ya no está disponible.',
                        ]);
                    }
                    if ($producto->stock_actual < $cantidadTotal) {
                        throw ValidationException::withMessages([
                            'productos' => "Stock insuficiente para: {$producto->nombre}. Disponible: {$producto->stock_actual}, solicitado: {$cantidadTotal}",
                        ]);
                    }

                    $productosBloqueados->put($idProducto, $producto);
                }

                $venta = Venta::create([
                    'id_feria' => $request->id_feria,
                    'id_usuario_directiva' => Auth::user()->id_usuario,
                    'total' => 0,
                    'estado' => 'PENDIENTE_PAGO',
                ]);

                $totalVenta = 0;
                foreach ($request->productos as $item) {
                    $producto = $productosBloqueados->get($item['id_producto']);
                    $subtotal = $producto->precio * $item['cantidad'];
                    $totalVenta += $subtotal;

                    DetalleVenta::create([
                        'id_venta' => $venta->id_venta,
                        'id_producto' => $producto->id_producto,
                        'cantidad' => $item['cantidad'],
                        'precio_unitario' => $producto->precio,
                        'subtotal' => $subtotal,
                    ]);
                }

                $venta->update(['total' => $totalVenta]);

                //  REGISTRO DE PAGOS
                $montoEfectivo = 0;
                if ($request->metodo_pago === 'EFECTIVO') { $montoEfectivo = $totalVenta; }
                elseif ($request->metodo_pago === 'MIXTO') { $montoEfectivo = $request->monto_efectivo; }

                if ($montoEfectivo > $totalVenta) {
                    throw ValidationException::withMessages([
                        'monto_efectivo' => 'El monto en efectivo no puede superar el total de la venta.',
                    ]);
                }

                $qrConfirmado = in_array($request->metodo_pago, ['QR', 'MIXTO'], true)
                    && $request->boolean('confirmar_qr');
                $estadoVenta = ($request->metodo_pago === 'EFECTIVO' || $qrConfirmado)
                    ? 'PAGADA'
                    : 'PENDIENTE_PAGO';
                $estadoPago = $estadoVenta === 'PAGADA' ? 'CONFIRMADO' : 'PENDIENTE';
                $qrTemporalPath = $request->file('qr_alternativo')?->store('qr_temporales', 'public');

                if ($montoEfectivo > 0) {
                    Pago::create([
                        'id_venta' => $venta->id_venta,
                        'monto' => $montoEfectivo,
                        'metodo' => 'EFECTIVO',
                        'estado' => $estadoPago,
                    ]);
                }

                if (in_array($request->metodo_pago, ['QR', 'MIXTO'], true)) {
                    $saldoQR = $totalVenta - $montoEfectivo;
                    if ($saldoQR > 0) {
                        Pago::create([
                            'id_venta' => $venta->id_venta,
                            'monto' => $saldoQR,
                            'metodo' => 'QR',
                            'comprobante_url' => $qrTemporalPath,
                            'estado' => $estadoPago,
                        ]);
                    }
                }

                $venta->update(['estado' => $estadoVenta]);

                if ($estadoVenta === 'PAGADA') {
                    event(new VentaConfirmada($venta));
                } else {
                    foreach ($productosAgrupados as $idProducto => $cantidadTotal) {
                        $productosBloqueados->get($idProducto)->decrement('stock_actual', $cantidadTotal);
                    }

                    $venta->update(['stock_procesado' => true]);
                    Log::info("Stock reservado para venta pendiente {$venta->id_venta}");
                    RoleNotifier::notifyRoleOnce('Directiva', new PagoPendienteConfirmacion('venta', '/admin/ventas'), ['origen' => 'venta']);
                }
            });

            return redirect('/admin/ventas')->with('success', 'Venta registrada correctamente.');
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function descargarRecibo($id_venta) {
        abort_unless(auth()->user()?->hasRole('Directiva'), 403);

        $venta = Venta::with(['detalles.producto', 'pagos', 'feria', 'directiva'])
            ->findOrFail($id_venta);

        $metodoPago = $venta->pagos->pluck('metodo')->filter()->unique()->implode(' + ');

        $recibo = [
            'titulo' => 'Recibo de Venta',
            'numero' => 'VENT-'.$venta->id_venta,
            'fecha' => $venta->created_at,
            'nombre' => $venta->feria->nombre ?? 'Venta en sede CAPPIAS',
            'identificador' => 'Registrado por: '.($venta->directiva->nombre ?? 'N/A'),
            'metodo_pago' => $metodoPago !== '' ? $metodoPago : 'N/A',
            'monto' => (float) $venta->total,
            'estado' => $venta->estado,
            'detalles' => $venta->detalles->map(fn ($detalle) => [
                'descripcion' => $detalle->producto->nombre ?? 'Producto',
                'cantidad' => $detalle->cantidad,
                'subtotal' => (float) $detalle->subtotal,
            ])->all(),
        ];

        return Pdf::loadView('pdf.recibo', compact('recibo'))
            ->setPaper('a4', 'portrait')
            ->download('recibo-venta-'.$venta->id_venta.'.pdf');
    }

    public function confirmarPago($id_venta) {
        $confirmada = DB::transaction(function () use ($id_venta) {
            $venta = Venta::whereKey($id_venta)->lockForUpdate()->firstOrFail();
            if (in_array($venta->estado, ['PAGADA', 'LIQUIDADA'], true)) {
                return false;
            }

            $pagos = Pago::where('id_venta', $venta->id_venta)
                ->lockForUpdate()
                ->get();
            $totalRegistrado = round((float) $pagos->sum('monto'), 2);
            $saldoSinRegistrar = round((float) $venta->total - $totalRegistrado, 2);

            if ($saldoSinRegistrar < 0) {
                return false;
            }

            if ($saldoSinRegistrar > 0) {
                Pago::create([
                    'id_venta' => $venta->id_venta,
                    'monto' => $saldoSinRegistrar,
                    'metodo' => 'QR',
                    'estado' => 'CONFIRMADO',
                ]);
            }

            Pago::where('id_venta', $venta->id_venta)
                ->where('estado', 'PENDIENTE')
                ->update(['estado' => 'CONFIRMADO']);

            $venta->update(['estado' => 'PAGADA']);
            event(new VentaConfirmada($venta));
            return true;
        });

        if (!$confirmada) {
            return back()->with('error', 'Esta venta ya está pagada.');
        }

        return back()->with('success', 'Pago confirmado. La venta está pagada y el stock descontado.');
    }
}