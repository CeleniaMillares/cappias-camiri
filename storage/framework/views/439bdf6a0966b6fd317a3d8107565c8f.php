

<?php $__env->startSection('content'); ?>
<?php ($esMiEspacio = request()->boolean('mis')); ?>
<?php ($canDirectiva = $canDirectiva ?? auth()->user()?->hasRole('Directiva')); ?>
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800"><?php echo e($esMiEspacio ? 'Mis Productos' : 'Gestión de Productos'); ?></h1>
        <p class="text-gray-500 text-sm mt-1"><?php echo e($esMiEspacio ? 'Consulta tus productos y su disponibilidad.' : 'Administra el catálogo de artesanías y productos de CAPPIAS.'); ?></p>
    </div>
    
    <?php if(!$esMiEspacio && $canDirectiva): ?>
    <a href="/admin/productos/crear" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg font-semibold text-sm transition-colors bg-green-600 hover:bg-green-700 text-white dark:bg-green-500 dark:hover:bg-green-400 dark:text-gray-900">
        <i class="fas fa-plus"></i> Nuevo Producto
    </a>
    <?php endif; ?>
</div>

<!-- BARRA DE FILTROS -->
<div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-6">
    <form method="GET" action="/admin/productos" class="flex flex-wrap gap-4 items-end">
        <div class="flex-1 min-w-[200px]">
            <label class="block text-sm font-semibold text-gray-700 mb-1">Buscar por nombre:</label>
            <input type="text" name="buscar" value="<?php echo e(request('buscar')); ?>" placeholder="Ej: Tazas, Jarra..." class="w-full border-gray-300 rounded-lg shadow-sm p-2 border focus:ring-blue-500 focus:border-blue-500">
        </div>
        <div class="flex-1 min-w-[150px]">
            <label class="block text-sm font-semibold text-gray-700 mb-1">Categoría:</label>
            <select name="id_categoria" class="w-full border-gray-300 rounded-lg shadow-sm p-2 border focus:ring-blue-500 focus:border-blue-500">
                <option value="">Todas las categorías</option>
                <?php $__currentLoopData = $categorias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($cat->id_categoria); ?>" <?php echo e(request('id_categoria') == $cat->id_categoria ? 'selected' : ''); ?>><?php echo e($cat->nombre); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <?php if(!$esMiEspacio && $canDirectiva): ?>
        <div class="flex-1 min-w-[150px]">
            <label class="block text-sm font-semibold text-gray-700 mb-1">Socio:</label>
            <select name="id_usuario_socio" class="w-full border-gray-300 rounded-lg shadow-sm p-2 border focus:ring-blue-500 focus:border-blue-500">
                <option value="">Todos los socios</option>
                <?php $__currentLoopData = $socios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $soc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($soc->id_usuario); ?>" <?php echo e(request('id_usuario_socio') == $soc->id_usuario ? 'selected' : ''); ?>><?php echo e($soc->nombre); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <?php endif; ?>
        <div class="flex-1 min-w-[170px]">
            <label class="block text-sm font-semibold text-gray-700 mb-1">Ordenar por:</label>
            <select name="orden" class="w-full border-gray-300 rounded-lg shadow-sm p-2 border focus:ring-blue-500 focus:border-blue-500">
                <option value="recientes" <?php echo e(($orden ?? request('orden', 'recientes')) == 'recientes' ? 'selected' : ''); ?>>Más recientes primero</option>
                <option value="antiguos" <?php echo e(($orden ?? request('orden')) == 'antiguos' ? 'selected' : ''); ?>>Más antiguos primero</option>
                <option value="nombre_asc" <?php echo e(($orden ?? request('orden')) == 'nombre_asc' ? 'selected' : ''); ?>>Nombre (A-Z)</option>
                <option value="nombre_desc" <?php echo e(($orden ?? request('orden')) == 'nombre_desc' ? 'selected' : ''); ?>>Nombre (Z-A)</option>
                <option value="precio_asc" <?php echo e(($orden ?? request('orden')) == 'precio_asc' ? 'selected' : ''); ?>>Precio (Menor a Mayor)</option>
                <option value="precio_desc" <?php echo e(($orden ?? request('orden')) == 'precio_desc' ? 'selected' : ''); ?>>Precio (Mayor a Menor)</option>
            </select>
        </div>
        <button type="submit" class="bg-cappias-green text-white px-4 py-2 rounded-lg font-semibold shadow-sm transition-colors duration-200 hover:bg-cappias-green-dark h-[42px]">
            <i class="fas fa-search mr-2"></i> Filtrar
        </button>
        <a href="/admin/productos" class="inline-flex items-center justify-center bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 px-4 py-2 rounded-lg font-semibold shadow-sm transition-colors duration-200 hover:bg-gray-300 dark:hover:bg-gray-600 h-[42px]">
            <i class="fas fa-times mr-2" aria-hidden="true"></i> Limpiar
        </a>
    </form>
</div>

<?php if(session('success')): ?>
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6 shadow-sm">
        <i class="fas fa-check-circle mr-2"></i> <?php echo e(session('success')); ?>

    </div>
<?php endif; ?>

<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-x-auto">
    <table class="min-w-full w-full text-left text-sm text-gray-600 dark:text-gray-200">
        <thead class="bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-200 uppercase font-semibold">
            <tr>
                <th class="px-3 py-2">Producto</th>
                <th class="px-3 py-2">Categoría</th>
                <th class="px-3 py-2">Socio Responsable</th>
                <th class="px-3 py-2">Precio</th>
                <th class="px-3 py-2">Stock</th>
                <th class="px-3 py-2">Estado</th>
                
                <?php if(!$esMiEspacio && $canDirectiva): ?>
                <th class="px-3 py-2">Acciones</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
            <?php $__empty_1 = true; $__currentLoopData = $productos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prod): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                <!-- Columna de Producto: Muestra materiales/técnica para diferenciar homónimos -->
                <td class="px-3 py-2 align-middle">
                    <div class="flex items-center gap-3">
                        <div class="shrink-0 text-center">
                            <?php if($prod->fotografia_url): ?>
                                <a href="<?php echo e(asset('storage/' . $prod->fotografia_url)); ?>" target="_blank" class="inline-block cursor-zoom-in" title="Ver imagen completa">
                                    <img src="<?php echo e(asset('storage/' . $prod->fotografia_url)); ?>" alt="<?php echo e($prod->nombre); ?>" class="w-14 h-14 object-cover rounded-lg border border-gray-200 dark:border-gray-600 mx-auto cursor-zoom-in hover:opacity-80 transition" loading="lazy" decoding="async" width="56" height="56">
                                </a>
                            <?php else: ?>
                                <div class="w-14 h-14 rounded-lg border border-gray-200 dark:border-gray-600 bg-gray-100 dark:bg-gray-700 flex items-center justify-center text-gray-400 mx-auto">
                                    <i class="fas fa-image text-lg"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="min-w-0">
                            <p class="font-bold text-gray-800 dark:text-gray-100 truncate"><?php echo e($prod->nombre); ?></p>
                            <?php if($prod->materiales || $prod->tecnica): ?>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5 truncate">
                                    <?php echo e($prod->materiales ?? ''); ?><?php echo e($prod->tecnica ? ' - ' . $prod->tecnica : ''); ?>

                                </p>
                            <?php endif; ?>
                        </div>
                    </div>
                </td>
                <td class="px-3 py-2 align-middle"><?php echo e($prod->categoria->nombre ?? 'N/A'); ?></td>
                <td class="px-3 py-2 align-middle"><?php echo e($prod->socio->nombre ?? 'N/A'); ?></td>
                <td class="px-3 py-2 align-middle font-semibold text-gray-800 dark:text-gray-100">Bs. <?php echo e(number_format($prod->precio, 2)); ?></td>
                <td class="px-3 py-2 align-middle">
                    <?php if($prod->stock_actual <= $prod->stock_minimo): ?>
                        <span class="bg-red-100 text-red-700 px-2 py-0.5 rounded-full text-xs font-bold border border-red-200">
                            <?php echo e($prod->stock_actual); ?> (Bajo)
                        </span>
                    <?php else: ?>
                        <span class="bg-green-100 text-green-700 px-2 py-0.5 rounded-full text-xs font-bold border border-green-200">
                            <?php echo e($prod->stock_actual); ?>

                        </span>
                    <?php endif; ?>
                </td>
                <td class="px-3 py-2 align-middle">
                    <?php if($prod->activo): ?>
                        <span class="bg-green-100 text-green-800 px-2 py-0.5 rounded-full text-xs font-bold border border-green-200">Activo</span>
                    <?php else: ?>
                        <span class="bg-red-100 text-red-800 px-2 py-0.5 rounded-full text-xs font-bold border border-red-200">Inactivo</span>
                    <?php endif; ?>
                </td>

                <?php if(!$esMiEspacio && $canDirectiva): ?>
                <td class="px-3 py-2 align-middle">
                    <div class="flex flex-wrap gap-2">
                        <button type="button" data-stock-open data-product-id="<?php echo e($prod->id_producto); ?>" data-product-name="<?php echo e($prod->nombre); ?>" data-product-stock="<?php echo e($prod->stock_actual); ?>" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg font-semibold text-xs transition-colors bg-green-600 hover:bg-green-700 text-white dark:bg-green-500 dark:hover:bg-green-400 dark:text-gray-900">
                            <i class="fas fa-plus"></i> Stock
                        </button>
                        <a href="/admin/productos/<?php echo e($prod->id_producto); ?>/editar" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg font-semibold text-xs transition-colors bg-blue-600 hover:bg-blue-700 text-white dark:bg-blue-500 dark:hover:bg-blue-400 dark:text-white">
                            <i class="fas fa-edit"></i> Editar
                        </a>
                        <form method="POST" action="/admin/productos/<?php echo e($prod->id_producto); ?>" class="inline" onsubmit="return confirm(<?php echo e(json_encode($prod->activo ? '¿Desactivar este producto? Ya no aparecerá en las ventas.' : '¿Activar este producto nuevamente?')); ?>);">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <?php if($prod->activo): ?>
                                <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg font-semibold text-xs transition-colors bg-red-600 hover:bg-red-700 text-white dark:bg-red-500 dark:hover:bg-red-400 dark:text-white">
                                    <i class="fas fa-ban"></i> Desactivar
                                </button>
                            <?php else: ?>
                                <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg font-semibold text-xs transition-colors bg-green-600 hover:bg-green-700 text-white dark:bg-green-500 dark:hover:bg-green-400 dark:text-gray-900">
                                    <i class="fas fa-check-circle"></i> Activar
                                </button>
                            <?php endif; ?>
                        </form>
                    </div>
                </td>
                <?php endif; ?>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                    <td colspan="<?php echo e((!$esMiEspacio && $canDirectiva) ? 8 : 7); ?>" class="p-8 text-center text-gray-500">
                    <i class="fas fa-box-open text-4xl text-gray-300 mb-3 block"></i>
                    No se encontraron productos que coincidan con la búsqueda.
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<div class="mt-4">
    <?php echo e($productos->links()); ?>

</div>

<?php if(!$esMiEspacio && $canDirectiva): ?>
<div id="stock-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 sm:p-6" role="dialog" aria-modal="true" aria-labelledby="stock-modal-title">
    <div id="stock-backdrop" class="absolute inset-0 bg-black bg-opacity-50"></div>
    <div class="relative w-full max-w-md rounded-lg bg-white p-6 shadow-xl dark:bg-cappias-surface">
        <button type="button" data-stock-close class="absolute right-4 top-4 rounded-lg p-2 text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-700" aria-label="Cerrar">
            <i class="fas fa-times" aria-hidden="true"></i>
        </button>
        <div class="mb-5 pr-10">
            <h2 id="stock-modal-title" class="text-lg font-bold text-gray-800 dark:text-gray-100">Añadir Stock</h2>
            <p id="stock-product-name" class="mt-1 text-sm text-gray-500 dark:text-gray-300"></p>
            <p id="stock-current" class="mt-1 text-xs text-gray-500 dark:text-gray-400"></p>
        </div>
        <form id="stock-form" method="POST">
            <?php echo csrf_field(); ?>
            <label for="stock-quantity" class="mb-2 block text-sm font-semibold text-gray-700 dark:text-gray-200">Cantidad a sumar</label>
            <input id="stock-quantity" type="number" name="cantidad" min="1" step="1" value="1" required class="mb-5 w-full rounded-lg border p-3 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100">
            <div class="flex justify-end gap-3">
                <button type="button" data-stock-close class="rounded-lg bg-gray-200 px-4 py-2 font-semibold text-gray-700 transition hover:bg-gray-300 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600">Cancelar</button>
                <button type="submit" class="rounded-lg bg-green-600 px-4 py-2 font-semibold text-white transition hover:bg-green-700">Guardar Stock</button>
            </div>
        </form>
    </div>
</div>
<script>
    (function () {
        const modal = document.getElementById('stock-modal');
        const backdrop = document.getElementById('stock-backdrop');
        const form = document.getElementById('stock-form');
        const quantityInput = document.getElementById('stock-quantity');

        function openModal(button) {
            form.action = '/admin/productos/' + encodeURIComponent(button.dataset.productId) + '/stock';
            document.getElementById('stock-product-name').textContent = button.dataset.productName;
            document.getElementById('stock-current').textContent = 'Stock actual: ' + button.dataset.productStock;
            quantityInput.value = '1';
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
            setTimeout(function () { quantityInput.focus(); }, 50);
        }

        function closeModal() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        }

        document.querySelectorAll('[data-stock-open]').forEach(function (button) {
            button.addEventListener('click', function () { openModal(button); });
        });

        document.querySelectorAll('[data-stock-close]').forEach(function (button) {
            button.addEventListener('click', closeModal);
        });

        backdrop.addEventListener('click', closeModal);
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && !modal.classList.contains('hidden')) closeModal();
        });
    })();
</script>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\universidad Celenia\ACTUAL\TALLER DE GRADO 1(9 SEMESTRE)\proyecto\cappias-app\resources\views/admin/productos/index.blade.php ENDPATH**/ ?>