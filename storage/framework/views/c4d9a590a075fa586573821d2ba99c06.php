<?php $__env->startSection('content'); ?>
<div class="mb-8">
    <h1 class="text-3xl font-extrabold text-gray-800">Panel de Control</h1>
    <p class="text-gray-500 mt-1">Resumen según tus roles en CAPPIAS Camiri.</p>
</div>

<?php if($canAdmin): ?>
<div class="mb-10">
    <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2"><i class="fas fa-shield-alt text-slate-600"></i> Resumen de Sistema</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 border-l-4 border-l-slate-600">
            <h3 class="text-gray-500 text-sm font-bold uppercase tracking-wide">Usuarios</h3>
            <p class="text-3xl font-extrabold text-gray-800 mt-1"><?php echo e($totalUsuarios ?? 0); ?></p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 border-l-4 border-l-slate-600">
            <h3 class="text-gray-500 text-sm font-bold uppercase tracking-wide">Auditorías</h3>
            <p class="text-3xl font-extrabold text-gray-800 mt-1"><?php echo e($totalAuditorias ?? 0); ?></p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <h3 class="text-gray-500 text-sm font-bold uppercase tracking-wide mb-2">Últimas acciones</h3>
            <ul class="text-sm text-gray-600 space-y-1">
                <?php $__empty_1 = true; $__currentLoopData = ($ultimasAcciones ?? collect()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <li class="truncate"><?php echo e($a->accion); ?> - <?php echo e($a->entidad); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <li class="text-gray-400">Sin registros.</li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</div>
<?php endif; ?>

<?php if($canDirectiva): ?>
<div class="mb-10">
    <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2"><i class="fas fa-chart-line text-blue-600"></i> Resumen de Gestión</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 border-l-4 border-l-cappias-green">
            <h3 class="text-gray-500 text-sm font-bold uppercase tracking-wide">Ventas del Mes</h3>
            <p class="text-3xl font-extrabold text-gray-800 mt-1">Bs. <?php echo e(number_format($ventasMes ?? 0, 2)); ?></p>
            <p class="text-xs text-gray-500 mt-1">Global: Bs. <?php echo e(number_format($totalVentasGlobales ?? 0, 2)); ?></p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 border-l-4 border-l-green-500">
            <h3 class="text-gray-500 text-sm font-bold uppercase tracking-wide">Ingresos CAPPIAS</h3>
            <p class="text-3xl font-extrabold text-gray-800 mt-1">Bs. <?php echo e(number_format($ingresosCappias ?? 0, 2)); ?></p>
            <p class="text-xs text-gray-500 mt-1">Inscripciones Activas: <?php echo e($inscripcionesActivas ?? 0); ?></p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 border-l-4 border-l-cappias-blue">
            <h3 class="text-gray-500 text-sm font-bold uppercase tracking-wide">Cursos Activos</h3>
            <p class="text-3xl font-extrabold text-gray-800 mt-1"><?php echo e($totalCursosActivos ?? 0); ?></p>
            <p class="text-xs text-gray-500 mt-1">Socios: <?php echo e($totalSocios ?? 0); ?> | Alumnos: <?php echo e($totalAlumnos ?? 0); ?></p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2"><i class="fas fa-boxes text-red-500"></i> Productos por Agotarse</h3>
            <?php if(($productosBajoStock ?? collect())->isEmpty()): ?>
                <div class="bg-green-50 text-green-700 p-4 rounded-lg flex items-center gap-3"><i class="fas fa-check-circle text-xl"></i><p>Todo el inventario está en niveles óptimos.</p></div>
            <?php else: ?>
                <ul class="space-y-3">
                    <?php $__currentLoopData = $productosBajoStock; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prod): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="flex justify-between items-center bg-red-50 border border-red-100 p-3 rounded-lg">
                        <div>
                            <p class="font-bold text-gray-800"><?php echo e($prod->nombre); ?></p>
                            <p class="text-xs text-gray-500">Categoría: <?php echo e($prod->categoria->nombre ?? 'N/A'); ?></p>
                        </div>
                        <span class="bg-white text-red-600 px-3 py-1 rounded-full text-sm font-bold shadow-sm border border-red-200">Quedan: <?php echo e($prod->stock_actual); ?> / Mín: <?php echo e($prod->stock_minimo); ?></span>
                    </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            <?php endif; ?>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2"><i class="fas fa-history text-cappias-green"></i> Últimas Ventas</h3>
            <?php if(($ultimasVentas ?? collect())->isEmpty()): ?>
                <p class="text-gray-500 text-center py-4">Aún no hay ventas registradas.</p>
            <?php else: ?>
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 text-gray-600"><tr><th class="py-2 px-3 rounded-l-lg">Hora</th><th class="py-2 px-3">Registrado por</th><th class="py-2 px-3 rounded-r-lg text-right">Total</th></tr></thead>
                    <tbody>
                        <?php $__currentLoopData = $ultimasVentas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $venta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="border-b border-gray-50 last:border-0">
                            <td class="py-3 px-3 text-gray-600"><?php echo e($venta->created_at->timezone('America/La_Paz')->format('H:i')); ?></td>
                            <td class="py-3 px-3 font-medium"><?php echo e($venta->directiva->nombre ?? 'Usuario'); ?></td>
                            <td class="py-3 px-3 text-right font-bold text-green-600">Bs. <?php echo e(number_format($venta->total, 2)); ?></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<?php if($canSocioInstructor): ?>
<div class="mb-10">
    <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2"><i class="fas fa-user text-green-600"></i> Mi Resumen Personal</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 border-l-4 border-l-green-600">
            <h3 class="text-gray-500 text-sm font-bold uppercase tracking-wide">Mis Ventas</h3>
            <p class="text-3xl font-extrabold text-gray-800 mt-1">Bs. <?php echo e(number_format($misVentas ?? 0, 2)); ?></p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 border-l-4 border-l-blue-500">
            <h3 class="text-gray-500 text-sm font-bold uppercase tracking-wide">Mis Cursos</h3>
            <p class="text-3xl font-extrabold text-gray-800 mt-1"><?php echo e($misCursos ?? 0); ?></p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 border-l-4 border-l-amber-500">
            <h3 class="text-gray-500 text-sm font-bold uppercase tracking-wide">Mis Pagos</h3>
            <p class="text-3xl font-extrabold text-gray-800 mt-1">Bs. <?php echo e(number_format($misPagos ?? 0, 2)); ?></p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Mis Productos</h3>
            <ul class="space-y-2">
                <?php $__empty_1 = true; $__currentLoopData = ($misProductos ?? collect()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prod): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <li class="flex justify-between items-center bg-gray-50 p-2 rounded">
                    <span><?php echo e($prod->nombre); ?></span>
                    <span class="text-sm font-bold bg-blue-100 text-blue-700 px-2 py-1 rounded">Stock: <?php echo e($prod->stock_actual); ?></span>
                </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <li class="text-gray-500 text-sm">No tienes productos registrados.</li>
                <?php endif; ?>
            </ul>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Mis Ventas Recientes</h3>
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50"><tr><th class="p-2">Producto</th><th class="p-2">Cant.</th><th class="p-2">Total</th></tr></thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = ($misVentasRecientes ?? collect()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="border-b">
                        <td class="p-2"><?php echo e($v->producto->nombre ?? 'N/A'); ?></td>
                        <td class="p-2"><?php echo e($v->cantidad); ?></td>
                        <td class="p-2 font-bold text-green-600">Bs. <?php echo e(number_format($v->subtotal, 2)); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="3" class="p-2 text-gray-500 text-center">No hay ventas registradas.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\universidad Celenia\ACTUAL\TALLER DE GRADO 1(9 SEMESTRE)\proyecto\cappias-app\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>