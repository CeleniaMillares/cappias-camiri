<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recibo de Pago de Curso(s)</title>
    <style>
        body { font-family: Helvetica, Arial, sans-serif; font-size: 11px; color: #1e293b; margin: 0; }
        .header { border-bottom: 3px solid #1d4ed8; padding-bottom: 10px; margin-bottom: 14px; }
        .brand { font-size: 18px; font-weight: bold; }
        .sub { font-size: 10px; color: #64748b; }
        h1 { font-size: 16px; color: #1d4ed8; margin: 8px 0 0; }
        .info { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        .info td { border: 1px solid #e2e8f0; padding: 6px 8px; }
        .info .label { background: #f1f5f9; font-weight: bold; width: 20%; font-size: 10px; }
        table.det { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        table.det th, table.det td { border: 1px solid #cbd5e1; padding: 6px 7px; text-align: left; vertical-align: top; }
        table.det th { background: #1e293b; color: #fff; font-size: 10px; }
        .num { text-align: right; }
        .total { margin-left: auto; width: 45%; border: 2px solid #1d4ed8; padding: 10px; }
        .total table { width: 100%; border-collapse: collapse; }
        .total td { padding: 4px 0; }
        .grand { font-size: 14px; font-weight: bold; color: #1d4ed8; border-top: 1px solid #cbd5e1; padding-top: 6px; }
        .footer { margin-top: 24px; border-top: 1px solid #e2e8f0; padding-top: 8px; text-align: center; font-size: 9px; color: #94a3b8; }
    </style>
</head>
<body>
    <div class="header">
        @if(file_exists(public_path('img/logo_cappias.png')))
            <img src="{{ public_path('img/logo_cappias.png') }}" style="max-height:55px; max-width:140px; float:left; margin-right:12px;" alt="Logo">
        @endif
        <div class="brand">CAPPIAS Camiri</div>
        <div class="sub">Control de pagos y operaciones</div>
        <h1>RECIBO DE PAGO DE CURSO(S)</h1>
    </div>

    <table class="info">
        <tr>
            <td class="label">Alumno</td><td>{{ $alumno->nombres }}</td>
            <td class="label">CI</td><td>{{ $alumno->ci }}</td>
        </tr>
        <tr>
            <td class="label">Fecha de emisión</td><td>{{ $fechaEmision->format('d/m/Y H:i') }}</td>
            <td class="label">Cursos incluidos</td><td>{{ $items->count() }}</td>
        </tr>
    </table>

    <table class="det">
        <thead>
            <tr>
                <th>Curso</th><th>Grupo/Horario</th><th>Fecha inscripción</th><th class="num">Costo</th><th class="num">Pagado</th><th class="num">Saldo</th><th>Método(s)</th><th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $item)
            <tr>
                <td>{{ $item['curso'] }}</td>
                <td>{{ $item['grupo'] }}</td>
                <td>{{ \Carbon\Carbon::parse($item['fecha_inscripcion'])->timezone('America/La_Paz')->format('d/m/Y') }}</td>
                <td class="num">Bs. {{ number_format($item['costo'], 2) }}</td>
                <td class="num">Bs. {{ number_format($item['pagado'], 2) }}</td>
                <td class="num">Bs. {{ number_format($item['saldo'], 2) }}</td>
                <td>{{ $item['metodos'] }}</td>
                <td>{{ $item['estado'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">
        <table>
            <tr><td>Total general pagado:</td><td class="num">Bs. {{ number_format($totalPagado, 2) }}</td></tr>
            <tr><td>Saldo general pendiente:</td><td class="num">Bs. {{ number_format($totalSaldo, 2) }}</td></tr>
            <tr><td class="grand">Total pagado:</td><td class="num grand">Bs. {{ number_format($totalPagado, 2) }}</td></tr>
        </table>
    </div>

    <div class="footer">Documento generado electrónicamente por CAPPIAS Camiri el {{ now()->timezone('America/La_Paz')->format('d/m/Y H:i:s') }}.</div>
</body>
</html>
