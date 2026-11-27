<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos - CAPPIAS</title>
    <?php echo $__env->make('partials.theme-head', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</head>
<body class="bg-gray-50">
        <nav class="bg-white shadow-sm p-4">
        <div class="max-w-7xl mx-auto flex justify-between items-center gap-4">
            <a href="/" class="font-bold text-xl text-slate-800"><img src="<?php echo e(asset('img/logo_cappias.png')); ?>" alt="CAPPIAS" class="h-10 w-auto"></a>
            <div class="flex flex-wrap items-center justify-end gap-3 sm:gap-4">
                <a href="/" class="font-semibold text-gray-600 hover:text-green-600">← Volver al Inicio</a>
                <a href="/vitrina/cursos" class="font-semibold text-gray-600 hover:text-green-600">Cursos</a>
                <a href="/vitrina/productos" class="font-semibold text-green-600">Productos</a>
                <a href="/vitrina/ferias" class="font-semibold text-gray-600 hover:text-green-600">Ferias</a>
                <button type="button" data-theme-toggle class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-gray-200 bg-white p-2 text-gray-700" aria-label="Activar modo oscuro" aria-pressed="false" title="Activar modo oscuro"><i class="fas fa-moon" aria-hidden="true"></i></button>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto p-6 mt-8">
        <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <h1 class="text-3xl font-bold text-gray-800 dark:text-gray-100">Catálogo de Productos</h1>
            <a href="/" class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700"><i class="fas fa-arrow-left" aria-hidden="true"></i> Volver a la Página Principal</a>
        </div>
<div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <?php $__currentLoopData = $productos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prod): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100 p-4 flex flex-col">
                <?php if($prod->fotografia_url): ?>
                    <a href="<?php echo e(asset('storage/' . $prod->fotografia_url)); ?>" target="_blank" class="block cursor-zoom-in" title="Ver imagen completa">
                        <img src="<?php echo e(asset('storage/' . $prod->fotografia_url)); ?>" alt="Fotografía de <?php echo e($prod->nombre); ?>" loading="lazy" decoding="async" class="w-full h-40 object-cover rounded-lg mb-3 cursor-zoom-in hover:opacity-80 transition">
                    </a>
                <?php endif; ?>
                <h2 class="font-bold text-lg"><?php echo e($prod->nombre); ?></h2>
                <p class="text-gray-500 text-sm">Socio: <?php echo e($prod->socio->nombre ?? 'N/A'); ?></p>
                <p class="text-xl font-bold text-green-600 mt-2">Bs. <?php echo e(number_format($prod->precio, 2)); ?></p>
                <p class="text-xs text-gray-400 mb-3">Stock: <?php echo e($prod->stock_actual); ?></p>
                <p class="mt-auto text-sm font-semibold text-gray-600">Disponible para venta en ferias y sede</p>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div class="mt-6">
            <?php echo e($productos->links()); ?>

        </div>
    </div>
</body>
</html><?php /**PATH C:\universidad Celenia\ACTUAL\TALLER DE GRADO 1(9 SEMESTRE)\proyecto\cappias-app\resources\views/publico/productos.blade.php ENDPATH**/ ?>