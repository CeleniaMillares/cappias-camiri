<?php $__env->startSection('content'); ?>
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Gestión de Categorías</h1>
        <p class="text-gray-500 text-sm mt-1">Administra las categorías de los productos artesanales.</p>
    </div>
    
    <a href="/admin/categorias/crear" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg font-semibold text-sm transition-colors bg-green-600 hover:bg-green-700 text-white dark:bg-green-500 dark:hover:bg-green-400 dark:text-gray-900">
        <i class="fas fa-plus"></i> Nueva Categoría
    </a>
</div>

<?php if(session('success')): ?>
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6 shadow-sm">
        <i class="fas fa-check-circle mr-2"></i> <?php echo e(session('success')); ?>

    </div>
<?php endif; ?>

<?php if(session('error')): ?>
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6 shadow-sm">
        <i class="fas fa-exclamation-circle mr-2"></i> <?php echo e(session('error')); ?>

    </div>
<?php endif; ?>

<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
    <table class="w-full text-left text-sm text-gray-600 dark:text-gray-200">
        <thead class="bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-200 uppercase font-semibold">
            <tr>
                <th class="p-4">Nombre</th>
                <th class="p-4">Descripción</th>
                <th class="p-4">Estado</th>
                <th class="p-4">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
            <?php $__empty_1 = true; $__currentLoopData = $categorias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                <td class="p-4 font-bold text-gray-800"><?php echo e($cat->nombre); ?></td>
                <td class="p-4"><?php echo e($cat->descripcion ?? 'Sin descripción'); ?></td>
                <td class="p-4">
                    <?php if($cat->activo): ?>
                        <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-bold border border-green-200">Activa</span>
                    <?php else: ?>
                        <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs font-bold border border-red-200">Inactiva</span>
                    <?php endif; ?>
                </td>
                <td class="p-4">
                    <div class="flex flex-wrap gap-2">
                        <a href="/admin/categorias/<?php echo e($cat->id_categoria); ?>/editar" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg font-semibold text-xs transition-colors bg-blue-600 hover:bg-blue-700 text-white dark:bg-blue-500 dark:hover:bg-blue-400 dark:text-white">
                            <i class="fas fa-edit"></i> Editar
                        </a>
                        <?php if($cat->activo): ?>
                            <form method="POST" action="/admin/categorias/<?php echo e($cat->id_categoria); ?>" onsubmit="return confirm('¿Desactivar esta categoría y todos sus productos activos?');" class="inline">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg font-semibold text-xs transition-colors bg-red-600 hover:bg-red-700 text-white dark:bg-red-500 dark:hover:bg-red-400 dark:text-white">
                                    <i class="fas fa-ban"></i> Desactivar
                                </button>
                            </form>
                        <?php else: ?>
                            <form method="POST" action="/admin/categorias/<?php echo e($cat->id_categoria); ?>" onsubmit="return confirm('¿Activar esta categoría nuevamente?');" class="inline">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PUT'); ?>
                                <input type="hidden" name="nombre" value="<?php echo e($cat->nombre); ?>">
                                <input type="hidden" name="descripcion" value="<?php echo e($cat->descripcion); ?>">
                                <input type="hidden" name="activo" value="1">
                                <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg font-semibold text-xs transition-colors bg-green-600 hover:bg-green-700 text-white dark:bg-green-500 dark:hover:bg-green-400 dark:text-gray-900">
                                    <i class="fas fa-check-circle"></i> Activar
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="4" class="p-8 text-center text-gray-500">
                    <i class="fas fa-tags text-4xl text-gray-300 mb-3 block"></i>
                    No hay categorías registradas todavía.
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<div class="mt-4">
    <?php echo e($categorias->links()); ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\universidad Celenia\ACTUAL\TALLER DE GRADO 1(9 SEMESTRE)\proyecto\cappias-app\resources\views/admin/categorias/index.blade.php ENDPATH**/ ?>