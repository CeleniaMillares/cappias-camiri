<?php $__env->startSection('content'); ?>
<div class="mb-6 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
    <div>
        <a href="/admin/alumnos" class="inline-flex items-center bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 px-4 py-2 rounded-lg font-semibold shadow-sm transition-colors duration-200 hover:bg-gray-300 dark:hover:bg-gray-600"><i class="fas fa-arrow-left mr-2" aria-hidden="true"></i> Volver a Alumnos</a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">Historial de <?php echo e($alumno->nombres); ?></h1>
        <p class="text-sm text-gray-500">CI: <?php echo e($alumno->ci); ?></p>
    </div>
    <?php if($inscripciones->count() > 0): ?>
    <div class="flex flex-wrap gap-2">
        <button type="submit" form="recibo-combinado-form" class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700"><i class="fas fa-file-pdf"></i> Descargar recibo seleccionado</button>
        <a href="/admin/alumnos/<?php echo e($alumno->id_alumno); ?>/recibo" class="inline-flex items-center gap-2 rounded-lg bg-slate-700 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800"><i class="fas fa-receipt"></i> Descargar recibo de todos los cursos</a>
    </div>
    <?php endif; ?>
</div>

<form id="recibo-combinado-form" method="GET" action="/admin/alumnos/<?php echo e($alumno->id_alumno); ?>/recibo">
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-gray-600 dark:text-gray-200">
            <thead class="bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-200 uppercase font-semibold">
                <tr>
                    <th class="p-4">Sel.</th>
                    <th class="p-4">Curso</th>
                    <th class="p-4">Horario</th>
                    <th class="p-4">Estado</th>
                    <th class="p-4">Pagos</th>
                    <th class="p-4">Recibo</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                <?php $__empty_1 = true; $__currentLoopData = $inscripciones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inscripcion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="p-4"><input type="checkbox" name="inscripciones[]" value="<?php echo e($inscripcion->id_inscripcion); ?>" class="h-4 w-4 rounded border-gray-300"></td>
                        <td class="p-4 font-semibold"><?php echo e($inscripcion->horarioCurso->curso->nombre); ?></td>
                        <td class="p-4"><?php echo e($inscripcion->horarioCurso->dia_semana); ?> <?php echo e($inscripcion->horarioCurso->hora_inicio); ?>–<?php echo e($inscripcion->horarioCurso->hora_fin); ?></td>
                        <td class="p-4"><?php echo e($inscripcion->estado); ?></td>
                        <td class="p-4">
                            <?php $__empty_2 = true; $__currentLoopData = $inscripcion->pagos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pago): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                <div><?php echo e($pago->metodo); ?> — Bs. <?php echo e(number_format($pago->monto, 2)); ?> (<?php echo e($pago->estado); ?>)</div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                <span class="text-gray-400">Sin pagos</span>
                            <?php endif; ?>
                        </td>
                        <td class="p-4">
                            <a href="/admin/inscripciones/<?php echo e($inscripcion->id_inscripcion); ?>/recibo" class="inline-flex items-center gap-1 rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-indigo-700"><i class="fas fa-file-pdf"></i> Descargar Recibo</a>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="6" class="p-8 text-center text-gray-500">No hay cursos registrados en el historial.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\universidad Celenia\ACTUAL\TALLER DE GRADO 1(9 SEMESTRE)\proyecto\cappias-app\resources\views/admin/alumnos/historial.blade.php ENDPATH**/ ?>