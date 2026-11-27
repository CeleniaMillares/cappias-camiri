

<?php $__env->startSection('content'); ?>
<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Auditoría del Sistema</h1>
        <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">Historial detallado de las acciones registradas en el sistema.</p>
    </div>
</div>

<form method="GET" action="/admin/auditoria" class="bg-white dark:bg-gray-800 p-4 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 mb-6 grid grid-cols-1 md:grid-cols-5 gap-3 items-end">
    <div>
        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Gestión (año):</label>
        <input type="number" name="gestion" min="2000" max="2100" value="<?php echo e(request('gestion', $gestion ?? '')); ?>" placeholder="Ej. 2026" class="w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 rounded-lg shadow-sm p-2 border text-sm">
    </div>
    <div>
        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Desde:</label>
        <input type="date" name="fecha_inicio" value="<?php echo e(request('fecha_inicio', $fechaInicio ?? '')); ?>" class="w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 rounded-lg shadow-sm p-2 border text-sm">
    </div>
    <div>
        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Hasta:</label>
        <input type="date" name="fecha_fin" value="<?php echo e(request('fecha_fin', $fechaFin ?? '')); ?>" class="w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 rounded-lg shadow-sm p-2 border text-sm">
    </div>
    <div class="flex gap-2 md:col-span-2 md:justify-end">
        <button type="submit" class="bg-cappias-green text-white px-4 py-2 rounded-lg font-semibold shadow-sm transition hover:bg-cappias-green-dark">
            <i class="fas fa-search mr-2"></i> Filtrar
        </button>
        <a href="/admin/auditoria/pdf?gestion=<?php echo e(request('gestion', $gestion ?? '')); ?>&fecha_inicio=<?php echo e(request('fecha_inicio', $fechaInicio ?? '')); ?>&fecha_fin=<?php echo e(request('fecha_fin', $fechaFin ?? '')); ?>" class="inline-flex items-center bg-red-600 text-white px-4 py-2 rounded-lg font-semibold shadow-sm transition hover:bg-red-700">
            <i class="fas fa-file-pdf mr-2"></i> Descargar PDF
        </a>
        <a href="/admin/auditoria" class="inline-flex items-center bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 px-4 py-2 rounded-lg font-semibold shadow-sm transition hover:bg-gray-300 dark:hover:bg-gray-600">
            <i class="fas fa-times mr-2"></i> Limpiar
        </a>
    </div>
</form>
<p class="text-xs text-gray-500 dark:text-gray-400 mb-4">Si indicas una gestión, el reporte usa el año completo (01/01 al 31/12) y tiene prioridad sobre Desde/Hasta.</p>

<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-gray-600 dark:text-gray-200">
            <thead class="bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-200 uppercase font-semibold">
                <tr>
                    <th class="p-4">Fecha / Hora</th>
                    <th class="p-4">Usuario</th>
                    <th class="p-4">Acción</th>
                    <th class="p-4">Módulo</th>
                    <th class="p-4">Descripción detallada</th>
                    <th class="p-4">Detalles</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                <?php $__empty_1 = true; $__currentLoopData = $registros; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $antes = is_array($reg->datos_anteriores) ? $reg->datos_anteriores : (json_decode($reg->datos_anteriores ?? '[]', true) ?: []);
                    $despues = is_array($reg->datos_nuevos) ? $reg->datos_nuevos : (json_decode($reg->datos_nuevos ?? '[]', true) ?: []);
                    $campos = array_values(array_unique(array_merge(array_keys($antes), array_keys($despues))));
                ?>
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition align-top">
                    <td class="p-4 text-xs text-gray-500 dark:text-gray-400 whitespace-nowrap">
                        <i class="far fa-clock mr-1"></i> <?php echo e($reg->created_at->timezone('America/La_Paz')->format('d/m/Y H:i:s')); ?>

                    </td>
                    <td class="p-4">
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 bg-gray-200 dark:bg-gray-600 text-gray-600 dark:text-gray-200 rounded-full flex items-center justify-center font-bold text-xs">
                                <?php echo e(substr($reg->nombre_usuario ?? 'Sistema', 0, 1)); ?>

                            </div>
                            <span class="font-semibold text-gray-800 dark:text-gray-100"><?php echo e($reg->nombre_usuario ?? 'Sistema'); ?></span>
                        </div>
                    </td>
                    <td class="p-4">
                        <?php if($reg->accion === 'CREAR'): ?>
                            <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-[11px] font-bold uppercase tracking-wider"><i class="fas fa-plus-circle mr-1"></i> Crear</span>
                        <?php elseif($reg->accion === 'EDITAR'): ?>
                            <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-[11px] font-bold uppercase tracking-wider"><i class="fas fa-edit mr-1"></i> Editar</span>
                        <?php elseif($reg->accion === 'ELIMINAR'): ?>
                            <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-[11px] font-bold uppercase tracking-wider"><i class="fas fa-trash-alt mr-1"></i> Eliminar</span>
                        <?php elseif($reg->accion === 'RESTAURAR'): ?>
                            <span class="bg-teal-100 text-teal-700 px-2 py-1 rounded text-[11px] font-bold uppercase tracking-wider"><i class="fas fa-undo mr-1"></i> Restaurar</span>
                        <?php elseif($reg->accion === 'PROMOVER'): ?>
                            <span class="bg-purple-100 text-purple-700 px-2 py-1 rounded text-[11px] font-bold uppercase tracking-wider"><i class="fas fa-arrow-up mr-1"></i> Designar Cargo</span>
                        <?php elseif($reg->accion === 'RETIRAR'): ?>
                            <span class="bg-orange-100 text-orange-700 px-2 py-1 rounded text-[11px] font-bold uppercase tracking-wider"><i class="fas fa-arrow-down mr-1"></i> Retirar Cargo</span>
                        <?php else: ?>
                            <span class="bg-gray-100 text-gray-700 px-2 py-1 rounded text-[11px] font-bold uppercase tracking-wider"><?php echo e($reg->accion); ?></span>
                        <?php endif; ?>
                    </td>
                    <td class="p-4"><span class="font-medium text-gray-700 dark:text-gray-200 bg-gray-100 dark:bg-gray-700 px-3 py-1 rounded-lg"><?php echo e($reg->entidad); ?></span></td>
                    <td class="p-4 text-gray-700 dark:text-gray-300"><?php echo e($reg->descripcion ?: ($reg->accion.' '.$reg->entidad)); ?></td>
                    <td class="p-4">
                        <?php if(count($campos)): ?>
                            <button type="button" data-audit-open="audit-<?php echo e($reg->id_auditoria); ?>" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg font-semibold text-xs bg-slate-700 hover:bg-slate-800 text-white dark:bg-slate-600 dark:hover:bg-slate-500">
                                <i class="fas fa-eye"></i> Ver Detalles
                            </button>
                            <div id="audit-<?php echo e($reg->id_auditoria); ?>" class="hidden fixed inset-0 z-50 bg-black/50 p-4 items-center justify-center" data-audit-modal>
                                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-xl max-w-4xl w-full max-h-[85vh] overflow-hidden">
                                    <div class="flex items-center justify-between p-4 border-b border-gray-200 dark:border-gray-700">
                                        <div>
                                            <h3 class="font-bold text-gray-800 dark:text-gray-100">Detalle de auditoría</h3>
                                            <p class="text-xs text-gray-500 dark:text-gray-400"><?php echo e($reg->descripcion ?: ($reg->accion.' '.$reg->entidad)); ?></p>
                                        </div>
                                        <button type="button" data-audit-close class="text-gray-500 hover:text-gray-800 dark:text-gray-300 dark:hover:text-white"><i class="fas fa-times text-lg"></i></button>
                                    </div>
                                    <div class="p-4 overflow-auto max-h-[70vh]">
                                        <table class="w-full text-sm border border-gray-200 dark:border-gray-700">
                                            <thead class="bg-gray-50 dark:bg-gray-700">
                                                <tr>
                                                    <th class="p-2 border dark:border-gray-600 text-left">Campo</th>
                                                    <th class="p-2 border dark:border-gray-600 text-left text-red-700 dark:text-red-300">Valor anterior</th>
                                                    <th class="p-2 border dark:border-gray-600 text-left text-green-700 dark:text-green-300">Valor nuevo</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $__currentLoopData = $campos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $campo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <?php
                                                        $va = $antes[$campo] ?? null;
                                                        $vn = $despues[$campo] ?? null;
                                                        $fmt = function($v) {
                                                            if (is_null($v) || $v === '') return 'vacío';
                                                            if (is_bool($v)) return $v ? 'sí' : 'no';
                                                            if (is_array($v)) return json_encode($v, JSON_UNESCAPED_UNICODE);
                                                            return (string) $v;
                                                        };
                                                    ?>
                                                    <tr class="<?php echo e($va !== $vn ? 'bg-yellow-50/40 dark:bg-yellow-900/10' : ''); ?>">
                                                        <td class="p-2 border dark:border-gray-600 font-medium"><?php echo e(\Illuminate\Support\Str::of($campo)->replace('_',' ')->ucfirst()); ?></td>
                                                        <td class="p-2 border dark:border-gray-600 text-red-700 dark:text-red-300"><?php echo e($fmt($va)); ?></td>
                                                        <td class="p-2 border dark:border-gray-600 text-green-700 dark:text-green-300"><?php echo e($fmt($vn)); ?></td>
                                                    </tr>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        <?php else: ?>
                            <span class="text-xs text-gray-400">Sin detalle</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="6" class="p-12 text-center text-gray-500 dark:text-gray-400">
                        <i class="fas fa-history text-5xl text-gray-200 dark:text-gray-600 mb-3 block"></i>
                        <p class="text-lg font-semibold text-gray-600 dark:text-gray-300">No hay registros todavía</p>
                        <p class="text-sm">Las acciones de los usuarios aparecerán aquí automáticamente.</p>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="px-4 py-3 border-t border-gray-100 dark:border-gray-700">
        <?php echo e($registros->links()); ?>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-audit-open]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const modal = document.getElementById(btn.dataset.auditOpen);
            if (!modal) return;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        });
    });
    document.querySelectorAll('[data-audit-modal]').forEach(function (modal) {
        modal.addEventListener('click', function (e) {
            if (e.target === modal || e.target.closest('[data-audit-close]')) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        });
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('[data-audit-modal].flex').forEach(function (m) {
                m.classList.add('hidden'); m.classList.remove('flex');
            });
        }
    });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\universidad Celenia\ACTUAL\TALLER DE GRADO 1(9 SEMESTRE)\proyecto\cappias-app\resources\views/admin/auditoria.blade.php ENDPATH**/ ?>