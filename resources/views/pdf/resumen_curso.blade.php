<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resumen Curso - {{ $curso->nombre }}</title>
    <style>
        body { font-family: Helvetica, Arial, sans-serif; font-size: 11px; color: #1e293b; margin: 0; }
        .header { border-bottom: 3px solid #1d4ed8; padding-bottom: 10px; margin-bottom: 14px; }
        .brand { font-size: 18px; font-weight: bold; }
        .sub { font-size: 10px; color: #64748b; }
        h1 { color: #1d4ed8; margin: 6px 0 4px; font-size: 17px; }
        .meta { color: #64748b; margin-bottom: 12px; font-size: 10px; }
        .cards { width: 100%; margin-bottom: 14px; }
        .card { display: inline-block; width: 22%; border: 1px solid #cbd5e1; padding: 8px; margin-right: 1%; vertical-align: top; }
        .label { font-size: 9px; color: #64748b; text-transform: uppercase; font-weight: bold; }
        .value { font-size: 13px; font-weight: bold; }
        .grupo { margin-bottom: 14px; }
        .grupo-title { background: #eff6ff; border: 1px solid #bfdbfe; padding: 6px 8px; font-weight: bold; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #cbd5e1; padding: 5px 7px; text-align: left; }
        th { background: #1e293b; color: #fff; font-size: 10px; }
        .num { text-align: right; }
        .empty { padding: 8px; border: 1px solid #cbd5e1; border-top: 0; color: #64748b; }
    </style>
</head>
<body>
    <div class="header">
        @if(file_exists(public_path('img/logo_cappias.png')))
            <img src="{{ public_path('img/logo_cappias.png') }}" style="max-height:50px; max-width:130px; float:left; margin-right:10px;" alt="Logo">
        @endif
        <div class="brand">CAPPIAS Camiri</div>
        <div class="sub">Control de pagos y operaciones</div>
        <h1>Resumen de Curso: {{ $curso->nombre }}</h1>
        <div class="meta">Instructor: {{ $curso->instructor->nombre ?? 'N/A' }} | Estado: {{ $curso->estado }} | Fecha de emisión: {{ now()->timezone('America/La_Paz')->format('d/m/Y H:i') }}</div>
    </div>

    <div class="cards">
        <div class="card"><div class="label">Inscritos</div><div class="value">{{ $totalInscritos }}</div></div>
        <div class="card"><div class="label">Recaudado</div><div class="value">Bs. {{ number_format($totalRecaudado, 2) }}</div></div>
        <div class="card"><div class="label">CAPPIAS {{ number_format($comisionCursoPorc ?? 20, 0) }}%</div><div class="value">Bs. {{ number_format($comisionCappias, 2) }}</div></div>
        <div class="card"><div class="label">Neto instructor {{ number_format($netoInstructorPorc ?? (100 - ($comisionCursoPorc ?? 20)), 0) }}%</div><div class="value">Bs. {{ number_format($netoInstructor, 2) }}</div></div>
    </div>

    @foreach($curso->horarios as $horario)
        @php
            $grupoIns = ($inscripcionesPorHorario[$horario->id_horario_curso] ?? collect());
            $grupoNombre = $horario->dia_semana.' '.\Carbon\Carbon::parse($horario->hora_inicio)->format('H:i').'-'.\Carbon\Carbon::parse($horario->hora_fin)->format('H:i');
        @endphp
        <div class="grupo">
            <div class="grupo-title">Grupo: {{ $grupoNombre }} | Cupo: {{ $horario->cupo_maximo }} | Inscritos: {{ $grupoIns->count() }}</div>
            <table>
                <thead><tr><th>Nombre</th><th>CI</th><th>Estado inscripción</th><th>Método / Detalle de pago</th><th class="num">Pagado confirmado</th><th class="num">Saldo</th></tr></thead>
                <tbody>
                    @forelse($grupoIns as $ins)
                        @php
                            $pagado = (float) $ins->pagos->where('estado','CONFIRMADO')->sum('monto');
                            $costo = (float) ($curso->costo ?? 0);
                            $saldo = max(0, round($costo - $pagado, 2));
                            $detallePago = $ins->pagos->map(fn($p) => $p->metodo.' Bs. '.number_format($p->monto,2).' ('.($p->estado === 'CONFIRMADO' ? 'Verificado' : 'Pendiente').')')->implode('; ');
                        @endphp
                        <tr>
                            <td>{{ $ins->alumno->nombres ?? 'N/A' }}</td>
                            <td>{{ $ins->alumno->ci ?? 'N/A' }}</td>
                            <td>{{ $ins->estado }}</td>
                            <td>{{ $detallePago !== '' ? $detallePago : 'Sin pago registrado' }}</td>
                            <td class="num">Bs. {{ number_format($pagado, 2) }}</td>
                            <td class="num">Bs. {{ number_format($saldo, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6">Sin alumnos inscritos</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endforeach
</body>
</html>
