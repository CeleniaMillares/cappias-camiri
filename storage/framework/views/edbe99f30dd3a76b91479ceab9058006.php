<?php $__env->startSection('content'); ?>
<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Usuarios del Sistema (TI)</h1>
        <p class="text-gray-500 text-sm mt-1">Administra las credenciales de acceso y permisos.</p>
    </div>
    
    <!-- Botones de Acción -->
    <div class="flex gap-3 w-full md:w-auto">
        <a href="/admin/usuarios/promover" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg font-semibold text-xs transition-colors bg-slate-700 hover:bg-slate-800 text-white dark:bg-slate-600 dark:hover:bg-slate-500 dark:text-white">
            <i class="fas fa-arrow-up"></i> Designar Cargo Socio
        </a>
        <a href="/admin/usuarios/crear" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg font-semibold text-sm transition-colors bg-green-600 hover:bg-green-700 text-white dark:bg-green-500 dark:hover:bg-green-400 dark:text-gray-900">
            <i class="fas fa-plus"></i> Nuevo Usuario
        </a>
    </div>
</div>

<!-- Mensajes de Éxito o Error -->
<?php if(session('success')): ?>
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6 shadow-sm flex items-center gap-2">
        <i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?>

    </div>
<?php endif; ?>
<?php if(session('error')): ?>
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6 shadow-sm flex items-center gap-2">
        <i class="fas fa-exclamation-circle"></i> <?php echo e(session('error')); ?>

    </div>
<?php endif; ?>

<form method="GET" action="/admin/usuarios" class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-6 flex flex-col md:flex-row gap-3 md:items-end">
    <div class="flex-1">
        <label for="buscar" class="block text-xs font-semibold text-gray-700 mb-1">Buscar por nombre o correo:</label>
        <input type="text" id="buscar" name="buscar" value="<?php echo e(request('buscar')); ?>" placeholder="Escribe un nombre o correo" class="w-full border-gray-300 rounded-lg shadow-sm p-2 border text-sm">
    </div>
    <button type="submit" class="bg-cappias-green text-white px-4 py-2 rounded-lg font-semibold shadow-sm transition hover:bg-cappias-green-dark">
        <i class="fas fa-search mr-2"></i> Buscar
    </button>
    <?php if(request('buscar')): ?>
        <a href="/admin/usuarios" class="inline-flex items-center justify-center bg-gray-200 text-gray-700 px-4 py-2 rounded-lg font-semibold shadow-sm transition hover:bg-gray-300">
            <i class="fas fa-times mr-2"></i> Limpiar
        </a>
    <?php endif; ?>
</form>

<!-- Tabla de Usuarios -->
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-gray-600 dark:text-gray-200">
            <thead class="bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-200 uppercase font-semibold">
                <tr>
                    <th class="p-4">Usuario</th>
                    <th class="p-4">Correo Electrónico</th>
                    <th class="p-4">Roles Asignados</th>
                    <th class="p-4 text-center">Estado</th>
                    <th class="p-4 text-center">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                <?php $__empty_1 = true; $__currentLoopData = $usuarios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                    <!-- Nombre con Avatar -->
                    <td class="p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 bg-indigo-100 text-indigo-700 rounded-full flex items-center justify-center font-bold text-sm">
                                <?php echo e(substr($user->nombre, 0, 1)); ?>

                            </div>
                            <span class="font-bold text-gray-800"><?php echo e($user->nombre); ?></span>
                        </div>
                    </td>
                    
                    <!-- Correo -->
                    <td class="p-4"><?php echo e($user->correo); ?></td>
                    
                    <!-- Roles -->
                    <td class="p-4">
                        <?php $__currentLoopData = $user->roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rol): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded-md text-[11px] font-bold mr-1 uppercase tracking-wide">
                                <?php echo e($rol->nombre); ?>

                            </span>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </td>
                    
                    <!-- Estado -->
                    <td class="p-4 text-center">
                        <?php if($user->activo): ?>
                            <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-bold">Activo</span>
                        <?php else: ?>
                            <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs font-bold">Inactivo</span>
                        <?php endif; ?>
                    </td>
                    
                    <!-- Acciones -->
                    <td class="p-4">
                        <div class="flex flex-wrap gap-2 justify-center">
                            <?php if(Auth::user()->id_usuario === $user->id_usuario): ?>
                                <a href="/admin/mi-perfil" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg font-semibold text-xs transition-colors bg-slate-700 hover:bg-slate-800 text-white dark:bg-slate-600 dark:hover:bg-slate-500 dark:text-white">
                                    <i class="fas fa-user-circle"></i> Mi Perfil
                                </a>
                            <?php else: ?>
                                <a href="/admin/usuarios/<?php echo e($user->id_usuario); ?>/editar" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg font-semibold text-xs transition-colors bg-blue-600 hover:bg-blue-700 text-white dark:bg-blue-500 dark:hover:bg-blue-400 dark:text-white">
                                    <i class="fas fa-edit"></i> Editar
                                </a>
                                <?php if($user->activo): ?>
                                <form method="POST" action="/admin/usuarios/<?php echo e($user->id_usuario); ?>" onsubmit="return confirm('¿Seguro que deseas desactivar a este usuario?');" class="inline">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg font-semibold text-xs transition-colors bg-red-600 hover:bg-red-700 text-white dark:bg-red-500 dark:hover:bg-red-400 dark:text-white">
                                        <i class="fas fa-ban"></i> Desactivar
                                    </button>
                                </form>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5" class="p-8 text-center text-gray-500">
                        <i class="fas fa-users-slash text-4xl text-gray-300 mb-3 block"></i>
                        No hay usuarios registrados en el sistema.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="px-4 py-3 border-t border-gray-100 dark:border-gray-700">
        <?php echo e($usuarios->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\universidad Celenia\ACTUAL\TALLER DE GRADO 1(9 SEMESTRE)\proyecto\cappias-app\resources\views/admin/usuarios.blade.php ENDPATH**/ ?>