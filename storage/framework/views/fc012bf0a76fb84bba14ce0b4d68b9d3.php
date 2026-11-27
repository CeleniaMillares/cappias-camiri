<?php $__env->startSection('content'); ?>
<?php ($isSocio = Auth::user()?->hasRole('Socio/Instructor')); ?>
<?php ($esMiEspacio = request('mis') == 1); ?>
<?php ($canGestionFeria = !$esMiEspacio && (Auth::user()?->hasRole('Directiva') || Auth::user()?->hasRole('Administrador'))); ?>
<?php ($f = $filtro ?? request('filtro','todas')); ?>
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800"><?php echo e($isSocio ? 'Ferias disponibles' : 'Gestión de Ferias'); ?></h1>
        <p class="text-gray-500 text-sm mt-1"><?php echo e($isSocio ? 'Solicita tu participación en las ferias activas.' : 'Administra los eventos donde se realizan ventas o inscripciones.'); ?></p>
    </div>
    <?php if($canGestionFeria): ?>
    <a href="/admin/ferias/crear" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg font-semibold text-sm transition-colors bg-green-600 hover:bg-green-700 text-white dark:bg-green-500 dark:hover:bg-green-400 dark:text-gray-900">
        <i class="fas fa-plus"></i> Nueva Feria
    </a>
    <?php endif; ?>
</div>

<!-- BARRA DE FILTROS -->
<div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-6">
    <div class="flex gap-2 mb-4">
        <a href="/admin/ferias?filtro=todas&buscar=<?php echo e(request('buscar')); ?>" class="px-3 py-1.5 rounded-lg text-sm font-semibold <?php echo e($f==='todas' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700'); ?>">Todas</a>
        <a href="/admin/ferias?filtro=activas&buscar=<?php echo e(request('buscar')); ?>" class="px-3 py-1.5 rounded-lg text-sm font-semibold <?php echo e($f==='activas' ? 'bg-green-600 text-white' : 'bg-gray-100 text-gray-700'); ?>">Activas</a>
        <a href="/admin/ferias?filtro=terminadas&buscar=<?php echo e(request('buscar')); ?>" class="px-3 py-1.5 rounded-lg text-sm font-semibold <?php echo e($f==='terminadas' ? 'bg-gray-600 text-white' : 'bg-gray-100 text-gray-700'); ?>">Terminadas</a>
    </div>
    <form method="GET" action="/admin/ferias" class="flex flex-wrap gap-4 items-end">
        <input type="hidden" name="filtro" value="<?php echo e($f); ?>">
        <div class="flex-1 min-w-[200px]">
            <label class="block text-sm font-semibold text-gray-700 mb-1">Buscar por nombre o lugar:</label>
            <input type="text" name="buscar" value="<?php echo e(request('buscar')); ?>" placeholder="Ej: Plaza Principal..." class="w-full border-gray-300 rounded-lg shadow-sm p-2 border">
        </div>
        <div class="flex-1 min-w-[150px]">
            <label class="block text-sm font-semibold text-gray-700 mb-1">Fecha del evento:</label>
            <input type="date" name="fecha" value="<?php echo e(request('fecha')); ?>" class="w-full border-gray-300 rounded-lg shadow-sm p-2 border">
        </div>
        <div class="min-w-[180px]">
            <label class="block text-sm font-semibold text-gray-700 mb-1">Ordenar por:</label>
            <select name="orden" class="w-full border-gray-300 rounded-lg shadow-sm p-2 border">
                <option value="recientes" <?php echo e(($orden ?? request('orden','recientes')) == 'recientes' ? 'selected' : ''); ?>>Más recientes primero</option>
                <option value="antiguos" <?php echo e(($orden ?? request('orden')) == 'antiguos' ? 'selected' : ''); ?>>Más antiguos primero</option>
                <option value="nombre_asc" <?php echo e(($orden ?? request('orden')) == 'nombre_asc' ? 'selected' : ''); ?>>Nombre A-Z</option>
            </select>
        </div>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold shadow-sm h-[42px]"><i class="fas fa-search mr-2"></i> Filtrar</button>
        <a href="/admin/ferias" class="inline-flex items-center justify-center bg-gray-200 text-gray-700 px-4 py-2 rounded-lg font-semibold h-[42px]"><i class="fas fa-times mr-2"></i> Limpiar</a>
    </form>
</div>

<?php if(session('success')): ?>
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6 shadow-sm">
        <i class="fas fa-check-circle mr-2"></i> <?php echo e(session('success')); ?>

    </div>
<?php endif; ?>

<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
    <table class="w-full text-left text-sm text-gray-600 dark:text-gray-200">
        <thead class="bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-200 uppercase font-semibold">
            <tr>
                <th class="p-4">Publicidad</th>
                <th class="p-4">Nombre de la Feria</th>
                <th class="p-4">Fecha</th>
                <th class="p-4">Lugar</th>
                <th class="p-4">Estado</th>
                <th class="p-4">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
            <?php $__empty_1 = true; $__currentLoopData = $ferias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feria): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                <td class="p-4">
                    <?php if($feria->imagen_url): ?>
                        <a href="<?php echo e(asset('storage/' . $feria->imagen_url)); ?>" target="_blank" class="inline-block cursor-zoom-in" title="Ver imagen completa">
                            <img src="<?php echo e(asset('storage/' . $feria->imagen_url)); ?>" class="w-16 h-16 object-cover rounded shadow-sm border border-gray-200 dark:border-gray-600 cursor-zoom-in hover:opacity-90 transition" alt="Afiche de <?php echo e($feria->nombre); ?>">
                        </a>
                    <?php else: ?>
                        <span class="text-xs text-gray-400 bg-gray-100 dark:bg-gray-700 dark:text-gray-300 px-2 py-1 rounded">Sin imagen</span>
                    <?php endif; ?>
                </td>
                <td class="p-4 font-semibold text-gray-800 dark:text-gray-100"><?php echo e($feria->nombre); ?></td>
                <td class="p-4 text-gray-600 dark:text-gray-300">
                    <?php echo e($feria->fecha ? \Carbon\Carbon::parse($feria->fecha)->format('d/m/Y') : 'Sin fecha'); ?>

                    <?php if($feria->fecha_fin): ?>
                        <span class="text-gray-400"> - <?php echo e(\Carbon\Carbon::parse($feria->fecha_fin)->format('d/m/Y')); ?></span>
                    <?php endif; ?>
                </td>
                <td class="p-4 text-gray-600 dark:text-gray-300"><?php echo e($feria->lugar ?? '-'); ?></td>
                <td class="p-4">
                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold <?php echo e($feria->estado === 'ACTIVA' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700'); ?>">
                        <?php echo e($feria->estado); ?>

                    </span>
                </td>
                <td class="p-4">
                    <div class="flex flex-wrap gap-2 items-center">
                        <?php if($esMiEspacio): ?>
                            <?php ($participacion = $feria->socios->first()); ?>
                            <?php ($plazoVencido = $feria->fecha_limite_confirmacion && now()->startOfDay()->gt(\Carbon\Carbon::parse($feria->fecha_limite_confirmacion)->startOfDay())); ?>
                            <?php if($participacion): ?>
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold <?php echo e($participacion->pivot->estado === 'CONFIRMADO' ? 'bg-green-100 text-green-700' : ($participacion->pivot->estado === 'RECHAZADO' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700')); ?>"><?php echo e($participacion->pivot->estado); ?></span>
                            <?php elseif($feria->estado !== 'ACTIVA' || $plazoVencido): ?>
                                <span class="text-xs text-gray-500">Plazo vencido</span>
                            <?php else: ?>
                                <form method="POST" action="/perfil/socio/feria/<?php echo e($feria->id_feria); ?>">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg font-semibold text-xs transition-colors bg-green-600 hover:bg-green-700 text-white dark:bg-green-500 dark:hover:bg-green-400 dark:text-gray-900"><i class="fas fa-hand-paper"></i> Solicitar participación</button>
                                </form>
                            <?php endif; ?>
                        <?php else: ?>
                            <a href="/admin/ferias/<?php echo e($feria->id_feria); ?>/resumen" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg font-semibold text-xs transition-colors bg-slate-700 hover:bg-slate-800 text-white dark:bg-slate-600 dark:hover:bg-slate-500 dark:text-white"><i class="fas fa-chart-pie"></i> Resumen</a>
                            <?php if($canGestionFeria): ?>
                                <?php if($feria->estado !== 'TERMINADO'): ?>
                                <a href="/admin/ferias/<?php echo e($feria->id_feria); ?>/participantes" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg font-semibold text-xs transition-colors bg-slate-700 hover:bg-slate-800 text-white dark:bg-slate-600 dark:hover:bg-slate-500 dark:text-white"><i class="fas fa-users"></i> Socios</a>
                                <?php endif; ?>
                                <a href="/admin/ferias/<?php echo e($feria->id_feria); ?>/editar" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg font-semibold text-xs transition-colors bg-blue-600 hover:bg-blue-700 text-white dark:bg-blue-500 dark:hover:bg-blue-400 dark:text-white"><i class="fas fa-edit"></i> Editar</a>
                                <?php if($feria->estado !== 'TERMINADO' && ($feria->ventas_count ?? 0) === 0): ?>
                                <form method="POST" action="/admin/ferias/<?php echo e($feria->id_feria); ?>" onsubmit="return confirm('¿Estás seguro de eliminar esta feria?');" class="inline">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg font-semibold text-xs transition-colors bg-red-600 hover:bg-red-700 text-white dark:bg-red-500 dark:hover:bg-red-400 dark:text-white"><i class="fas fa-trash"></i> Eliminar</button>
                                </form>
                                <?php endif; ?>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="6" class="p-8 text-center text-gray-500">
                    <i class="fas fa-store text-4xl text-gray-300 mb-3 block"></i>
                    No se encontraron ferias con esos filtros.
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<div class="mt-4">
    <?php echo e($ferias->links()); ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\universidad Celenia\ACTUAL\TALLER DE GRADO 1(9 SEMESTRE)\proyecto\cappias-app\resources\views/admin/ferias/index.blade.php ENDPATH**/ ?>