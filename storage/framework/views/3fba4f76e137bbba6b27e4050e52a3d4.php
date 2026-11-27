<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte CAPPIAS Camiri</title>
    <style>
        body { font-family: Helvetica, sans-serif; font-size: 10px; color: #333; }
        .header { text-align: center; margin-bottom: 18px; border-bottom: 2px solid #1e293b; padding-bottom: 10px; }
        .header h1 { margin: 0; font-size: 20px; color: #1e293b; }
        .header p { margin: 5px 0 0; color: #666; font-size: 10px; }
        .logo { max-height: 65px; max-width: 180px; margin-bottom: 6px; }
        .info { margin-bottom: 12px; background: #f8fafc; padding: 8px; }
        .info p { margin: 3px 0; }
        h2 { margin: 16px 0 6px; font-size: 13px; color: #1e293b; }
        table { width: 100%; border-collapse: collapse; margin: 6px 0 14px; }
        th, td { border: 1px solid #cbd5e1; padding: 5px; text-align: left; }
        th { background: #1e293b; color: white; font-size: 9px; }
        tbody tr:nth-child(even) { background: #f1f5f9; }
        .number { text-align: right; }
        .total-row { background: #dcfce7; font-weight: bold; }
        .empty { text-align: center; color: #666; padding: 12px; }
        .footer { margin-top: 20px; text-align: center; font-size: 9px; color: #999; border-top: 1px solid #e2e8f0; padding-top: 8px; }
    </style>
</head>
<body>
    <div class="header">
        <?php if(file_exists(public_path('img/logo_cappias.png'))): ?>
            <img class="logo" src="<?php echo e(public_path('img/logo_cappias.png')); ?>" alt="Logo CAPPIAS">
        <?php else: ?>
            <h1 class="brand">CAPPIAS Camiri</h1>
        <?php endif; ?>
        <p>Reporte financiero y de operaciones</p>
    </div>

    <div class="info">
        <p><strong>Periodo:</strong> <?php echo e(\Carbon\Carbon::parse($fechaInicio)->format('d/m/Y')); ?> al <?php echo e(\Carbon\Carbon::parse($fechaFin)->format('d/m/Y')); ?></p>
        <p><strong>Fecha de emisión:</strong> <?php echo e(now()->timezone('America/La_Paz')->format('d/m/Y H:i')); ?></p>
    </div>

    <h2>Resumen financiero</h2>
    <table>
        <thead><tr><th>Concepto</th><th class="number">Monto (Bs.)</th></tr></thead>
        <tbody>
            <tr><td>Ventas totales</td><td class="number"><?php echo e(number_format($totalVentas, 2)); ?></td></tr>
            <tr><td>Comisión de ventas CAPPIAS</td><td class="number"><?php echo e(number_format($comisionVentas, 2)); ?></td></tr>
            <tr><td>Neto para socios</td><td class="number"><?php echo e(number_format($netoSocios, 2)); ?></td></tr>
            <tr><td>Inscripciones a cursos</td><td class="number"><?php echo e(number_format($totalCursos, 2)); ?></td></tr>
            <tr><td>Comisión de cursos CAPPIAS</td><td class="number"><?php echo e(number_format($comisionCursos, 2)); ?></td></tr>
            <tr><td>Matrículas</td><td class="number"><?php echo e(number_format($totalMatriculas, 2)); ?></td></tr>
            <tr><td>Mensualidades</td><td class="number"><?php echo e(number_format($totalMensualidades, 2)); ?></td></tr>
            <tr><td>Total membresías</td><td class="number"><?php echo e(number_format($totalMembresias, 2)); ?></td></tr>
        </tbody>
        <tfoot>
            <tr class="total-row"><td>INGRESOS TOTALES CAPPIAS</td><td class="number">Bs. <?php echo e(number_format($ingresosTotales, 2)); ?></td></tr>
        </tfoot>
    </table>

    <h2>Detalle de ventas</h2>
    <table>
        <thead><tr><th>Fecha</th><th>Registrado por</th><th>Origen</th><th class="number">Total (Bs.)</th><th class="number">Comisión (Bs.)</th></tr></thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $ventas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $venta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($venta->created_at->timezone('America/La_Paz')->format('d/m/Y H:i')); ?></td>
                    <td><?php echo e($venta->directiva->nombre ?? 'N/A'); ?></td>
                    <td><?php echo e($venta->feria->nombre ?? 'Sede CAPPIAS'); ?></td>
                    <td class="number"><?php echo e(number_format($venta->total, 2)); ?></td>
                    <td class="number"><?php echo e(number_format($venta->comision_cappias, 2)); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="5" class="empty">No hay ventas en el periodo.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <h2>Detalle de cursos confirmados</h2>
    <table>
        <thead><tr><th>Fecha</th><th>Alumno</th><th>Curso</th><th class="number">Costo (Bs.)</th><th class="number">Comisión (Bs.)</th></tr></thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $inscripciones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inscripcion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($inscripcion->created_at->timezone('America/La_Paz')->format('d/m/Y H:i')); ?></td>
                    <td><?php echo e($inscripcion->alumno->nombres ?? 'N/A'); ?></td>
                    <td><?php echo e($inscripcion->horarioCurso->curso->nombre ?? 'N/A'); ?></td>
                    <td class="number"><?php echo e(number_format($inscripcion->horarioCurso->curso->costo ?? 0, 2)); ?></td>
                    <td class="number"><?php echo e(number_format($inscripcion->comision_cappias, 2)); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="5" class="empty">No hay cursos confirmados en el periodo.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <h2>Detalle de membresías confirmadas</h2>
    <table>
        <thead><tr><th>Fecha de pago</th><th>Socio</th><th>Tipo</th><th>Método</th><th class="number">Monto (Bs.)</th></tr></thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $cuotas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cuota): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e(\Carbon\Carbon::parse($cuota->fecha_pago)->format('d/m/Y')); ?></td>
                    <td><?php echo e($cuota->socio->usuario->nombre ?? 'N/A'); ?></td>
                    <td><?php echo e($cuota->tipo); ?></td>
                    <td><?php echo e($cuota->metodo); ?></td>
                    <td class="number"><?php echo e(number_format($cuota->monto, 2)); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="5" class="empty">No hay membresías confirmadas en el periodo.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="footer">
        <p>Documento generado por el Sistema de Gestión CAPPIAS Camiri.</p>
        <p>Este reporte es confidencial y de uso interno.</p>
    </div>
</body>
</html>
<?php /**PATH C:\universidad Celenia\ACTUAL\TALLER DE GRADO 1(9 SEMESTRE)\proyecto\cappias-app\resources\views/admin/reportes/pdf.blade.php ENDPATH**/ ?>