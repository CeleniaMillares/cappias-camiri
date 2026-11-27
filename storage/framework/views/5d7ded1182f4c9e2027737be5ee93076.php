<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Mi Perfil de Socio</h1>

    <?php if(session('success')): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6 shadow-sm">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>
    <?php if($errors->any()): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6 shadow-sm">
            <?php echo e($errors->first()); ?>

        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Datos Personales -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <h2 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2"><i class="fas fa-user-edit text-blue-500 mr-2"></i> Datos Personales</h2>
            <form method="POST" action="/admin/mi-perfil-socio">
                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                
                <div class="mb-3">
                    <label class="block text-sm font-semibold mb-1">Nombre:</label>
                    <input type="text" name="nombre" value="<?php echo e($user->nombre); ?>" class="w-full border p-2 rounded-lg" required>
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-semibold mb-1">Correo:</label>
                    <input type="email" name="correo" value="<?php echo e($user->correo); ?>" class="w-full border p-2 rounded-lg" required>
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-semibold mb-1">Teléfono:</label>
                    <input type="text" name="telefono" value="<?php echo e($socio->telefono); ?>" class="w-full border p-2 rounded-lg" required inputmode="numeric" minlength="7" maxlength="8" pattern="[0-9]{7,8}">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold mb-1">Dirección:</label>
                    <input type="text" name="direccion" value="<?php echo e($socio->direccion); ?>" class="w-full border p-2 rounded-lg">
                </div>

                <!-- Campos no editables -->
                <div class="bg-gray-50 p-3 rounded-lg border border-gray-200 mb-4">
                    <p class="text-sm text-gray-600"><strong>CI:</strong> <?php echo e($socio->ci); ?></p>
                    <p class="text-sm text-gray-600"><strong>Fecha de Inscripción:</strong> <?php echo e(\Carbon\Carbon::parse($socio->fecha_inscripcion)->format('d/m/Y')); ?> (No editable)</p>
                </div>

                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg font-semibold shadow-sm transition-colors duration-200 hover:bg-green-700 dark:hover:bg-green-500 w-full"><i class="fas fa-save mr-2" aria-hidden="true"></i> Actualizar Datos</button>
            </form>
        </div>

        <!-- Cambiar Contraseña -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <h2 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2"><i class="fas fa-lock text-yellow-500 mr-2"></i> Cambiar Contraseña</h2>
            <form method="POST" action="/admin/mi-perfil-socio/password">
                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                
                <div class="mb-3">
                    <label class="block text-sm font-semibold mb-1">Contraseña Actual:</label>
                    <input type="password" name="contrasena_actual" class="w-full border p-2 rounded-lg" required>
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-semibold mb-1">Nueva Contraseña:</label>
                    <input type="password" name="contrasena_nueva" class="w-full border p-2 rounded-lg" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold mb-1">Confirmar Nueva Contraseña:</label>
                    <input type="password" name="contrasena_nueva_confirmation" class="w-full border p-2 rounded-lg" required>
                </div>
                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg font-semibold shadow-sm transition-colors duration-200 hover:bg-green-700 dark:hover:bg-green-500 w-full"><i class="fas fa-key mr-2" aria-hidden="true"></i> Cambiar Contraseña</button>
            </form>
        </div>
    </div>

    <!-- Historial de Pagos -->
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 mt-6">
        <h2 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2"><i class="fas fa-history text-green-500 mr-2"></i> Historial de Pagos</h2>
        <table class="w-full text-left text-sm text-gray-600 dark:text-gray-200">
            <thead class="bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-200 uppercase font-semibold">
                <tr>
                    <th class="p-3">Fecha</th>
                    <th class="p-3">Tipo</th>
                    <th class="p-3">Periodo</th>
                    <th class="p-3 text-right">Monto</th>
                    <th class="p-3">Estado</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                <?php $__empty_1 = true; $__currentLoopData = $pagos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pago): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="p-3"><?php echo e(\Carbon\Carbon::parse($pago->fecha_pago)->format('d/m/Y')); ?></td>
                    <td class="p-3 font-bold"><?php echo e($pago->tipo); ?></td>
                    <td class="p-3"><?php echo e($pago->periodo ?? '-'); ?></td>
                    <td class="p-3 text-right font-bold text-green-600">Bs. <?php echo e(number_format($pago->monto, 2)); ?></td>
                    <td class="p-3">
                        <?php if($pago->estado === 'CONFIRMADO'): ?>
                            <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-bold">Pagado</span>
                        <?php elseif($pago->estado === 'PENDIENTE'): ?>
                            <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs font-bold">Pendiente</span>
                        <?php else: ?>
                            <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs font-bold"><?php echo e($pago->estado); ?></span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="5" class="p-6 text-center text-gray-500">No hay pagos registrados.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        <p class="text-xs text-gray-400 mt-3"><i class="fas fa-info-circle mr-1"></i> Los pagos son registrados únicamente por la Directiva.</p>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 mt-6">
        <h2 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2"><i class="fas fa-store text-blue-500 mr-2"></i> Ferias</h2>
        <div class="space-y-4">
            <?php $__empty_1 = true; $__currentLoopData = $ferias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feria): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php ($participacion = $feria->socios->first()); ?>
                <div class="flex flex-col gap-3 rounded-lg border border-gray-200 p-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="font-semibold text-gray-800"><?php echo e($feria->nombre); ?></h3>
                        <p class="text-sm text-gray-600"><?php echo e(\Carbon\Carbon::parse($feria->fecha)->format('d/m/Y')); ?> · <?php echo e($feria->lugar); ?></p>
                    </div>
                    <?php if($participacion): ?>
                        <span class="inline-flex w-fit rounded-full px-3 py-1 text-sm font-semibold <?php echo e($participacion->pivot->estado === 'CONFIRMADO' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700'); ?>">
                            <?php echo e($participacion->pivot->estado); ?>

                        </span>
                    <?php else: ?>
                        <form method="POST" action="/perfil/socio/feria/<?php echo e($feria->id_feria); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-blue-700">
                                Solicitar Participación
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-sm text-gray-500">No hay ferias futuras disponibles.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\universidad Celenia\ACTUAL\TALLER DE GRADO 1(9 SEMESTRE)\proyecto\cappias-app\resources\views/admin/perfil/socio.blade.php ENDPATH**/ ?>