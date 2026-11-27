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
        <?php if(file_exists(public_path('img/logo_cappias.png'))): ?>
            <img src="<?php echo e(public_path('img/logo_cappias.png')); ?>" style="max-height:45px; max-width:120px; float:left; margin-right:10px;" alt="Logo">
        <?php endif; ?>
        <div class="brand">CAPPIAS Camiri</div>
        <div class="sub">Control de pagos y operaciones</div>
        <h1>REPORTE DE AUDITORÍA DEL SISTEMA</h1>
    </div>
    <div class="meta">
        <strong>Periodo/Gestión:</strong> <?php echo e($periodo); ?> |
        <strong>Fecha de emisión:</strong> <?php echo e($fechaEmision->format('d/m/Y H:i:s')); ?>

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
            <?php $__empty_1 = true; $__currentLoopData = $registros; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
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
                ?>
                <tr>
                    <td><?php echo e($reg->created_at->timezone('America/La_Paz')->format('d/m/Y H:i:s')); ?></td>
                    <td><?php echo e($reg->nombre_usuario ?? 'Sistema'); ?></td>
                    <td><?php echo e($reg->entidad); ?><div class="muted"><?php echo e($reg->accion); ?></div></td>
                    <td>
                        <div class="desc"><?php echo e($reg->descripcion ?: ($reg->accion.' '.$reg->entidad)); ?></div>
                        <?php if(count($campos)): ?>
                            <?php
                                $antesTxt = collect($campos)->map(fn($c) => \Illuminate\Support\Str::of($c)->replace('_',' ')->ucfirst().': '.$fmtPair($c, $antes[$c] ?? null))->implode(' | ');
                                $despuesTxt = collect($campos)->map(fn($c) => \Illuminate\Support\Str::of($c)->replace('_',' ')->ucfirst().': '.$fmtPair($c, $despues[$c] ?? null))->implode(' | ');
                            ?>
                            <?php if(count($antes)): ?>
                                <div class="before"><strong>Antes:</strong> <?php echo e($antesTxt); ?></div>
                            <?php endif; ?>
                            <?php if(count($despues)): ?>
                                <div class="after"><strong>Después:</strong> <?php echo e($despuesTxt); ?></div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="4" class="empty">No hay registros de auditoría para el periodo seleccionado.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
<?php /**PATH C:\universidad Celenia\ACTUAL\TALLER DE GRADO 1(9 SEMESTRE)\proyecto\cappias-app\resources\views/pdf/auditoria.blade.php ENDPATH**/ ?>