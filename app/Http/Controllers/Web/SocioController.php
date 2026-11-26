<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use App\Models\Socio;
use App\Models\Rol;
use App\Models\CuotaSocio;
use App\Models\Parametro;
use App\Notifications\PagoPendienteConfirmacion;
use App\Support\InsensitiveSearch;
use App\Support\RoleNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Carbon\Carbon;

class SocioController extends Controller
{
    public function index(Request $request) {
        /** @var \App\Models\Usuario $user */
        $user = Auth::user();
        if ($user->hasRole('Socio/Instructor') && ! $user->hasRole('Administrador') && ! $user->hasRole('Directiva')) {
            return redirect('/admin/mi-perfil-socio');
        }

        $buscar = $request->input('buscar');
        $orden = $request->input('orden', 'recientes');
        $sociosQuery = Socio::with(['usuario'])
            ->when($buscar, function($q) use ($buscar) {
                $q->where(function ($q) use ($buscar) {
                    $q->where(function ($q) use ($buscar) {
                        $q->whereHas('usuario', fn($q2) => InsensitiveSearch::whereContains($q2, 'nombre', $buscar));
                    })->orWhere(function ($q) use ($buscar) {
                        InsensitiveSearch::whereContains($q, 'ci', $buscar);
                    });
                });
            });

        if ($orden === 'antiguos') {
            $sociosQuery->orderBy('created_at', 'asc');
        } elseif ($orden === 'nombre_asc') {
            $sociosQuery->join('usuarios', 'socios.id_usuario', '=', 'usuarios.id_usuario')
                ->orderBy('usuarios.nombre', 'asc')
                ->select('socios.*');
        } else {
            $sociosQuery->orderByDesc('created_at');
        }

        $socios = $sociosQuery->paginate(15)->withQueryString();

        $mesActual = now()->format('Y-m');
        $socios->getCollection()->load(['cuotas' => fn ($q) => $q->where('estado', 'PENDIENTE')->orderByDesc('created_at')->orderByDesc('id_cuota')]);
        $sociosPagados = CuotaSocio::whereIn('id_socio', $socios->pluck('id_socio'))
            ->where('tipo', 'MENSUALIDAD')
            ->where('periodo', $mesActual)
            ->where('estado', 'CONFIRMADO')
            ->pluck('id_socio')
            ->flip();

        foreach ($socios as $socio) {
            $socio->pago_mes_actual = $sociosPagados->has($socio->id_socio);
            $cuotasPendientes = $socio->cuotas->where('estado', 'PENDIENTE')->values();
            $socio->setRelation('cuotasPendientes', $cuotasPendientes);
            $socio->totalPendiente = $cuotasPendientes->sum(fn ($cuota) => $cuota->monto - $cuota->monto_efectivo);
            $socio->totalAbonado = $cuotasPendientes->sum('monto_efectivo');
            $conceptos = [];
            $metodos = [];
            $periodosPendientes = [];

            foreach ($cuotasPendientes as $cuota) {
                if ($cuota->tipo === 'MATRICULA' && !in_array('Matrícula', $conceptos, true)) {
                    $conceptos[] = 'Matrícula';
                }
                if ($cuota->tipo === 'MENSUALIDAD' && $cuota->periodo) {
                    $periodosPendientes[] = $cuota->periodo;
                }
                if (!in_array($cuota->metodo, $metodos, true)) {
                    $metodos[] = $cuota->metodo;
                }
            }

            foreach (collect($periodosPendientes)->unique()->sort()->values() as $periodo) {
                $conceptos[] = ucfirst(Carbon::createFromFormat('Y-m', $periodo)->translatedFormat('F Y'));
            }

            $socio->conceptosPendientes = $conceptos;
            $socio->metodosPendientes = $metodos;
        }

        return view('admin.socios.index', compact('socios', 'buscar'));
    }

    public function create() {
        $montoInscripcion = Parametro::where('clave', 'monto_inscripcion')->value('valor') ?? 100;
        $qrImage = Parametro::where('clave', 'qr_image_url')->value('valor');
        return view('admin.socios.create', compact('montoInscripcion', 'qrImage'));
    }

    public function store(Request $request) {
        $montoInscripcion = Parametro::where('clave', 'monto_inscripcion')->value('valor') ?? 100;

        $request->validate([
            'nombre' => ['required', 'string', 'max:150', 'regex:/^[\pL\s\-]+$/u'],
            'correo' => 'required|email|unique:usuarios,correo',
            'contrasena' => 'required|min:6',
            'ci' => ['required', 'string', 'regex:/^[0-9]{7,8}$/', 'unique:socios,ci'],
            'telefono' => ['required', 'string', 'regex:/^[0-9]{7,8}$/'],
            'metodo_pago' => 'required|in:EFECTIVO,QR,MIXTO',
            'monto_efectivo' => [
                'required_if:metodo_pago,MIXTO',
                'nullable',
                'numeric',
                'min:0',
                'max:'.$montoInscripcion,
            ],
        ]);

        DB::transaction(function () use ($request, $montoInscripcion) {
            $rolSocio = Rol::where('nombre', 'Socio/Instructor')->first();

            $usuario = Usuario::create([
                'nombre' => $request->nombre,
                'correo' => $request->correo,
                'contrasena_hash' => Hash::make($request->contrasena),
                'activo' => true,
            ]);
            $usuario->roles()->attach($rolSocio->id_rol);

            $socio = Socio::create([
                'id_usuario' => $usuario->id_usuario,
                'ci' => $request->ci,
                'telefono' => $request->telefono,
                'direccion' => $request->direccion,
                'fecha_inscripcion' => now()->toDateString(),
                'estado' => 'ACTIVO'
            ]);

            $estado = ($request->metodo_pago === 'EFECTIVO' || $request->boolean('confirmar_qr'))
                ? 'CONFIRMADO'
                : 'PENDIENTE';

            $montoEfectivo = match ($request->metodo_pago) {
                'EFECTIVO' => $montoInscripcion,
                'MIXTO' => $request->monto_efectivo,
                default => 0,
            };

            CuotaSocio::create([
                'id_socio' => $socio->id_socio,
                'id_lote_pago' => (string) Str::uuid(),
                'tipo' => 'MATRICULA',
                'metodo' => $request->metodo_pago,
                'estado' => $estado,
                'monto' => $montoInscripcion,
                'monto_efectivo' => $montoEfectivo,
                'fecha_pago' => now()->toDateString(),
            ]);
        });

        if (($estado ?? null) === 'PENDIENTE') {
            RoleNotifier::notifyRoleOnce('Directiva', new PagoPendienteConfirmacion('matricula', '/admin/socios'), ['origen' => 'matricula']);
        }

        return redirect('/admin/socios')->with('success', 'Socio inscrito correctamente.');
    }
    public function createPagoMensual($id_socio) {
        $socio = Socio::with('usuario')->findOrFail($id_socio);
        $montoMensualidad = Parametro::where('clave', 'monto_mensualidad')->value('valor') ?? 50;
        $qrImage = Parametro::where('clave', 'qr_image_url')->value('valor');
        
        // Meses ya confirmados
        $mesesPagados = CuotaSocio::where('id_socio', $id_socio)
            ->where('tipo', 'MENSUALIDAD')
            ->where('estado', 'CONFIRMADO')
            ->pluck('periodo')
            ->toArray();
        
        // Saldo pendiente total (monto - monto_efectivo de cada cuota pendiente)
        $saldoPendienteTotal = CuotaSocio::where('id_socio', $id_socio)
            ->where('estado', 'PENDIENTE')
            ->get()
            ->sum(function($c) { return $c->monto - $c->monto_efectivo; });
        
        // Primer mes pendiente
        $fechaInscripcion = Carbon::parse($socio->fecha_inscripcion)->startOfMonth();
        $hoy = now()->startOfMonth();
        $primerMesPendiente = null;
        $cursor = $fechaInscripcion->copy();
        
        while ($cursor->lte($hoy)) {
            if (!in_array($cursor->format('Y-m'), $mesesPagados)) {
                $primerMesPendiente = $cursor->format('Y-m');
                break;
            }
            $cursor->addMonth();
        }
        
        if (!$primerMesPendiente) {
            $primerMesPendiente = now()->addMonth()->format('Y-m');
        }
        
        // Contar meses adeudados
        $mesesAdeudados = 0;
        $cursor = $fechaInscripcion->copy();
        while ($cursor->lte($hoy)) {
            if (!in_array($cursor->format('Y-m'), $mesesPagados)) {
                $mesesAdeudados++;
            }
            $cursor->addMonth();
        }
        
        // Timeline (desde inscripción hasta 12 meses futuro)
        $timeline = [];
        $cursor = $fechaInscripcion->copy();
        $fin = now()->copy()->addMonths(12);
        
        while ($cursor->lte($fin)) {
            $periodo = $cursor->format('Y-m');
            $timeline[] = [
                'periodo' => $periodo,
                'label' => ucfirst($cursor->translatedFormat('M Y')),
                'pagado' => in_array($periodo, $mesesPagados),
                'es_actual' => $cursor->format('Y-m') === now()->format('Y-m'),
                'es_futuro' => $cursor->gt($hoy),
            ];
            $cursor->addMonth();
        }
        
        return view('admin.socios.pago_mensual', compact(
            'socio', 'montoMensualidad', 'qrImage', 
            'mesesPagados', 'primerMesPendiente', 'timeline', 
            'mesesAdeudados', 'saldoPendienteTotal'
        ));
    }

    public function storePagoMensual(Request $request, $id_socio) {
        $request->validate([
            'periodo_inicio' => 'required|date_format:Y-m',
            'meses' => 'required|integer|min:1|max:120',
            'metodo_pago' => 'required|in:EFECTIVO,QR,MIXTO',
            'monto_efectivo' => 'required_if:metodo_pago,MIXTO|nullable|numeric|min:0',
        ]);

        $socio = Socio::findOrFail($id_socio);
        $montoMensualidad = Parametro::where('clave', 'monto_mensualidad')->value('valor') ?? 50;
        $meses = $request->meses;
        $totalPagar = $montoMensualidad * $meses;

        if ($request->metodo_pago === 'MIXTO') {
            $request->validate([
                'monto_efectivo' => 'required|numeric|min:0|max:'.$totalPagar,
            ]);
        }
        
        $esPagoConfirmado = ($request->metodo_pago === 'EFECTIVO' || $request->boolean('confirmar_qr'));
        $estado = $esPagoConfirmado ? 'CONFIRMADO' : 'PENDIENTE';
        $fechaInicio = Carbon::createFromFormat('Y-m', $request->periodo_inicio)->startOfMonth();
        
        // 🔥 Calcular cuánto es efectivo y cuánto QR por cada mes
        $efectivoTotal = 0;
        if ($request->metodo_pago === 'MIXTO') {
            $efectivoTotal = (float) $request->monto_efectivo;
        } elseif ($request->metodo_pago === 'EFECTIVO') {
            $efectivoTotal = $montoMensualidad * $meses;
        }
        $efectivoTotalCentavos = (int) round($efectivoTotal * 100);
        $efectivoPorMesCentavos = intdiv($efectivoTotalCentavos, $meses);
        $efectivoRestanteCentavos = $efectivoTotalCentavos;
        
        $creados = [];
        $saltados = [];
        $idLote = (string) Str::uuid();

        DB::transaction(function () use ($socio, $fechaInicio, $meses, $montoMensualidad, $request, $estado, $idLote, $efectivoPorMesCentavos, &$efectivoRestanteCentavos, &$creados, &$saltados) {
            $cursor = $fechaInicio->copy();
            $contador = 0;
            
            while ($contador < $meses) {
                $periodoActual = $cursor->format('Y-m');
                
                $existe = CuotaSocio::where('id_socio', $socio->id_socio)
                    ->where('tipo', 'MENSUALIDAD')
                    ->where('periodo', $periodoActual)
                    ->exists();
                
                if ($existe) {
                    $saltados[] = $periodoActual;
                } else {
                    $efectivoMesActualCentavos = $contador === $meses - 1
                        ? $efectivoRestanteCentavos
                        : min($efectivoPorMesCentavos, $efectivoRestanteCentavos);
                    $efectivoRestanteCentavos -= $efectivoMesActualCentavos;

                    CuotaSocio::create([
                        'id_socio' => $socio->id_socio,
                        'id_lote_pago' => $idLote,
                        'tipo' => 'MENSUALIDAD',
                        'metodo' => $request->metodo_pago,
                        'estado' => $estado,
                        'periodo' => $periodoActual,
                        'monto' => $montoMensualidad,
                        'monto_efectivo' => $efectivoMesActualCentavos / 100,
                        'fecha_pago' => now()->toDateString(),
                    ]);
                    $creados[] = $periodoActual;
                    $contador++;
                }
                $cursor->addMonth();
            }
        });

        $mensaje = count($creados) . ' mes(es) registrado(s).';
        if (count($saltados) > 0) {
            $mensaje .= ' Se omitieron ' . count($saltados) . ' ya registrados.';
        }
        if ($estado === 'PENDIENTE' && count($creados) > 0) {
            $mensaje .= ' Quedan pendientes de verificación QR.';
            RoleNotifier::notifyRoleOnce('Directiva', new PagoPendienteConfirmacion('mensualidad', '/admin/socios'), ['origen' => 'mensualidad']);
        }

        return redirect('/admin/socios')->with('success', $mensaje);
    }

    

    public function confirmarPago($id_cuota) {
        $confirmado = DB::transaction(function () use ($id_cuota) {
            $cuota = CuotaSocio::lockForUpdate()->findOrFail($id_cuota);

            if ($cuota->estado === 'CONFIRMADO') {
                return false;
            }

            $cuota->update(['estado' => 'CONFIRMADO']);

            return true;
        });

        return back()->with(
            'success',
            $confirmado ? 'Pago QR confirmado correctamente.' : 'Este pago ya estaba confirmado.'
        );
    }

    public function confirmarPendientes($id_socio) {
        $socio = Socio::findOrFail($id_socio);

        $cantidadConfirmada = DB::transaction(function () use ($socio) {
            $cuotasPendientes = $socio->cuotas()
                ->where('estado', 'PENDIENTE')
                ->lockForUpdate()
                ->get();

            if ($cuotasPendientes->isEmpty()) {
                return 0;
            }

            foreach ($cuotasPendientes as $cuota) {
                $cuota->update(['estado' => 'CONFIRMADO']);
            }

            return $cuotasPendientes->count();
        });

        if ($cantidadConfirmada === 0) {
            return back()->with('error', 'El socio no tiene pagos pendientes por confirmar.');
        }

        return redirect('/admin/socios')->with(
            'success',
            $cantidadConfirmada . ' pago(s) pendiente(s) confirmado(s) correctamente.'
        );
    }

    public function historial($id_socio) {
        $socio = Socio::with(['usuario'])->findOrFail($id_socio);
        $cuotas = $socio->cuotas()->orderBy('fecha_pago', 'desc')->orderBy('created_at', 'desc')->get();

        $lotes = $cuotas->groupBy(function ($cuota) {
            return $cuota->id_lote_pago ?: 'cuota-'.$cuota->id_cuota;
        })->map(function ($grupo) {
            $ordenadas = $grupo->sortBy('periodo')->values();
            $primera = $ordenadas->first();
            $periodos = $ordenadas->pluck('periodo')->filter()->values();
            $periodoResumen = '-';
            if ($periodos->count() === 1) {
                $periodoResumen = ucfirst(Carbon::createFromFormat('Y-m', $periodos->first())->translatedFormat('F Y'));
            } elseif ($periodos->count() > 1) {
                $periodoResumen = ucfirst(Carbon::createFromFormat('Y-m', $periodos->first())->translatedFormat('F Y'))
                    .' a '.ucfirst(Carbon::createFromFormat('Y-m', $periodos->last())->translatedFormat('F Y'));
            }

            $tipos = $ordenadas->pluck('tipo')->unique()->values();
            $tipo = $tipos->count() === 1 ? $tipos->first() : 'VARIOS';
            $metodos = $ordenadas->pluck('metodo')->unique()->values();
            $estados = $ordenadas->pluck('estado')->unique()->values();

            return (object) [
                'id_lote_pago' => $primera->id_lote_pago ?: $primera->id_cuota,
                'es_lote' => (bool) $primera->id_lote_pago,
                'fecha_pago' => $ordenadas->max('fecha_pago'),
                'tipo' => $tipo,
                'periodo_resumen' => $periodoResumen,
                'metodo' => $metodos->count() === 1 ? $metodos->first() : 'MIXTO',
                'estado' => $estados->count() === 1 ? $estados->first() : 'PARCIAL',
                'monto_total' => $ordenadas->sum('monto'),
                'cantidad' => $ordenadas->count(),
            ];
        })->values();

        return view('admin.socios.historial', compact('socio', 'cuotas', 'lotes'));
    }

    public function descargarRecibo($id_lote_pago) {
        $cuotas = CuotaSocio::with('socio.usuario')
            ->where('id_lote_pago', $id_lote_pago)
            ->orderBy('fecha_pago')
            ->orderBy('periodo')
            ->get();

        if ($cuotas->isEmpty()) {
            $cuota = CuotaSocio::with('socio.usuario')->findOrFail($id_lote_pago);
            $cuotas = collect([$cuota]);
        }

        $primera = $cuotas->first();
        $nombre = $primera->socio->usuario->nombre ?? 'N/A';
        $detalles = $cuotas->map(function ($cuota) {
            $concepto = $cuota->tipo === 'MENSUALIDAD'
                ? 'Mensualidad '.($cuota->periodo ? Carbon::createFromFormat('Y-m', $cuota->periodo)->translatedFormat('F Y') : '')
                : 'Matrícula de socio';
            return [
                'descripcion' => $concepto,
                'cantidad' => 1,
                'subtotal' => (float) $cuota->monto,
            ];
        })->values()->all();

        $titulo = $cuotas->count() > 1 ? 'RECIBO CONSOLIDADO DE PAGOS' : 'RECIBO DE PAGO';
        $metodos = $cuotas->pluck('metodo')->unique()->values();
        $estados = $cuotas->pluck('estado')->unique()->values();
        $conceptos = collect($detalles)->pluck('descripcion')->implode(', ');

        $recibo = [
            'titulo' => $titulo,
            'numero' => 'LOTE-'.substr((string) $id_lote_pago, 0, 8),
            'fecha' => $cuotas->sortByDesc('created_at')->first()?->created_at ?? $cuotas->max('fecha_pago'),
            'nombre' => $nombre,
            'identificador' => 'CI: '.($primera->socio->ci ?? 'N/A').' | Concepto: '.$conceptos,
            'metodo_pago' => $metodos->count() === 1 ? $metodos->first() : 'VARIOS',
            'monto' => (float) $cuotas->sum('monto'),
            'estado' => $estados->count() === 1 ? $estados->first() : 'PARCIAL',
            'detalles' => $detalles,
        ];

        return \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.recibo', compact('recibo'))
            ->setPaper('a4', 'portrait')
            ->download('recibo-lote-'.substr((string) $id_lote_pago, 0, 8).'.pdf');
    }
}
