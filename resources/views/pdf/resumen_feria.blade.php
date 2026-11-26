<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resumen Feria - {{ $feria->nombre }}</title>
    <style>
        body { font-family: Helvetica, Arial, sans-serif; font-size: 11px; color: #1e293b; }
        h1 { color: #1d4ed8; margin: 0 0 4px; font-size: 18px; }
        .meta { color: #64748b; margin-bottom: 16px; }
        .cards { width: 100%; margin-bottom: 16px; }
        .card { display: inline-block; width: 23%; border: 1px solid #cbd5e1; padding: 8px; margin-right: 1%; }
        .label { font-size: 9px; color: #64748b; text-transform: uppercase; font-weight: bold; }
        .value { font-size: 16px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; }
        th { background: #1e293b; color: #fff; font-size: 10px; }
    </style>
</head>
<body>
    <h1>Resumen de Feria: {{ $feria->nombre }}</h1>
    <div class="meta">Fecha: {{ \Carbon\Carbon::parse($feria->fecha)->format('d/m/Y') }} @if($feria->fecha_fin) - {{ \Carbon\Carbon::parse($feria->fecha_fin)->format('d/m/Y') }} @endif | Lugar: {{ $feria->lugar }}</div>
    <div class="cards">
        <div class="card"><div class="label">Total socios</div><div class="value">{{ $total }}</div></div>
        <div class="card"><div class="label">Confirmados</div><div class="value">{{ $confirmados }}</div></div>
        <div class="card"><div class="label">Pendientes</div><div class="value">{{ $pendientes }}</div></div>
        <div class="card"><div class="label">Rechazados</div><div class="value">{{ $rechazados }}</div></div>
    </div>
    <table>
        <thead><tr><th>Socio</th><th>CI</th><th>Estado</th></tr></thead>
        <tbody>
            @forelse($participantes as $socio)
            <tr>
                <td>{{ $socio->usuario->nombre ?? 'N/A' }}</td>
                <td>{{ $socio->ci ?? 'N/A' }}</td>
                <td>{{ $socio->pivot->estado }}</td>
            </tr>
            @empty
            <tr><td colspan="3">No hay socios registrados.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
