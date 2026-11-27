<?php $__env->startSection('content'); ?>
<div class="mb-6">
    <a href="/admin/cursos" class="mb-2 inline-flex items-center bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 px-4 py-2 rounded-lg font-semibold shadow-sm transition-colors duration-200 hover:bg-gray-300 dark:hover:bg-gray-600">
        <i class="fas fa-arrow-left mr-1"></i> Volver a la lista de cursos
    </a>
    <h1 class="text-2xl font-bold text-gray-800">Alumnos Inscritos</h1>
    <p class="text-lg text-gray-600 mt-1"><i class="fas fa-book text-gray-400 mr-2"></i> <?php echo e($curso->nombre); ?></p>
</div>

<div class="space-y-6">
    <?php $__empty_1 = true; $__currentLoopData = $curso->horarios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $horario): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
        <!-- Encabezado del Horario -->
        <div class="bg-gray-50 p-4 border-b border-gray-200 flex justify-between items-center">
            <div>
                <h2 class="font-bold text-gray-800"><i class="far fa-clock text-blue-500 mr-2"></i> <?php echo e($horario->dia_semana); ?> (<?php echo e(\Carbon\Carbon::parse($horario->hora_inicio)->format('H:i')); ?> - <?php echo e(\Carbon\Carbon::parse($horario->hora_fin)->format('H:i')); ?>)</h2>
                <p class="text-xs text-gray-500 mt-1">Inicio: <?php echo e(\Carbon\Carbon::parse($horario->fecha_inicio)->format('d/m/Y')); ?> | Fin: <?php echo e(\Carbon\Carbon::parse($horario->fecha_fin)->format('d/m/Y')); ?></p>
            </div>
            <div class="text-right">
                <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-bold">
                    <?php echo e($horario->inscripciones->count()); ?> / <?php echo e($horario->cupo_maximo); ?> Cupos
                </span>
            </div>
        </div>

        <!-- Tabla de Alumnos SOLO de este horario -->
        <table class="w-full text-left text-sm text-gray-600 dark:text-gray-200">
            <thead class="bg-white text-gray-500 border-b border-gray-100 dark:border-gray-700">
                <tr>
                    <th class="p-3 font-semibold">Nombre del Alumno</th>
                    <th class="p-3 font-semibold">CI</th>
                    <th class="p-3 font-semibold">Teléfono</th>
                    <th class="p-3 font-semibold text-center">Estado de Pago</th>
                    <th class="p-3 font-semibold">Método de Pago</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                <?php $__empty_2 = true; $__currentLoopData = $horario->inscripciones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inscripcion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                    <td class="p-3 font-medium text-gray-800"><?php echo e($inscripcion->alumno->nombres); ?></td>
                    <td class="p-3"><?php echo e($inscripcion->alumno->ci); ?></td>
                    <td class="p-3"><?php echo e($inscripcion->alumno->telefono); ?></td>
                    <td class="p-3 text-center">
                        <?php if($inscripcion->estado === 'CONFIRMADA'): ?>
                            <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-bold">Confirmado</span>
                        <?php else: ?>
                            <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs font-bold">PENDIENTE_PAGO — cupo reservado, pago por verificar</span>
                        <?php endif; ?>
                    </td>
                    <td class="p-3">
                        <?php $__empty_3 = true; $__currentLoopData = $inscripcion->pagos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pago): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_3 = false; ?>
                            <div class="mb-1">
                                <span class="font-medium"><?php echo e($pago->metodo); ?></span>
                                <span>Bs. <?php echo e(number_format($pago->monto, 2)); ?></span>
                                <span class="text-xs <?php echo e($pago->estado === 'CONFIRMADO' ? 'text-green-700' : 'text-yellow-700'); ?>">
                                    (<?php echo e($pago->estado === 'CONFIRMADO' ? 'Verificado' : 'Pendiente'); ?>)
                                </span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_3): ?>
                            <span class="text-xs text-gray-400">Sin pago registrado</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                <tr>
                    <td colspan="5" class="p-6 text-center text-gray-500">
                        No hay alumnos inscritos en este horario todavía.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100 text-center text-gray-500">
        Este curso no tiene horarios registrados.
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\universidad Celenia\ACTUAL\TALLER DE GRADO 1(9 SEMESTRE)\proyecto\cappias-app\resources\views/admin/cursos/alumnos.blade.php ENDPATH**/ ?>