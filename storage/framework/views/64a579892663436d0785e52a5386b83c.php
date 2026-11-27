<?php $__env->startSection('content'); ?>
<?php ($esMiEspacio = request()->boolean('mis')); ?>
<?php ($canDirectiva = $canDirectiva ?? auth()->user()?->hasRole('Directiva')); ?>
<div class="flex flex-wrap justify-between items-center gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800"><?php echo e($esMiEspacio ? 'Mis Alumnos' : 'Gestión de Alumnos'); ?></h1>
        <p class="text-gray-500 text-sm mt-1"><?php echo e($esMiEspacio ? 'Consulta los alumnos de tus cursos.' : 'Consulta alumnos, inscripciones y pagos pendientes.'); ?></p>
    </div>
    <?php if(!$esMiEspacio && $canDirectiva): ?>
        <div class="flex flex-wrap gap-2">
            <a href="/admin/alumnos/inscribir" class="bg-cappias-green text-white px-4 py-2 rounded-lg hover:bg-cappias-green-dark font-semibold">
                <i class="fas fa-user-plus mr-1"></i> Inscribir Alumno
            </a>
        </div>
    <?php endif; ?>
</div>

<?php if(session('success')): ?>
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6"><?php echo e(session('success')); ?></div>
<?php endif; ?>
<?php if(session('error')): ?>
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6"><?php echo e(session('error')); ?></div>
<?php endif; ?>

<form method="GET" action="/admin/alumnos" class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-6 flex flex-wrap gap-3 items-end">
    <div class="flex-1 min-w-[220px]">
        <label for="buscar" class="block text-sm font-semibold text-gray-700 mb-1">Buscar por nombre o CI</label>
        <input id="buscar" type="text" name="buscar" value="<?php echo e($buscar); ?>" class="w-full border-gray-300 rounded-lg p-2 border" placeholder="Nombre o CI">
    </div>
    <button type="submit" class="bg-blue-600 px-4 py-2 rounded-lg font-semibold text-white shadow-sm transition-colors duration-200 hover:bg-blue-700 dark:hover:bg-blue-500"><i class="fas fa-search mr-2" aria-hidden="true"></i> Buscar</button>
    <a href="/admin/alumnos" class="inline-flex items-center bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 px-4 py-2 rounded-lg font-semibold shadow-sm transition-colors duration-200 hover:bg-gray-300 dark:hover:bg-gray-600"><i class="fas fa-times mr-2" aria-hidden="true"></i> Limpiar</a>
</form>

<section class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden mb-8">
    <div class="p-4 border-b">
        <h2 class="text-lg font-bold text-gray-800">Alumnos</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-gray-600 dark:text-gray-200">
            <thead class="bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-200 uppercase font-semibold">
                <tr>
                    <th class="p-4">Nombre</th>
                    <th class="p-4">CI</th>
                    <th class="p-4">Teléfono</th>
                    <th class="p-4">Edad</th>
                    <th class="p-4">Inscripciones</th>
                    <th class="p-4">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                <?php $__empty_1 = true; $__currentLoopData = $alumnos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $alumno): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="p-4 font-semibold text-gray-800"><?php echo e($alumno->nombres); ?></td>
                        <td class="p-4"><?php echo e($alumno->ci); ?></td>
                        <td class="p-4"><?php echo e($alumno->telefono); ?></td>
                        <td class="p-4"><?php echo e($alumno->edad); ?></td>
                        <td class="p-4"><?php echo e($alumno->inscripciones->count()); ?></td>
                        <td class="p-4">
                            <div class="flex flex-wrap gap-2">
                                <?php if($canDirectiva): ?>
                                    <a href="/admin/alumnos/inscribir?id_alumno=<?php echo e($alumno->id_alumno); ?>" class="inline-flex items-center gap-1 rounded-lg bg-green-600 px-3 py-1.5 text-xs font-semibold text-white shadow-sm hover:bg-green-700"><i class="fas fa-user-plus"></i> Inscribir a Curso</a>
                                    <a href="/admin/alumnos/<?php echo e($alumno->id_alumno); ?>/editar" class="inline-flex items-center gap-1 rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white shadow-sm transition-colors duration-200 hover:bg-blue-700 dark:hover:bg-blue-500"><i class="fas fa-edit" aria-hidden="true"></i> Editar</a>
                                <?php endif; ?>
                                <a href="/admin/alumnos/<?php echo e($alumno->id_alumno); ?>/historial" class="inline-flex items-center gap-1 rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white shadow-sm transition-colors duration-200 hover:bg-blue-700 dark:hover:bg-blue-500"><i class="fas fa-eye" aria-hidden="true"></i> Historial</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="6" class="p-8 text-center text-gray-500">No se encontraron alumnos.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t">
        <?php echo e($alumnos->links()); ?>

    </div>
</section>

<section class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
    <div class="p-4 border-b">
        <h2 class="text-lg font-bold text-gray-800">Inscripciones Pendientes de Pago</h2>
        <p class="text-sm text-gray-500">Estas inscripciones reservan un cupo hasta verificar el pago.</p>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-gray-600 dark:text-gray-200">
            <thead class="bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-200 uppercase font-semibold">
                <tr>
                    <th class="p-4">Alumno</th>
                    <th class="p-4">Curso</th>
                    <th class="p-4">Método y pago</th>
                    <?php if(Auth::user()->hasRole('Directiva')): ?>
                        <th class="p-4">Acción</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                <?php $__empty_1 = true; $__currentLoopData = $inscripcionesPendientes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inscripcion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="p-4">
                            <span class="font-semibold"><?php echo e($inscripcion->alumno->nombres); ?></span>
                            <span class="block text-xs text-gray-500">CI: <?php echo e($inscripcion->alumno->ci); ?></span>
                        </td>
                        <td class="p-4"><?php echo e($inscripcion->horarioCurso->curso->nombre); ?></td>
                        <td class="p-4">
                            <?php $__empty_2 = true; $__currentLoopData = $inscripcion->pagos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pago): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                <div class="mb-1">
                                    <?php echo e($pago->metodo); ?> — Bs. <?php echo e(number_format($pago->monto, 2)); ?>

                                    <?php if($pago->comprobante_url): ?>
                                        <a href="<?php echo e(asset('storage/' . $pago->comprobante_url)); ?>" target="_blank" rel="noopener noreferrer" class="ml-1 inline-flex items-center gap-1 rounded bg-blue-600 px-2 py-1 text-xs font-semibold text-white hover:bg-blue-700">
                                            <i class="fas fa-image" aria-hidden="true"></i> Ver comprobante
                                        </a>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                <span class="text-gray-400">Sin pago registrado</span>
                            <?php endif; ?>
                        </td>
                        <?php if($canDirectiva): ?>
                            <td class="p-4">
                                <form method="POST" action="/admin/inscripciones/<?php echo e($inscripcion->id_inscripcion); ?>/confirmar">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg font-semibold shadow-sm transition-colors duration-200 hover:bg-green-700 dark:hover:bg-green-500"><i class="fas fa-check mr-2" aria-hidden="true"></i> Confirmar Pago</button>
                                </form>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="<?php echo e((!$esMiEspacio && $canDirectiva) ? 4 : 3); ?>" class="p-8 text-center text-gray-500">No hay inscripciones pendientes.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t">
        <?php echo e($inscripcionesPendientes->links()); ?>

    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\universidad Celenia\ACTUAL\TALLER DE GRADO 1(9 SEMESTRE)\proyecto\cappias-app\resources\views/admin/alumnos/index.blade.php ENDPATH**/ ?>