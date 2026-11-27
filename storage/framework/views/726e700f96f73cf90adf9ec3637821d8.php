

<?php $__env->startSection('content'); ?>
<div class="max-w-5xl mx-auto">
    <div class="mb-6 flex justify-between items-center gap-4">
        <div class="flex items-start gap-4">
            <?php if($feria->imagen_url): ?>
                <a href="<?php echo e(asset('storage/' . $feria->imagen_url)); ?>" target="_blank" class="inline-block cursor-zoom-in shrink-0" title="Ver imagen completa">
                    <img src="<?php echo e(asset('storage/' . $feria->imagen_url)); ?>" class="w-20 h-20 object-cover rounded-lg shadow-sm border border-gray-200 dark:border-gray-600 cursor-zoom-in hover:opacity-90 transition" alt="Afiche de <?php echo e($feria->nombre); ?>">
                </a>
            <?php endif; ?>
            <div>
                <a href="/admin/ferias" class="text-sm text-blue-600 hover:underline"><i class="fas fa-arrow-left mr-1"></i> Volver a Ferias</a>
                <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mt-1">Participantes: <?php echo e($feria->nombre); ?></h1>
                <p class="text-sm text-gray-500 dark:text-gray-400"><?php echo e($feria->lugar); ?> - <?php echo e(\Carbon\Carbon::parse($feria->fecha)->format('d/m/Y')); ?> <?php if($feria->fecha_fin): ?> - <?php echo e(\Carbon\Carbon::parse($feria->fecha_fin)->format('d/m/Y')); ?> <?php endif; ?></p>
                <?php if($feria->descripcion): ?>
                    <p class="mt-2 text-sm text-gray-600 dark:text-gray-300 whitespace-pre-line"><?php echo e($feria->descripcion); ?></p>
                <?php endif; ?>
            </div>
        </div>
        <span class="px-3 py-1 rounded-full text-xs font-bold shrink-0 <?php echo e($feria->estado === 'ACTIVA' ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-700'); ?>"><?php echo e($feria->estado); ?></span>
    </div>
        <span class="px-3 py-1 rounded-full text-xs font-bold <?php echo e($feria->estado === 'ACTIVA' ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-700'); ?>"><?php echo e($feria->estado); ?></span>
    </div>

    <?php if(session('success')): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4"><?php echo e(session('success')); ?></div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4"><?php echo e(session('error')); ?></div>
    <?php endif; ?>
    <?php if($errors->any()): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4"><?php echo e($errors->first()); ?></div>
    <?php endif; ?>

    <div class="bg-white p-4 rounded-xl shadow-sm border mb-6">
        <h2 class="font-bold mb-3">Añadir Socio</h2>
        <form method="GET" action="/admin/ferias/<?php echo e($feria->id_feria); ?>/participantes" class="flex gap-2 mb-3">
            <input type="text" name="q" value="<?php echo e($q); ?>" placeholder="Buscar por nombre o CI" class="flex-1 border p-2 rounded-lg">
            <button class="bg-cappias-green text-white px-4 py-2 rounded-lg hover:bg-cappias-green-dark">Buscar</button>
        </form>
        <?php if($q !== ''): ?>
            <form method="POST" action="/admin/ferias/<?php echo e($feria->id_feria); ?>/participantes" class="flex gap-2">
                <?php echo csrf_field(); ?>
                <select name="id_socio" class="flex-1 border p-2 rounded-lg" required>
                    <option value="">Seleccione un socio</option>
                    <?php $__empty_1 = true; $__currentLoopData = $sociosDisponibles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $socio): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <option value="<?php echo e($socio->id_socio); ?>"><?php echo e($socio->usuario->nombre ?? 'Sin usuario'); ?> — CI <?php echo e($socio->ci); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <option value="" disabled>No se encontraron socios</option>
                    <?php endif; ?>
                </select>
                <button class="bg-green-600 text-white px-4 py-2 rounded-lg" <?php if($sociosDisponibles->isEmpty()): echo 'disabled'; endif; ?>>Asignar</button>
            </form>
        <?php endif; ?>
    </div>

    <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-50 uppercase text-gray-700">
                <tr><th class="p-4">Socio</th><th class="p-4">CI</th><th class="p-4">Estado</th><th class="p-4">Acción</th></tr>
            </thead>
            <tbody class="divide-y">
                <?php $__empty_1 = true; $__currentLoopData = $feria->socios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $socio): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="p-4 font-semibold"><?php echo e($socio->usuario->nombre ?? 'N/A'); ?></td>
                    <td class="p-4"><?php echo e($socio->ci); ?></td>
                    <td class="p-4">
                        <span class="px-2 py-1 rounded text-xs font-bold <?php echo e($socio->pivot->estado === 'CONFIRMADO' ? 'bg-green-100 text-green-700' : ($socio->pivot->estado === 'RECHAZADO' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700')); ?>"><?php echo e($socio->pivot->estado); ?></span>
                    </td>
                    <td class="p-4">
                        <?php ($plazoVencido = $feria->fecha_limite_confirmacion && now()->startOfDay()->gt(\Carbon\Carbon::parse($feria->fecha_limite_confirmacion)->startOfDay())); ?>
                        <div class="flex flex-col gap-2">
                            <form method="POST" action="/admin/ferias/<?php echo e($feria->id_feria); ?>/participantes/<?php echo e($socio->id_socio); ?>" class="flex flex-wrap gap-2 items-center">
                                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                                <?php if($socio->pivot->estado !== 'CONFIRMADO'): ?>
                                    <?php if(!$plazoVencido): ?>
                                        <button type="submit" name="estado" value="CONFIRMADO" class="bg-green-600 text-white px-3 py-1.5 rounded text-xs font-semibold hover:bg-green-700">Aprobar</button>
                                    <?php else: ?>
                                        <label class="inline-flex items-center gap-1 text-xs text-amber-700 bg-amber-50 border border-amber-200 rounded px-2 py-1">
                                            <input type="checkbox" name="forzar_confirmacion" value="1" class="rounded border-gray-300">
                                            Forzar
                                        </label>
                                        <button type="submit" name="estado" value="CONFIRMADO" class="bg-amber-600 text-white px-3 py-1.5 rounded text-xs font-semibold hover:bg-amber-700">Forzar aprobación</button>
                                    <?php endif; ?>
                                <?php endif; ?>
                                <?php if($socio->pivot->estado !== 'RECHAZADO'): ?>
                                    <button type="submit" name="estado" value="RECHAZADO" class="bg-red-600 text-white px-3 py-1.5 rounded text-xs font-semibold hover:bg-red-700">Rechazar</button>
                                <?php endif; ?>
                                <?php if($socio->pivot->estado !== 'PENDIENTE'): ?>
                                    <button type="submit" name="estado" value="PENDIENTE" class="bg-gray-200 text-gray-700 px-3 py-1.5 rounded text-xs font-semibold hover:bg-gray-300">Marcar pendiente</button>
                                <?php endif; ?>
                            </form>
                            <?php if($plazoVencido): ?>
                                <p class="text-xs text-amber-700">Plazo vencido: la aprobación normal está bloqueada.</p>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="4" class="p-6 text-center text-gray-500">No hay socios asignados.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\universidad Celenia\ACTUAL\TALLER DE GRADO 1(9 SEMESTRE)\proyecto\cappias-app\resources\views/admin/ferias/participantes.blade.php ENDPATH**/ ?>