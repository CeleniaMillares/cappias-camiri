<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Inscripcion;
use App\Models\PagoSocio;
use App\Models\Parametro;
use App\Models\Usuario;
use App\Models\Venta;
use App\Notifications\LiquidacionRegistrada;
use App\Support\InsensitiveSearch;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class PagoSocioController extends Controller
{
    public function index(Request $request)
    {
        /** @var \App\Models\Usuario $user */
        $user = Auth::user();

        $esGestion = $user->hasRole('Directiva');
        $soloMios = $request->boolean('mis') && $user->hasRole('Socio/Instructor');
        if (($user->hasRole('Socio/Instructor') && ! $esGestion) || $soloMios) {
            $pagos = PagoSocio::where('id_usuario_socio', $user->id_usuario)
                ->orderBy('created_at', 'desc')
                ->paginate(10)
                ->withQueryString();

            $vistaSocio = true;
            $saldos = null;
            $historial = $pagos;
            $buscar = null;
            $fechaInicio = null;
            $fechaFin = null;
            return view('admin.pagos_socios.index', compact('saldos', 'historial', 'buscar', 'fechaInicio', 'fechaFin', 'vistaSocio'));
        }

        $buscar = $request->input('buscar');
        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin = $request->input('fecha_fin');
        $params = $this->parametrosComision();

        $socios = Usuario::whereHas('roles', fn($q) => $q->where('nombre', 'Socio/Instructor'))
            ->when($buscar, fn($q) => InsensitiveSearch::whereContains($q, 'nombre', $buscar))
            ->orderBy('nombre')
            ->get(['id_usuario', 'nombre']);

        $saldos = $this->calcularSaldosPorSocios($socios->pluck('id_usuario')->all(), $params)
            ->filter(fn($item) => $item['saldo'] > 0)
            ->sortByDesc(fn ($item) => $item['ultima_fecha'] ?? '0000-00-00 00:00:00')
            ->values();

        $page = max(1, (int) $request->input('page', 1));
        $perPage = 10;
        $saldos = new LengthAwarePaginator(
            $saldos->forPage($page, $perPage)->values(),
            $saldos->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $historial = PagoSocio::with('socio:id_usuario,nombre')
            ->whereIn('estado', ['PAGADA', 'ANULADA'])
            ->when($buscar, function ($q) use ($buscar) {
                $q->whereHas('socio', fn($q2) => InsensitiveSearch::whereContains($q2, 'nombre', $buscar));
            })
            ->when($fechaInicio, fn($q) => $q->whereDate('created_at', '>=', $fechaInicio))
            ->when($fechaFin, fn($q) => $q->whereDate('created_at', '<=', $fechaFin))
            ->orderBy('created_at', 'desc')
            ->paginate(10, ['*'], 'historial_page')
            ->withQueryString();

        $vistaSocio = false;
        return view('admin.pagos_socios.index', compact('saldos', 'historial', 'buscar', 'fechaInicio', 'fechaFin', 'vistaSocio'));
    }

    public function create(Request $request, $id_usuario_socio)
    {
        $socio = Usuario::findOrFail($id_usuario_socio);
        $params = $this->parametrosComision();
        $incluirCursosNoTerminados = $request->boolean('incluir_cursos_no_terminados');
        $ingresos = $this->calcularIngresosSocio($id_usuario_socio, false, $params, $incluirCursosNoTerminados);
        $saldoPendiente = $ingresos['saldo_pendiente'];
        $ventas = $ingresos['ventas'];
        $inscripciones = $ingresos['inscripciones'];
        $inscripcionesNoTerminadas = $ingresos['inscripciones_no_terminadas'];
        $bruto = $ingresos['ventas_bruto'];
        $brutoCursos = $ingresos['cursos_bruto'];
        $comisionVentas = $ingresos['ventas_comision'];
        $comisionCursos = $ingresos['cursos_comision'];
        $brutoTotal = $ingresos['bruto_total'];
        $comisionTotal = $ingresos['comision_total'];
        $netoGenerado = $ingresos['neto_generado'];
        $comisionPorc = $ingresos['comision_venta'];
        $comisionCursoPorc = $ingresos['comision_curso'];
        $montoPagado = $ingresos['neto_pagado'];

        return view('admin.pagos_socios.create', compact(
            'socio', 'saldoPendiente', 'ventas', 'inscripciones', 'inscripcionesNoTerminadas', 'bruto', 'brutoCursos',
            'comisionVentas', 'comisionCursos', 'brutoTotal', 'comisionTotal',
            'comisionPorc', 'comisionCursoPorc', 'netoGenerado', 'montoPagado', 'incluirCursosNoTerminados'
        ));
    }

    public function store(Request $request, $id_usuario_socio)
    {
        $request->validate([
            'monto_pagar' => 'required|numeric|decimal:0,2|min:0.01',
            'metodo' => 'required|in:EFECTIVO,QR',
            'incluir_cursos_no_terminados' => 'nullable|boolean',
        ]);

        $params = $this->parametrosComision();
        $incluirCursosNoTerminados = $request->boolean('incluir_cursos_no_terminados');
        $resultado = DB::transaction(function () use ($request, $id_usuario_socio, $params, $incluirCursosNoTerminados) {
            $socio = Usuario::whereKey($id_usuario_socio)->lockForUpdate()->firstOrFail();
            $ingresos = $this->calcularIngresosSocio($socio->id_usuario, true, $params, $incluirCursosNoTerminados);
            $saldoPendiente = $ingresos['saldo_pendiente'];
            $montoNetoAbono = round((float) $request->monto_pagar, 2);

            if ($montoNetoAbono > $saldoPendiente) {
                return ['saldo' => $saldoPendiente];
            }
            if ($saldoPendiente <= 0) {
                return ['saldo' => $saldoPendiente];
            }

            $netoVentasAbonado = $ingresos['ventas_saldo'] > 0
                ? min($ingresos['ventas_saldo'], round($montoNetoAbono * $ingresos['ventas_saldo'] / $saldoPendiente, 2))
                : 0;
            $netoCursosAbonado = round($montoNetoAbono - $netoVentasAbonado, 2);
            if ($netoCursosAbonado > $ingresos['cursos_saldo']) {
                $netoCursosAbonado = $ingresos['cursos_saldo'];
                $netoVentasAbonado = round($montoNetoAbono - $netoCursosAbonado, 2);
            }

            $montoBrutoVentas = $netoVentasAbonado > 0 && $ingresos['ventas_saldo'] > 0
                ? round($netoVentasAbonado * $ingresos['ventas_bruto_saldo'] / $ingresos['ventas_saldo'], 2)
                : 0;
            $comisionVentasAbono = round($montoBrutoVentas - $netoVentasAbonado, 2);
            $montoBrutoCursos = $netoCursosAbonado > 0 && $ingresos['cursos_saldo'] > 0
                ? round($netoCursosAbonado * $ingresos['cursos_bruto_saldo'] / $ingresos['cursos_saldo'], 2)
                : 0;
            $comisionCursosAbono = round($montoBrutoCursos - $netoCursosAbonado, 2);
            $montoBrutoAbono = round($montoBrutoVentas + $montoBrutoCursos, 2);
            $comisionAbono = round($montoBrutoAbono - $montoNetoAbono, 2);
            $origen = $netoVentasAbonado > 0 && $netoCursosAbonado > 0
                ? 'MIXTO'
                : ($netoVentasAbonado > 0 ? 'VENTAS' : 'CURSOS');

            $pagoSocio = PagoSocio::create([
                'id_usuario_socio' => $socio->id_usuario,
                'periodo_inicio' => now()->startOfMonth(),
                'periodo_fin' => now(),
                'monto_bruto' => $montoBrutoAbono,
                'comision' => $comisionAbono,
                'monto_neto' => $montoNetoAbono,
                'origen' => $origen,
                'monto_bruto_ventas' => $montoBrutoVentas,
                'comision_ventas' => $comisionVentasAbono,
                'monto_bruto_cursos' => $montoBrutoCursos,
                'comision_cursos' => $comisionCursosAbono,
                'metodo' => $request->metodo,
                'estado' => 'PAGADA',
            ]);

            return ['saldo' => null, 'pago' => $pagoSocio, 'socio' => $socio];
        });

        if ($resultado['saldo'] !== null) {
            return back()->withErrors([
                'monto_pagar' => 'El monto no puede ser mayor al saldo pendiente. Saldo actual: Bs. '
                    . number_format(max(0, $resultado['saldo']), 2),
            ])->withInput();
        }

        if (($resultado['socio']->activo ?? false) && isset($resultado['pago'])) {
            $resultado['socio']->notify(new LiquidacionRegistrada($resultado['pago']));
        }

        return redirect('/admin/pagos-socios')->with('success', 'Pago registrado correctamente.');
    }

    private function parametrosComision(): array
    {
        return Cache::remember('parametros_comisiones_socios', 300, function () {
            return [
                'comision_venta' => (float) (Parametro::where('clave', 'comision_venta')->value('valor') ?? 5),
                'comision_curso' => (float) (Parametro::where('clave', 'comision_curso')->value('valor') ?? 20),
            ];
        });
    }

    private function calcularSaldosPorSocios(array $ids, array $params)
    {
        if (empty($ids)) {
            return collect();
        }

        $comisionVenta = $params['comision_venta'];
        $comisionCurso = $params['comision_curso'];

        $ventasBruto = DB::table('detalle_ventas')
            ->join('productos', 'productos.id_producto', '=', 'detalle_ventas.id_producto')
            ->join('ventas', 'ventas.id_venta', '=', 'detalle_ventas.id_venta')
            ->whereIn('productos.id_usuario_socio', $ids)
            ->where('ventas.estado', 'PAGADA')
            ->groupBy('productos.id_usuario_socio')
            ->selectRaw('productos.id_usuario_socio, COALESCE(SUM(detalle_ventas.subtotal),0) as bruto, MAX(ventas.created_at) as ultima_fecha')
            ->get()
            ->keyBy('id_usuario_socio');

        $cursos = DB::table('inscripciones')
            ->join('horario_cursos', 'horario_cursos.id_horario_curso', '=', 'inscripciones.id_horario_curso')
            ->join('cursos', 'cursos.id_curso', '=', 'horario_cursos.id_curso')
            ->leftJoin('pagos', function ($join) {
                $join->on('pagos.id_inscripcion', '=', 'inscripciones.id_inscripcion')
                    ->where('pagos.estado', '=', 'CONFIRMADO');
            })
            ->whereIn('cursos.id_usuario_instructor', $ids)
            ->where('inscripciones.estado', 'CONFIRMADA')
            ->where('cursos.estado', 'CERRADO')
            ->groupBy('cursos.id_usuario_instructor')
            ->selectRaw(
                'cursos.id_usuario_instructor, '
                . 'COALESCE(SUM(pagos.monto),0) as bruto, '
                . 'COALESCE(SUM(pagos.monto),0) * ? / 100 as comision, '
                . 'MAX(inscripciones.created_at) as ultima_fecha',
                [$comisionCurso]
            )
            ->get()
            ->keyBy('id_usuario_instructor');

        $pagos = DB::table('pagos_socios')
            ->whereIn('id_usuario_socio', $ids)
            ->where('estado', 'PAGADA')
            ->groupBy('id_usuario_socio')
            ->selectRaw(
                'id_usuario_socio, '
                . 'COALESCE(SUM(monto_bruto_ventas),0) as bruto_ventas, '
                . 'COALESCE(SUM(comision_ventas),0) as comision_ventas, '
                . 'COALESCE(SUM(monto_bruto_cursos),0) as bruto_cursos, '
                . 'COALESCE(SUM(comision_cursos),0) as comision_cursos, '
                . 'COALESCE(SUM(monto_neto),0) as neto'
            )
            ->get()
            ->keyBy('id_usuario_socio');

        $socios = Usuario::whereIn('id_usuario', $ids)->get(['id_usuario', 'nombre'])->keyBy('id_usuario');

        return collect($ids)->map(function ($id) use ($socios, $ventasBruto, $cursos, $pagos, $comisionVenta) {
            $vRow = $ventasBruto->get($id);
            $vBruto = round((float) ($vRow->bruto ?? 0), 2);
            $vComision = round($vBruto * $comisionVenta / 100, 2);
            $vNeto = max(0, round($vBruto - $vComision, 2));

            $cRow = $cursos->get($id);
            $cBruto = round((float) ($cRow->bruto ?? 0), 2);
            $cComision = round((float) ($cRow->comision ?? 0), 2);
            $cNeto = max(0, round($cBruto - $cComision, 2));

            $pRow = $pagos->get($id);
            $vBrutoPagado = round((float) ($pRow->bruto_ventas ?? 0), 2);
            $vComisionPagada = round((float) ($pRow->comision_ventas ?? 0), 2);
            $cBrutoPagado = round((float) ($pRow->bruto_cursos ?? 0), 2);
            $cComisionPagada = round((float) ($pRow->comision_cursos ?? 0), 2);

            $ventasSaldo = max(0, round($vNeto - round($vBrutoPagado - $vComisionPagada, 2), 2));
            $cursosSaldo = max(0, round($cNeto - round($cBrutoPagado - $cComisionPagada, 2), 2));
            $ultimaFecha = collect([$vRow->ultima_fecha ?? null, $cRow->ultima_fecha ?? null])->filter()->max();

            return [
                'socio' => $socios->get($id),
                'saldo' => round($ventasSaldo + $cursosSaldo, 2),
                'ventas_saldo' => $ventasSaldo,
                'cursos_saldo' => $cursosSaldo,
                'ultima_fecha' => $ultimaFecha,
            ];
        });
    }

    private function calcularIngresosSocio(string $idUsuarioSocio, bool $bloquearFilas = false, ?array $params = null, bool $incluirCursosNoTerminados = false): array
    {
        $params = $params ?? $this->parametrosComision();
        $comisionVenta = $params['comision_venta'];
        $comisionCurso = $params['comision_curso'];

        $ventasQuery = Venta::where('estado', 'PAGADA')
            ->whereHas('detalles.producto', fn($query) => $query->where('id_usuario_socio', $idUsuarioSocio))
            ->with('detalles.producto');
        if ($bloquearFilas) {
            $ventasQuery->lockForUpdate();
        }
        $ventas = $ventasQuery->get();

        $ventasBruto = 0;
        foreach ($ventas as $venta) {
            foreach ($venta->detalles as $detalle) {
                if ((string) $detalle->producto->id_usuario_socio === (string) $idUsuarioSocio) {
                    $ventasBruto += (float) $detalle->subtotal;
                }
            }
        }
        $ventasBruto = round($ventasBruto, 2);
        $ventasComision = round($ventasBruto * $comisionVenta / 100, 2);
        $ventasNetas = max(0, round($ventasBruto - $ventasComision, 2));

        $inscripcionesBaseQuery = Inscripcion::where('estado', 'CONFIRMADA')
            ->whereHas('horarioCurso.curso', fn($query) => $query->where('id_usuario_instructor', $idUsuarioSocio))
            ->with([
                'alumno',
                'horarioCurso.curso',
                'pagos' => fn($query) => $query->where('estado', 'CONFIRMADO'),
            ]);
        if ($bloquearFilas) {
            $inscripcionesBaseQuery->lockForUpdate();
        }
        $inscripcionesTodas = $inscripcionesBaseQuery->get();
        $inscripciones = $incluirCursosNoTerminados
            ? $inscripcionesTodas
            : $inscripcionesTodas->filter(fn ($ins) => ($ins->horarioCurso->curso->estado ?? null) === 'CERRADO')->values();
        $inscripcionesNoTerminadas = $inscripcionesTodas
            ->filter(fn ($ins) => ($ins->horarioCurso->curso->estado ?? null) !== 'CERRADO')
            ->values();

        $cursosBruto = 0;
        $cursosComision = 0;
        foreach ($inscripciones as $inscripcion) {
            $brutoInscripcion = round((float) $inscripcion->pagos->sum('monto'), 2);
            $cursosBruto += $brutoInscripcion;
            $cursosComision += round($brutoInscripcion * $comisionCurso / 100, 2);
        }
        $cursosBruto = round($cursosBruto, 2);
        $cursosComision = round($cursosComision, 2);
        $cursosNetos = max(0, round($cursosBruto - $cursosComision, 2));

        $brutoTotal = round($ventasBruto + $cursosBruto, 2);
        $comisionTotal = round($ventasComision + $cursosComision, 2);
        $netoGenerado = max(0, round($ventasNetas + $cursosNetos, 2));
        $pagosQuery = PagoSocio::where('id_usuario_socio', $idUsuarioSocio)->where('estado', 'PAGADA');
        if ($bloquearFilas) {
            $pagosQuery->lockForUpdate();
        }
        $pagos = $pagosQuery->get([
            'monto_bruto', 'comision', 'monto_neto',
            'monto_bruto_ventas', 'comision_ventas', 'monto_bruto_cursos', 'comision_cursos',
        ]);

        $ventasBrutoPagado = 0;
        $ventasComisionPagada = 0;
        $cursosBrutoPagado = 0;
        $cursosComisionPagada = 0;
        $netoPagado = 0;
        foreach ($pagos as $pago) {
            $ventasBrutoPagado += (float) ($pago->monto_bruto_ventas ?? $pago->monto_bruto);
            $ventasComisionPagada += (float) ($pago->comision_ventas ?? $pago->comision);
            $cursosBrutoPagado += (float) ($pago->monto_bruto_cursos ?? 0);
            $cursosComisionPagada += (float) ($pago->comision_cursos ?? 0);
            $netoPagado += (float) $pago->monto_neto;
        }

        $ventasNetasPagadas = round($ventasBrutoPagado - $ventasComisionPagada, 2);
        $cursosNetosPagados = round($cursosBrutoPagado - $cursosComisionPagada, 2);
        $ventasSaldo = max(0, round($ventasNetas - $ventasNetasPagadas, 2));
        $cursosSaldo = max(0, round($cursosNetos - $cursosNetosPagados, 2));
        $ventasBrutoSaldo = max(0, round($ventasBruto - $ventasBrutoPagado, 2));
        $cursosBrutoSaldo = max(0, round($cursosBruto - $cursosBrutoPagado, 2));
        $saldoPendiente = round($ventasSaldo + $cursosSaldo, 2);

        return [
            'ventas' => $ventas,
            'inscripciones' => $inscripciones,
            'inscripciones_no_terminadas' => $inscripcionesNoTerminadas,
            'ventas_bruto' => $ventasBruto,
            'ventas_comision' => $ventasComision,
            'ventas_netas' => $ventasNetas,
            'cursos_bruto' => $cursosBruto,
            'cursos_comision' => $cursosComision,
            'cursos_netos' => $cursosNetos,
            'bruto_total' => $brutoTotal,
            'comision_total' => $comisionTotal,
            'neto_generado' => $netoGenerado,
            'neto_pagado' => round($netoPagado, 2),
            'ventas_saldo' => $ventasSaldo,
            'cursos_saldo' => $cursosSaldo,
            'ventas_bruto_saldo' => $ventasBrutoSaldo,
            'cursos_bruto_saldo' => $cursosBrutoSaldo,
            'saldo_pendiente' => $saldoPendiente,
            'comision_venta' => $comisionVenta,
            'comision_curso' => $comisionCurso,
        ];
    }

    public function anular($id)
    {
        $anulada = DB::transaction(function () use ($id) {
            $pago = PagoSocio::whereKey($id)->lockForUpdate()->firstOrFail();
            if ($pago->estado !== 'PAGADA') {
                return false;
            }
            $pago->update(['estado' => 'ANULADA']);
            return true;
        });

        if (!$anulada) {
            return back()->with('error', 'Solo se pueden anular pagos a socios pagados.');
        }

        return back()->with('success', 'Pago a socio anulado correctamente.');
    }

    public function descargarRecibo($id)
    {
        $pago = PagoSocio::with('socio.socio')->findOrFail($id);
        $socioUsuario = $pago->socio;
        $ci = $socioUsuario->socio->ci ?? 'N/A';
        $periodoInicio = $pago->periodo_inicio ? \Carbon\Carbon::parse($pago->periodo_inicio)->startOfDay() : null;
        $periodoFin = $pago->periodo_fin ? \Carbon\Carbon::parse($pago->periodo_fin)->endOfDay() : null;
        $periodo = $periodoInicio && $periodoFin
            ? $periodoInicio->format('d/m/Y').' - '.$periodoFin->format('d/m/Y')
            : ($pago->created_at ? $pago->created_at->format('d/m/Y') : 'N/A');

        $params = $this->parametrosComision();
        $comisionVentaPorc = $params['comision_venta'];
        $comisionCursoPorc = $params['comision_curso'];

        $pagosAnteriores = PagoSocio::where('id_usuario_socio', $pago->id_usuario_socio)
            ->where('estado', 'PAGADA')
            ->where(function ($q) use ($pago) {
                $q->where('created_at', '<', $pago->created_at)
                    ->orWhere(function ($q2) use ($pago) {
                        $q2->where('created_at', '=', $pago->created_at)
                            ->where('id_pago_socio', '<', $pago->id_pago_socio);
                    });
            })
            ->get(['monto_bruto_ventas', 'comision_ventas', 'monto_bruto_cursos', 'comision_cursos']);

        $ventasPrevPagado = round((float) $pagosAnteriores->sum(fn ($p) => (float) ($p->monto_bruto_ventas ?? 0) - (float) ($p->comision_ventas ?? 0)), 2);
        $cursosPrevPagado = round((float) $pagosAnteriores->sum(fn ($p) => (float) ($p->monto_bruto_cursos ?? 0) - (float) ($p->comision_cursos ?? 0)), 2);
        $ventasBrutoActual = round(max(0, (float) ($pago->monto_bruto_ventas ?? 0)), 2);
        $ventasComisionActual = round(max(0, (float) ($pago->comision_ventas ?? 0)), 2);
        $ventasPagoActual = round(max(0, $ventasBrutoActual - $ventasComisionActual), 2);
        $cursosBrutoActual = round(max(0, (float) ($pago->monto_bruto_cursos ?? 0)), 2);
        $cursosComisionActual = round(max(0, (float) ($pago->comision_cursos ?? 0)), 2);
        $cursosPagoActual = round(max(0, $cursosBrutoActual - $cursosComisionActual), 2);

        $ventasQuery = Venta::where('estado', 'PAGADA')
            ->whereHas('detalles.producto', fn ($q) => $q->where('id_usuario_socio', $pago->id_usuario_socio))
            ->with(['detalles.producto']);
        if ($periodoFin) {
            $ventasQuery->where('created_at', '<=', $periodoFin);
        }
        $ventas = $ventasQuery->orderBy('created_at')->orderBy('id_venta')->get();

        $detalleVentas = [];
        $totalBrutoVentas = 0; $totalComisionVentas = 0; $totalNetoVentas = 0;
        $restantePrevVentas = $ventasPrevPagado;
        $restantePagoVentas = $ventasPagoActual;
        foreach ($ventas as $venta) {
            foreach ($venta->detalles as $detalle) {
                if ((string) ($detalle->producto->id_usuario_socio ?? '') !== (string) $pago->id_usuario_socio) continue;
                $bruto = round((float) $detalle->subtotal, 2);
                $comision = round($bruto * $comisionVentaPorc / 100, 2);
                $neto = round($bruto - $comision, 2);

                $cubiertoPrev = min($neto, max(0, $restantePrevVentas));
                $restantePrevVentas = round($restantePrevVentas - $cubiertoPrev, 2);
                $disponible = round($neto - $cubiertoPrev, 2);
                $netoEstaLiquidacion = round(min($disponible, max(0, $restantePagoVentas)), 2);
                $restantePagoVentas = round($restantePagoVentas - $netoEstaLiquidacion, 2);

                if ($netoEstaLiquidacion <= 0) continue;

                $factor = $neto > 0 ? ($netoEstaLiquidacion / $neto) : 0;
                $brutoLiq = round($bruto * $factor, 2);
                $netoLiq = $netoEstaLiquidacion;
                $comisionLiq = round($brutoLiq - $netoLiq, 2);

                $detalleVentas[] = [
                    'producto' => $detalle->producto->nombre ?? 'N/A',
                    'cantidad' => $detalle->cantidad,
                    'bruto' => $brutoLiq,
                    'comision' => $comisionLiq,
                    'neto' => $netoLiq,
                ];
                $totalBrutoVentas += $brutoLiq; $totalComisionVentas += $comisionLiq; $totalNetoVentas += $netoLiq;
            }
        }
        if (!empty($detalleVentas)) {
            $i = count($detalleVentas) - 1;
            $diffBruto = round($ventasBrutoActual - array_sum(array_column($detalleVentas, 'bruto')), 2);
            $diffNeto = round($ventasPagoActual - $totalNetoVentas, 2);
            if (abs($diffBruto) >= 0.01 || abs($diffNeto) >= 0.01) {
                $detalleVentas[$i]['bruto'] = round($detalleVentas[$i]['bruto'] + $diffBruto, 2);
                $detalleVentas[$i]['neto'] = round($detalleVentas[$i]['neto'] + $diffNeto, 2);
                $detalleVentas[$i]['comision'] = round($detalleVentas[$i]['bruto'] - $detalleVentas[$i]['neto'], 2);
            }
            $totalBrutoVentas = round(array_sum(array_column($detalleVentas, 'bruto')), 2);
            $totalNetoVentas = round(array_sum(array_column($detalleVentas, 'neto')), 2);
            $totalComisionVentas = round(array_sum(array_column($detalleVentas, 'comision')), 2);

            $diffComision = round($ventasComisionActual - $totalComisionVentas, 2);
            if (abs($diffComision) >= 0.01) {
                $detalleVentas[$i]['comision'] = round($detalleVentas[$i]['comision'] + $diffComision, 2);
                $detalleVentas[$i]['neto'] = round($detalleVentas[$i]['bruto'] - $detalleVentas[$i]['comision'], 2);
                $totalNetoVentas = round(array_sum(array_column($detalleVentas, 'neto')), 2);
                $totalComisionVentas = round(array_sum(array_column($detalleVentas, 'comision')), 2);
            }
        }

        $inscQuery = Inscripcion::where('estado', 'CONFIRMADA')
            ->whereHas('horarioCurso.curso', fn ($q) => $q->where('id_usuario_instructor', $pago->id_usuario_socio))
            ->with(['horarioCurso.curso', 'pagos' => fn ($q) => $q->where('estado', 'CONFIRMADO')]);
        if ($periodoFin) {
            $inscQuery->where('created_at', '<=', $periodoFin);
        }
        $inscripciones = $inscQuery->orderBy('created_at')->orderBy('id_inscripcion')->get();

        $detalleCursos = [];
        $totalBrutoCursos = 0; $totalComisionCursos = 0; $totalNetoCursos = 0;
        $restantePrevCursos = $cursosPrevPagado;
        $restantePagoCursos = $cursosPagoActual;
        foreach ($inscripciones as $ins) {
            $bruto = round((float) $ins->pagos->sum('monto'), 2);
            $comision = round($bruto * $comisionCursoPorc / 100, 2);
            $neto = round($bruto - $comision, 2);

            $cubiertoPrev = min($neto, max(0, $restantePrevCursos));
            $restantePrevCursos = round($restantePrevCursos - $cubiertoPrev, 2);
            $disponible = round($neto - $cubiertoPrev, 2);
            $netoEstaLiquidacion = round(min($disponible, max(0, $restantePagoCursos)), 2);
            $restantePagoCursos = round($restantePagoCursos - $netoEstaLiquidacion, 2);

            if ($netoEstaLiquidacion <= 0) continue;

            $factor = $neto > 0 ? ($netoEstaLiquidacion / $neto) : 0;
            $brutoLiq = round($bruto * $factor, 2);
            $netoLiq = $netoEstaLiquidacion;
            $comisionLiq = round($brutoLiq - $netoLiq, 2);
            $grupo = $ins->horarioCurso
                ? ($ins->horarioCurso->dia_semana.' '.\Carbon\Carbon::parse($ins->horarioCurso->hora_inicio)->format('H:i').'-'.\Carbon\Carbon::parse($ins->horarioCurso->hora_fin)->format('H:i'))
                : 'N/A';

            $detalleCursos[] = [
                'curso' => $ins->horarioCurso->curso->nombre ?? 'N/A',
                'grupo' => $grupo,
                'bruto' => $brutoLiq,
                'comision' => $comisionLiq,
                'neto' => $netoLiq,
            ];
            $totalBrutoCursos += $brutoLiq; $totalComisionCursos += $comisionLiq; $totalNetoCursos += $netoLiq;
        }
        if (!empty($detalleCursos)) {
            $i = count($detalleCursos) - 1;
            $diffBruto = round($cursosBrutoActual - array_sum(array_column($detalleCursos, 'bruto')), 2);
            $diffNeto = round($cursosPagoActual - $totalNetoCursos, 2);
            if (abs($diffBruto) >= 0.01 || abs($diffNeto) >= 0.01) {
                $detalleCursos[$i]['bruto'] = round($detalleCursos[$i]['bruto'] + $diffBruto, 2);
                $detalleCursos[$i]['neto'] = round($detalleCursos[$i]['neto'] + $diffNeto, 2);
                $detalleCursos[$i]['comision'] = round($detalleCursos[$i]['bruto'] - $detalleCursos[$i]['neto'], 2);
            }
            $totalBrutoCursos = round(array_sum(array_column($detalleCursos, 'bruto')), 2);
            $totalNetoCursos = round(array_sum(array_column($detalleCursos, 'neto')), 2);
            $totalComisionCursos = round(array_sum(array_column($detalleCursos, 'comision')), 2);

            $diffComision = round($cursosComisionActual - $totalComisionCursos, 2);
            if (abs($diffComision) >= 0.01) {
                $detalleCursos[$i]['comision'] = round($detalleCursos[$i]['comision'] + $diffComision, 2);
                $detalleCursos[$i]['neto'] = round($detalleCursos[$i]['bruto'] - $detalleCursos[$i]['comision'], 2);
                $totalNetoCursos = round(array_sum(array_column($detalleCursos, 'neto')), 2);
                $totalComisionCursos = round(array_sum(array_column($detalleCursos, 'comision')), 2);
            }
        }

        $data = [
            'pago' => $pago, 'socio' => $socioUsuario, 'ci' => $ci, 'periodo' => $periodo,
            'detalleVentas' => $detalleVentas, 'detalleCursos' => $detalleCursos,
            'totalBrutoVentas' => round($totalBrutoVentas, 2), 'totalComisionVentas' => round($totalComisionVentas, 2), 'totalNetoVentas' => round($totalNetoVentas, 2),
            'totalBrutoCursos' => round($totalBrutoCursos, 2), 'totalComisionCursos' => round($totalComisionCursos, 2), 'totalNetoCursos' => round($totalNetoCursos, 2),
            'totalComisiones' => round($totalComisionVentas + $totalComisionCursos, 2),
            'comisionVentaPorc' => $comisionVentaPorc, 'comisionCursoPorc' => $comisionCursoPorc,
        ];

        return Pdf::loadView('pdf.liquidacion_socio', $data)
            ->setPaper('a4', 'portrait')
            ->download('liquidacion-socio-'.$pago->id_pago_socio.'.pdf');
    }
}
