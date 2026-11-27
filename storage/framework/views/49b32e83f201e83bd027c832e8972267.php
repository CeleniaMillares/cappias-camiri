<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Liquidación de Pagos a Socio</title>
    <style>
        body { font-family: Helvetica, Arial, sans-serif; font-size: 11px; color: #1e293b; margin: 0; }
        .header { border-bottom: 3px solid #1d4ed8; padding-bottom: 10px; margin-bottom: 14px; }
        .brand { font-size: 18px; font-weight: bold; }
        .sub { font-size: 10px; color: #64748b; }
        h1 { font-size: 16px; color: #1d4ed8; margin: 8px 0 0; }
        .info { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        .info td { border: 1px solid #e2e8f0; padding: 6px 8px; }
        .info .label { background: #f1f5f9; font-weight: bold; width: 20%; font-size: 10px; }
        h2 { font-size: 12px; margin: 14px 0 6px; color: #1e293b; border-bottom: 1px solid #cbd5e1; padding-bottom: 3px; }
        table.det { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        table.det th, table.det td { border: 1px solid #cbd5e1; padding: 5px 7px; }
        table.det th { background: #1e293b; color: #fff; font-size: 10px; }
        .num { text-align: right; }
        .total-row td { font-weight: bold; background: #f8fafc; }
        .resumen { width: 55%; margin-left: auto; border: 2px solid #1d4ed8; padding: 10px; margin-top: 14px; }
        .resumen table { width: 100%; border-collapse: collapse; }
        .resumen td { padding: 4px 0; font-size: 11px; }
        .resumen .grand { font-size: 14px; font-weight: bold; color: #1d4ed8; border-top: 1px solid #cbd5e1; padding-top: 6px; }
        .firmas { margin-top: 40px; width: 100%; }
        .firma { display: inline-block; width: 45%; text-align: center; font-size: 10px; color: #475569; }
        .linea { border-top: 1px solid #334155; margin-top: 35px; padding-top: 4px; }
    </style>
</head>
<body>
    <div class="header">
        <?php if(file_exists(public_path('img/logo_cappias.png'))): ?>
            <img src="<?php echo e(public_path('img/logo_cappias.png')); ?>" style="max-height:55px; max-width:140px; float:left; margin-right:12px;" alt="Logo">
        <?php endif; ?>
        <div class="brand">CAPPIAS Camiri</div>
        <div class="sub">Control de pagos y operaciones</div>
        <h1>LIQUIDACIÓN DE PAGOS A SOCIO</h1>
        <div class="sub">N.º PAGSOC-<?php echo e($pago->id_pago_socio); ?></div>
    </div>

    <table class="info">
        <tr>
            <td class="label">Socio</td><td><?php echo e($socio->nombre ?? 'N/A'); ?></td>
            <td class="label">CI</td><td><?php echo e($ci); ?></td>
        </tr>
        <tr>
            <td class="label">Fecha de emisión</td><td><?php echo e(\Carbon\Carbon::parse($pago->created_at)->timezone('America/La_Paz')->format('d/m/Y H:i')); ?></td>
            <td class="label">Periodo liquidado</td><td><?php echo e($periodo); ?></td>
        </tr>
        <tr>
            <td class="label">Método</td><td><?php echo e($pago->metodo ?? 'N/A'); ?></td>
            <td class="label">Estado</td><td><?php echo e($pago->estado); ?></td>
        </tr>
    </table>

    <h2>Sección 1: Ventas de Productos</h2>
    <table class="det">
        <thead><tr><th>Producto</th><th class="num">Cantidad</th><th class="num">Bruto liquidado</th><th class="num">Comisión CAPPIAS (<?php echo e(rtrim(rtrim(number_format($comisionVentaPorc ?? 5, 2), '0'), '.')); ?>%)</th><th class="num">Neto liquidado</th></tr></thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $detalleVentas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($v['producto']); ?></td>
                <td class="num"><?php echo e($v['cantidad']); ?></td>
                <td class="num">Bs. <?php echo e(number_format($v['bruto'], 2)); ?></td>
                <td class="num">Bs. <?php echo e(number_format($v['comision'], 2)); ?></td>
                <td class="num">Bs. <?php echo e(number_format($v['neto'], 2)); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="5">Sin ventas liquidadas en este pago.</td></tr>
            <?php endif; ?>
            <tr class="total-row"><td colspan="2">Totales liquidados (ventas)</td><td class="num">Bs. <?php echo e(number_format($totalBrutoVentas, 2)); ?></td><td class="num">Bs. <?php echo e(number_format($totalComisionVentas, 2)); ?></td><td class="num">Bs. <?php echo e(number_format($totalNetoVentas, 2)); ?></td></tr>
        </tbody>
    </table>

    <h2>Sección 2: Cursos Dictados</h2>
    <table class="det">
        <thead><tr><th>Curso</th><th>Grupo</th><th class="num">Bruto liquidado</th><th class="num">Comisión CAPPIAS (<?php echo e(rtrim(rtrim(number_format($comisionCursoPorc ?? 20, 2), '0'), '.')); ?>%)</th><th class="num">Neto liquidado</th></tr></thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $detalleCursos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($c['curso']); ?></td>
                <td><?php echo e($c['grupo'] ?? 'N/A'); ?></td>
                <td class="num">Bs. <?php echo e(number_format($c['bruto'], 2)); ?></td>
                <td class="num">Bs. <?php echo e(number_format($c['comision'], 2)); ?></td>
                <td class="num">Bs. <?php echo e(number_format($c['neto'], 2)); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="5">Sin cursos liquidados en este pago.</td></tr>
            <?php endif; ?>
            <tr class="total-row"><td colspan="2">Totales liquidados (cursos)</td><td class="num">Bs. <?php echo e(number_format($totalBrutoCursos, 2)); ?></td><td class="num">Bs. <?php echo e(number_format($totalComisionCursos, 2)); ?></td><td class="num">Bs. <?php echo e(number_format($totalNetoCursos, 2)); ?></td></tr>
        </tbody>
    </table>

    <div style="margin-top:8px; font-size:9px; color:#475569;">Los montos mostrados corresponden a esta liquidaci&#243;n. La comisi&#243;n CAPPIAS ya fue aplicada en el c&#225;lculo del neto liquidado.</div>

    <div class="resumen">
        <?php
            $netoVentasPago = round((float) ($pago->monto_bruto_ventas ?? 0) - (float) ($pago->comision_ventas ?? 0), 2);
            $netoCursosPago = round((float) ($pago->monto_bruto_cursos ?? 0) - (float) ($pago->comision_cursos ?? 0), 2);
        ?>
        <table>
            <tr><td>Neto ventas (esta liquidación):</td><td class="num">Bs. <?php echo e(number_format($netoVentasPago, 2)); ?></td></tr>
            <tr><td>Neto cursos (esta liquidación):</td><td class="num">Bs. <?php echo e(number_format($netoCursosPago, 2)); ?></td></tr>
            <tr><td class="grand">TOTAL NETO PAGADO EN ESTA LIQUIDACIÓN:</td><td class="num grand">Bs. <?php echo e(number_format($pago->monto_neto, 2)); ?></td></tr>
        </table>
    </div>

    <div class="firmas">
        <div class="firma"><div class="linea">Firma del Socio</div></div>
        <div class="firma" style="float:right;"><div class="linea">Sello/Firma CAPPIAS</div></div>
    </div>
</body>
</html>
<?php /**PATH C:\universidad Celenia\ACTUAL\TALLER DE GRADO 1(9 SEMESTRE)\proyecto\cappias-app\resources\views/pdf/liquidacion_socio.blade.php ENDPATH**/ ?>