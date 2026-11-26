<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Auditoría</title>
    <style>
        body { font-family: Helvetica, Arial, sans-serif; font-size: 10px; color: #1e293b; margin: 0; }
        .header { border-bottom: 2px solid #1d4ed8; padding-bottom: 8px; margin-bottom: 10px; }
        .brand { font-size: 16px; font-weight: bold; }
        .sub { font-size: 9px; color: #64748b; }
        h1 { font-size: 14px; color: #1d4ed8; margin: 6px 0 0; }
        .meta { font-size: 9px; color: #475569; margin-bottom: 8px; }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        th, td { border: 1px solid #cbd5e1; padding: 4px; text-align: left; vertical-align: top; word-wrap: break-word; }
        th { background: #1e293b; color: #fff; font-size: 8px; }
        td { font-size: 9px; }
        .empty { padding: 12px; text-align: center; color: #64748b; }
        .desc { font-weight: bold; margin-bottom: 2px; }
        .before { color: #991b1b; font-size: 8px; margin-top: 2px; }
        .after { color: #166534; font-size: 8px; margin-top: 1px; }
        .muted { color: #64748b; font-size: 8px; }
    </style>
</head>
<body>
    <div class="header">
        @if(file_exists(public_path('img/logo_cappias.png')))
            <img src="{{ public_path('img/logo_cappias.png') }}" style="max-height:45px; max-width:120px; float:left; margin-right:10px;" alt="Logo">
        @endif
        <div class="brand">CAPPIAS Camiri</div>
        <div class="sub">Control de pagos y operaciones</div>
        <h1>REPORTE DE AUDITORÍA DEL SISTEMA</h1>
    </div>
    <div class="meta">
        <strong>Periodo/Gestión:</strong> {{ $periodo }} |
        <strong>Fecha de emisión:</strong> {{ $fechaEmision->format('d/m/Y H:i:s') }}
    </div>

    <table>
        <thead>
            <tr>
                <th style="width:13%">Fecha/Hora</th>
                <th style="width:14%">Usuario</th>
                <th style="width:10%">Módulo</th>
                <th style="width:63%">Detalle de la Acción</th>
            </tr>
        </thead>
        <tbody>
            @forelse($registros as $reg)
                @php
                    $antes = is_array($reg->datos_anteriores) ? $reg->datos_anteriores : (json_decode($reg->datos_anteriores ?? '[]', true) ?: []);
                    $despues = is_array($reg->datos_nuevos) ? $reg->datos_nuevos : (json_decode($reg->datos_nuevos ?? '[]', true) ?: []);
                    $campos = array_values(array_unique(array_merge(array_keys($antes), array_keys($despues))));
                    $fmt = function($v) {
                        if (is_null($v) || $v === '') return 'vacío';
                        if (is_bool($v)) return $v ? 'sí' : 'no';
                        if (is_array($v)) return json_encode($v, JSON_UNESCAPED_UNICODE);
                        $s = (string) $v;
                        return mb_strlen($s) > 60 ? mb_substr($s, 0, 57).'...' : $s;
                    };
                    $fmtPair = function($campo, $v) use ($fmt) {
                        if (is_numeric($v) && in_array($campo, ['precio','total','monto','costo','subtotal','stock_actual','stock_minimo'], true)) {
                            if (in_array($campo, ['precio','total','monto','costo','subtotal'], true)) return 'Bs. '.number_format((float)$v,2,'.','');
                        }
                        return $fmt($v);
                    };
                @endphp
                <tr>
                    <td>{{ $reg->created_at->timezone('America/La_Paz')->format('d/m/Y H:i:s') }}</td>
                    <td>{{ $reg->nombre_usuario ?? 'Sistema' }}</td>
                    <td>{{ $reg->entidad }}<div class="muted">{{ $reg->accion }}</div></td>
                    <td>
                        <div class="desc">{{ $reg->descripcion ?: ($reg->accion.' '.$reg->entidad) }}</div>
                        @if(count($campos))
                            @php
                                $antesTxt = collect($campos)->map(fn($c) => \Illuminate\Support\Str::of($c)->replace('_',' ')->ucfirst().': '.$fmtPair($c, $antes[$c] ?? null))->implode(' | ');
                                $despuesTxt = collect($campos)->map(fn($c) => \Illuminate\Support\Str::of($c)->replace('_',' ')->ucfirst().': '.$fmtPair($c, $despues[$c] ?? null))->implode(' | ');
                            @endphp
                            @if(count($antes))
                                <div class="before"><strong>Antes:</strong> {{ $antesTxt }}</div>
                            @endif
                            @if(count($despues))
                                <div class="after"><strong>Después:</strong> {{ $despuesTxt }}</div>
                            @endif
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="empty">No hay registros de auditoría para el periodo seleccionado.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
