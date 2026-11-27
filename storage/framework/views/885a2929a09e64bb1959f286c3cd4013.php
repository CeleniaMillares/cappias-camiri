<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Parámetros del Sistema</h1>
        <p class="text-gray-500 text-sm mt-1">Configura los valores globales y la imagen del QR de pagos.</p>
    </div>

    <?php if(session('success')): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6 shadow-sm">
            <i class="fas fa-check-circle mr-2"></i> <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>
    <?php if($errors->any()): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6 shadow-sm" role="alert">
            <?php echo e($errors->first()); ?>

        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        
        <!-- QR OFICIAL -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <h2 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2"><i class="fas fa-qrcode text-blue-500 mr-2"></i> QR Oficial de Pagos</h2>
            
            <?php
                $qrPath = \App\Models\Parametro::where('clave', 'qr_image_url')->value('valor');
            ?>

            <div class="text-center mb-4">
                <?php if($qrPath): ?>
                    <img src="<?php echo e(asset('storage/' . $qrPath)); ?>" class="mx-auto w-48 h-48 object-contain border p-2 rounded bg-gray-50 shadow-sm" alt="QR CAPPIAS">
                <?php else: ?>
                    <div class="w-48 h-48 mx-auto bg-gray-100 border-2 border-dashed rounded flex items-center justify-center text-gray-400">
                        <span class="text-sm">Sin imagen subida</span>
                    </div>
                <?php endif; ?>
            </div>

            <form method="POST" action="/admin/parametros/qr" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Subir nueva imagen de QR:</label>
                    <input type="file" name="qr_image" accept="image/*" required
                        class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                </div>
                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg font-semibold shadow-sm transition-colors duration-200 hover:bg-green-700 dark:hover:bg-green-500 w-full text-sm">
                    <i class="fas fa-upload mr-2"></i> Actualizar Imagen Oficial
                </button>
            </form>
        </div>

        <!-- PARÁMETROS NUMÉRICOS -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <h2 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2"><i class="fas fa-cogs text-gray-500 mr-2"></i> Valores Globales</h2>
            <form method="POST" action="/admin/parametros">
                <?php echo csrf_field(); ?>
                <?php $__currentLoopData = $parametros; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $param): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if(!in_array($param->clave, ['qr_oficial', 'qr_image_url'], true)): ?> <!-- Ocultamos el QR de la lista de texto -->
                    <div class="mb-4">
                        <label class="block mb-1 font-semibold text-sm text-gray-700 capitalize"><?php echo e(str_replace('_', ' ', $param->clave)); ?>:</label>
                        <?php
                            $esPorcentaje = in_array($param->clave, ['comision_venta', 'comision_curso', 'comision_excepcion'], true);
                            $esEntero = in_array($param->clave, ['stock_minimo', 'cupo_minimo', 'cupo_maximo'], true);
                            $esMonto = in_array($param->clave, ['monto_inscripcion', 'monto_mensualidad'], true);
                        ?>
                        <input type="number" step="<?php echo e($esEntero ? '1' : '0.01'); ?>" min="<?php echo e($esMonto ? '0.01' : '0'); ?>" <?php if($esPorcentaje): ?> max="100" <?php endif; ?>
                            name="parametros[<?php echo e($param->id_parametro); ?>]" value="<?php echo e(old('parametros.'.$param->id_parametro, $param->valor)); ?>"
                            class="w-full border p-2 rounded text-sm dark:bg-gray-800 dark:text-white dark:border-gray-600">
                    </div>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg font-semibold shadow-sm transition-colors duration-200 hover:bg-green-700 dark:hover:bg-green-500 w-full text-sm mt-2">
                    <i class="fas fa-save mr-2"></i> Guardar Valores
                </button>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\universidad Celenia\ACTUAL\TALLER DE GRADO 1(9 SEMESTRE)\proyecto\cappias-app\resources\views/admin/parametros.blade.php ENDPATH**/ ?>