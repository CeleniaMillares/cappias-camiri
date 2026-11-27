<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo e($recibo['titulo']); ?> - <?php echo e($recibo['numero']); ?></title>
    <style>
        body { font-family: Helvetica, Arial, sans-serif; font-size: 11px; color: #1e293b; margin: 0; }
        .header { display: flex; align-items: center; justify-content: space-between; border-bottom: 3px solid #1d4ed8; padding-bottom: 12px; margin-bottom: 20px; }
        .brand { display: flex; align-items: center; gap: 12px; }
        .logo { max-height: 60px; max-width: 160px; }
        .brand-name { font-size: 18px; font-weight: bold; color: #1e293b; }
        .brand-sub { font-size: 10px; color: #64748b; }
        .receipt-title { text-align: right; }
        .receipt-title h1 { margin: 0; font-size: 16px; color: #1d4ed8; }
        .receipt-title p { margin: 4px 0 0; font-size: 10px; color: #64748b; }
        .info { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
        .info td { border: 1px solid #e2e8f0; padding: 7px 9px; }
        .info .label { background: #f1f5f9; font-weight: bold; width: 22%; font-size: 10px; }
        table.details { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.details th, table.details td { border: 1px solid #cbd5e1; padding: 7px 9px; text-align: left; }
        table.details th { background: #1e293b; color: #fff; font-size: 10px; }
        .number { text-align: right; }
        .total { margin-top: 14px; margin-left: auto; width: 45%; border: 2px solid #1d4ed8; padding: 10px 12px; }
        .total span { display: block; }
        .total .label { font-size: 10px; color: #64748b; font-weight: bold; }
        .total .amount { font-size: 18px; font-weight: bold; color: #1d4ed8; }
        .footer { margin-top: 35px; border-top: 1px solid #e2e8f0; padding-top: 8px; text-align: center; font-size: 9px; color: #94a3b8; }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">
            <?php if(file_exists(public_path('img/logo_cappias.png'))): ?>
                <img class="logo" src="<?php echo e(public_path('img/logo_cappias.png')); ?>" alt="Logo CAPPIAS">
            <?php endif; ?>
            <div>
                <div class="brand-name">CAPPIAS Camiri</div>
                <div class="brand-sub">Control de pagos y operaciones</div>
            </div>
        </div>
        <div class="receipt-title">
            <h1><?php echo e($recibo['titulo']); ?></h1>
            <p>N.º <?php echo e($recibo['numero']); ?></p>
        </div>
    </div>

    <table class="info">
        <tr>
            <td class="label">Fecha</td>
            <?php ($fechaRecibo = $recibo['fecha'] instanceof \Carbon\Carbon ? $recibo['fecha']->copy() : \Carbon\Carbon::parse($recibo['fecha'])); ?>
            <td><?php echo e(($fechaRecibo->format('H:i:s') === '00:00:00' ? $fechaRecibo : $fechaRecibo->timezone('America/La_Paz'))->format('d/m/Y H:i:s')); ?></td>
            <td class="label">Estado</td>
            <td><?php echo e($recibo['estado']); ?></td>
        </tr>
        <tr>
            <td class="label">Nombre</td>
            <td><?php echo e($recibo['nombre']); ?></td>
            <td class="label">Método de pago</td>
            <td><?php echo e($recibo['metodo_pago']); ?></td>
        </tr>
        <tr>
            <td class="label">Referencia</td>
            <td colspan="3"><?php echo e($recibo['identificador']); ?></td>
        </tr>
    </table>

    <table class="details">
        <thead>
            <tr>
                <th>Detalle</th>
                <th class="number">Cantidad</th>
                <th class="number">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $recibo['detalles']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($detalle['descripcion']); ?></td>
                    <td class="number"><?php echo e($detalle['cantidad']); ?></td>
                    <td class="number">Bs. <?php echo e(number_format($detalle['subtotal'], 2)); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="3">Sin detalle registrado</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="total">
        <span class="label">Total pagado</span>
        <span class="amount">Bs. <?php echo e(number_format($recibo['monto'], 2)); ?></span>
    </div>

    <?php if(!empty($recibo['nota'])): ?>
    <div style="margin-top:18px; font-size:11px; font-weight:bold; color:#334155;"><?php echo e($recibo['nota']); ?></div>
    <?php endif; ?>

    <div class="footer">
        Documento generado electrónicamente por CAPPIAS Camiri el <?php echo e(now()->timezone('America/La_Paz')->format('d/m/Y H:i')); ?>.
    </div>
</body>
</html>
<?php /**PATH C:\universidad Celenia\ACTUAL\TALLER DE GRADO 1(9 SEMESTRE)\proyecto\cappias-app\resources\views/pdf/recibo.blade.php ENDPATH**/ ?>