

<?php $__env->startSection('content'); ?>
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="/admin/pagos-socios" class="mb-2 inline-flex items-center bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 px-4 py-2 rounded-lg font-semibold shadow-sm transition-colors duration-200 hover:bg-gray-300 dark:hover:bg-gray-600"><i class="fas fa-arrow-left mr-2" aria-hidden="true"></i> Volver a Pagos a Socios</a>
        <h1 class="text-2xl font-bold text-gray-800">Pagar a: <?php echo e($socio->nombre); ?></h1>
    </div>

    <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100 mb-6">
        <h2 class="text-lg font-bold border-b pb-3 mb-4 text-gray-800"><i class="fas fa-list-alt text-blue-500 mr-2"></i> Ingresos por ventas</h2>
        
        <div class="overflow-x-auto mb-6">
            <table class="w-full text-left text-sm text-gray-600 dark:text-gray-200">
                <thead class="bg-gray-50 text-gray-700">
                    <tr>
                        <th class="p-3 rounded-l-lg">Producto</th>
                        <th class="p-3">Cant.</th>
                        <th class="p-3 rounded-r-lg text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    <?php $__currentLoopData = $ventas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $venta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $__currentLoopData = $venta->detalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if($detalle->producto->id_usuario_socio == $socio->id_usuario): ?>
                            <tr>
                                <td class="p-3 font-medium text-gray-800"><?php echo e($detalle->producto->nombre); ?></td>
                                <td class="p-3"><?php echo e($detalle->cantidad); ?></td>
                                <td class="p-3 text-right font-semibold">Bs. <?php echo e(number_format($detalle->subtotal, 2)); ?></td>
                            </tr>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>

        <h2 class="text-lg font-bold border-b pb-3 mb-4 text-gray-800"><i class="fas fa-graduation-cap text-blue-500 mr-2"></i> Ingresos por cursos</h2>
        <div class="overflow-x-auto mb-6">
            <table class="w-full text-left text-sm text-gray-600 dark:text-gray-200">
                <thead class="bg-gray-50 text-gray-700">
                    <tr>
                        <th class="p-3">Alumno</th>
                        <th class="p-3">Curso</th>
                        <th class="p-3 text-right">Pago confirmado</th>
                        <th class="p-3 text-right">Comisión CAPPIAS</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    <?php $__empty_1 = true; $__currentLoopData = $inscripciones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inscripcion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                                $brutoInscripcion = round((float) $inscripcion->pagos->sum('monto'), 2);
                                $comisionInscripcion = round($brutoInscripcion * $comisionCursoPorc / 100, 2);
                                $netoInscripcion = round($brutoInscripcion - $comisionInscripcion, 2);
                            ?>
                        <tr>
                            <td class="p-3 font-medium text-gray-800"><?php echo e($inscripcion->alumno->nombres); ?></td>
                            <td class="p-3">
                                <?php echo e($inscripcion->horarioCurso->curso->nombre); ?>

                                <?php if(($inscripcion->horarioCurso->curso->estado ?? '') !== 'CERRADO'): ?>
                                    <span class="ml-1 text-xs px-2 py-0.5 rounded-full bg-amber-100 text-amber-800">No terminado</span>
                                <?php endif; ?>
                            </td>
                            <td class="p-3 text-right">Bs. <?php echo e(number_format($brutoInscripcion, 2)); ?></td>
                            <td class="p-3 text-right text-red-600">Bs. <?php echo e(number_format($comisionInscripcion, 2)); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="4" class="p-4 text-center text-gray-500">Aún no hay pagos confirmados de cursos.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
            <div class="flex justify-between items-center text-lg mb-2">
                <span class="text-gray-600">Ventas — bruto:</span>
                <span class="font-bold text-gray-800">Bs. <?php echo e(number_format($bruto, 2)); ?></span>
            </div>
            <div class="flex justify-between items-center text-red-600 mb-2">
                <span>Comisión CAPPIAS (<?php echo e($comisionPorc); ?>%):</span>
                <span class="font-bold">- Bs. <?php echo e(number_format($comisionVentas, 2)); ?></span>
            </div>
            <div class="flex justify-between items-center mb-2">
                <span class="text-gray-600">Cursos — bruto:</span>
                <span class="font-bold text-gray-800">Bs. <?php echo e(number_format($brutoCursos, 2)); ?></span>
            </div>
            <div class="flex justify-between items-center text-red-600 mb-3 border-b pb-3">
                <span>Comisión CAPPIAS de cursos (<?php echo e($comisionCursoPorc); ?>% configurada):</span>
                <span class="font-bold">- Bs. <?php echo e(number_format($comisionCursos, 2)); ?></span>
            </div>
            <div class="flex justify-between items-center mb-2">
                <span class="text-gray-600">Total bruto:</span>
                <span class="font-bold text-gray-800">Bs. <?php echo e(number_format($brutoTotal, 2)); ?></span>
            </div>
            <div class="flex justify-between items-center mb-2 text-red-600">
                <span>Comisión total CAPPIAS:</span>
                <span class="font-bold">- Bs. <?php echo e(number_format($comisionTotal, 2)); ?></span>
            </div>
            <div class="flex justify-between items-center mb-2 border-b pb-3">
                <span class="text-gray-600">Neto generado:</span>
                <span class="font-bold text-gray-800">Bs. <?php echo e(number_format($netoGenerado, 2)); ?></span>
            </div>
            <div class="flex justify-between items-center mb-3">
                <span class="text-gray-600">Pagado anteriormente:</span>
                <span class="font-bold text-gray-800">Bs. <?php echo e(number_format($montoPagado, 2)); ?></span>
            </div>
            <div class="flex justify-between items-center text-xl font-extrabold text-blue-700">
                <span>Saldo pendiente total a pagar:</span>
                <span>Bs. <?php echo e(number_format($saldoPendiente, 2)); ?></span>
            </div>
            <p class="mt-3 text-xs text-gray-500">Los pagos parciales se distribuyen proporcionalmente entre los saldos pendientes de ventas y cursos. El comprobante registra la comisión aplicada a cada origen. El PDF de liquidación corresponde al monto pagado en esa liquidación registrada, no necesariamente al saldo total acumulado mostrado aquí.</p>
        </div>
    </div>

    <?php if($errors->any()): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
            <?php echo e($errors->first()); ?>

        </div>
    <?php endif; ?>

    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <form method="POST" action="/admin/pagos-socios/crear/<?php echo e($socio->id_usuario); ?>">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="incluir_cursos_no_terminados" value="<?php echo e($incluirCursosNoTerminados ? 1 : 0); ?>">

            <?php if($inscripcionesNoTerminadas->isNotEmpty()): ?>
                <div class="mb-6 bg-amber-50 border border-amber-200 p-4 rounded-lg">
                    <p class="text-sm text-amber-800 font-semibold mb-2">Hay ingresos de cursos no terminados/cerrados excluidos del saldo por defecto.</p>
                    <?php $toggleUrl = '/admin/pagos-socios/crear/'.$socio->id_usuario.($incluirCursosNoTerminados ? '' : '?incluir_cursos_no_terminados=1'); ?>
                    <label class="flex items-start gap-2 text-sm text-amber-900 cursor-pointer">
                        <input type="checkbox" class="mt-1 w-4 h-4 text-amber-600 rounded" onchange="window.location.href='<?php echo e($toggleUrl); ?>'" <?php echo e($incluirCursosNoTerminados ? 'checked' : ''); ?>>
                        <span>Incluir cursos no terminados por excepción (permite pagar antes de cerrar el curso).</span>
                    </label>
                </div>
            <?php endif; ?>

            <div class="mb-6">
                <label class="block mb-2 font-bold text-gray-700">Monto a Pagar (Bs):</label>
                <input type="number" step="0.01" name="monto_pagar" value="<?php echo e(old('monto_pagar', $saldoPendiente)); ?>" max="<?php echo e($saldoPendiente); ?>" min="0.01" class="w-full border-gray-300 p-3 rounded-lg text-lg font-bold focus:ring-blue-500 focus:border-blue-500 border" required>
                <p class="text-xs text-gray-500 mt-2">Puedes modificar este monto si vas a realizar un <b>pago parcial</b> al socio.</p>
            </div>

            <div class="mb-6">
                <label for="metodo" class="block mb-2 font-bold text-gray-700">Método de pago:</label>
                <select id="metodo" name="metodo" class="w-full border-gray-300 p-3 rounded-lg border" required>
                    <option value="EFECTIVO" <?php if(old('metodo', 'EFECTIVO') === 'EFECTIVO'): echo 'selected'; endif; ?>>Efectivo</option>
                    <option value="QR" <?php if(old('metodo') === 'QR'): echo 'selected'; endif; ?>>QR</option>
                </select>
            </div>

            <button type="submit" class="bg-green-600 text-white px-6 py-4 rounded-lg hover:bg-green-700 transition w-full font-bold text-lg shadow-sm" onclick="return confirm('¿Confirmas la entrega del dinero?');">
                <i class="fas fa-hand-holding-usd mr-2"></i> Confirmar Pago
            </button>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\universidad Celenia\ACTUAL\TALLER DE GRADO 1(9 SEMESTRE)\proyecto\cappias-app\resources\views/admin/pagos_socios/create.blade.php ENDPATH**/ ?>