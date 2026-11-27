<?php $__env->startSection('content'); ?>
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="/admin/usuarios" class="mb-2 inline-flex items-center bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 px-4 py-2 rounded-lg font-semibold shadow-sm transition-colors duration-200 hover:bg-gray-300 dark:hover:bg-gray-600">
            <i class="fas fa-arrow-left mr-1"></i> Volver a la lista
        </a>
        <h1 class="text-2xl font-bold text-gray-800">Editar Usuario</h1>
    </div>

    <!-- Mostrar errores de validación si los hay -->
    <?php if($errors->any()): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6 shadow-sm">
            <ul class="list-disc list-inside">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100">
        <form method="POST" action="/admin/usuarios/<?php echo e($usuario->id_usuario); ?>">
            <?php echo csrf_field(); ?> 
            <?php echo method_field('PUT'); ?> <!-- Importante para actualizar -->
            
            <div class="mb-5">
                <label class="block mb-2 font-semibold text-gray-700">Nombre Completo:</label>
                <input type="text" name="nombre" value="<?php echo e($usuario->nombre); ?>" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 p-3 border" required>
            </div>

            <div class="mb-5">
                <label class="block mb-2 font-semibold text-gray-700">Correo Electrónico:</label>
                <input type="email" name="correo" value="<?php echo e($usuario->correo); ?>" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 p-3 border" required>
            </div>

            <div class="mb-5">
            <label class="block mb-2 font-semibold text-gray-700">Nueva Contraseña (Opcional):</label>
                <?php if(auth()->id() === $usuario->id_usuario): ?>
                    <input type="password" disabled placeholder="Usa 'Mi Perfil' para cambiar tu propia contraseña" class="w-full border-gray-300 rounded-lg shadow-sm p-3 border bg-gray-100 text-gray-500 cursor-not-allowed">
                <p class="mt-2 text-sm text-amber-700">Por seguridad, cambia tu propia contraseña desde <span class="font-semibold">Mi Perfil</span>.</p>
                <?php else: ?>
                    <input type="password" name="contrasena" placeholder="Dejar en blanco para mantener la actual" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 p-3 border">
                <?php endif; ?>
            </div>
            
            <div class="mb-8">
                <span class="block mb-3 font-semibold text-gray-700">Roles actuales:</span>
                <div class="flex flex-wrap gap-2">
                    <?php $__empty_1 = true; $__currentLoopData = $usuario->roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rol): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-md text-xs font-bold uppercase tracking-wide">
                            <?php echo e($rol->nombre); ?>

                        </span>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <span class="text-sm text-gray-500">Sin roles asignados</span>
                    <?php endif; ?>
                </div>
            </div>

            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg font-semibold shadow-sm transition-colors duration-200 hover:bg-green-700 dark:hover:bg-green-500 w-full flex justify-center items-center gap-2">
                <i class="fas fa-save text-lg"></i> Actualizar Usuario
            </button>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\universidad Celenia\ACTUAL\TALLER DE GRADO 1(9 SEMESTRE)\proyecto\cappias-app\resources\views/admin/editar_usuario.blade.php ENDPATH**/ ?>