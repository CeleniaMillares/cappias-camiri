

<?php $__env->startSection('content'); ?>
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="/admin/usuarios" class="mb-2 inline-flex items-center bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 px-4 py-2 rounded-lg font-semibold shadow-sm transition-colors duration-200 hover:bg-gray-300 dark:hover:bg-gray-600">
            <i class="fas fa-arrow-left mr-1"></i> Volver a la lista
        </a>
        <h1 class="text-2xl font-bold text-gray-800">Registrar Nuevo Usuario</h1>
    </div>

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
        <form method="POST" action="/admin/usuarios">
            <?php echo csrf_field(); ?>
            
            <div class="mb-5">
                <label class="block mb-2 font-semibold text-gray-700">Nombre Completo:</label>
                <input type="text" name="nombre" value="<?php echo e(old('nombre')); ?>" placeholder="Ej: Juan Pérez" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 p-3 border" required>
            </div>

            <div class="mb-5">
                <label class="block mb-2 font-semibold text-gray-700">Correo Electrónico:</label>
                <input type="email" name="correo" value="<?php echo e(old('correo')); ?>" placeholder="correo@ejemplo.com" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 p-3 border" required>
            </div>

            <div class="mb-5">
                <label class="block mb-2 font-semibold text-gray-700">Contraseña Inicial:</label>
                <input type="password" name="contrasena" placeholder="Mínimo 6 caracteres" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 p-3 border" required>
            </div>
            
            <div class="mb-8">
                <label class="block mb-3 font-semibold text-gray-700">Asignar Roles:</label>
                <div class="grid grid-cols-2 gap-3">
                    <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rol): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <label class="flex items-center gap-3 bg-gray-50 p-3 rounded-lg border border-gray-200 cursor-pointer hover:bg-gray-100 transition">
                        <input type="checkbox" name="roles[]" value="<?php echo e($rol->id_rol); ?>" class="w-5 h-5 text-blue-600 rounded focus:ring-blue-500">
                        <span class="font-medium text-gray-700"><?php echo e($rol->nombre); ?></span>
                    </label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <button type="submit" class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition w-full font-bold shadow-sm flex justify-center items-center gap-2">
                <i class="fas fa-user-plus text-lg"></i> Crear Usuario
            </button>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\universidad Celenia\ACTUAL\TALLER DE GRADO 1(9 SEMESTRE)\proyecto\cappias-app\resources\views/admin/crear_usuario.blade.php ENDPATH**/ ?>