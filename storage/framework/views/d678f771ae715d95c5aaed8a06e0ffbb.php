<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cursos - CAPPIAS Camiri</title>
    <?php echo $__env->make('partials.theme-head', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</head>
<body class="bg-gray-50">
    <nav class="bg-white p-4 shadow-sm">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4">
            <a href="/" class="text-xl font-bold text-slate-800"><img src="<?php echo e(asset('img/logo_cappias.png')); ?>" alt="CAPPIAS" class="h-10 w-auto"></a>
            <div class="flex flex-wrap items-center justify-end gap-3 sm:gap-4">
                <a href="/" class="font-semibold text-gray-600 hover:text-green-600">← Volver al Inicio</a>
                <a href="/vitrina/cursos" class="font-semibold text-green-600">Cursos</a>
                <a href="/vitrina/productos" class="font-semibold text-gray-600 hover:text-green-600">Productos</a>
                <a href="/vitrina/ferias" class="font-semibold text-gray-600 hover:text-green-600">Ferias</a>
                <button type="button" data-theme-toggle class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-gray-200 bg-white p-2 text-gray-700" aria-label="Activar modo oscuro" aria-pressed="false" title="Activar modo oscuro"><i class="fas fa-moon" aria-hidden="true"></i></button>
            </div>
        </div>
    </nav>

    <main class="mx-auto mt-8 max-w-7xl p-4 sm:p-6">
        <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <h1 class="text-3xl font-bold text-gray-800 dark:text-gray-100">Nuestros Cursos</h1>
            <a href="/" class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700"><i class="fas fa-arrow-left" aria-hidden="true"></i> Volver a la Página Principal</a>
        </div>
        <?php if($cursos->isEmpty()): ?>
            <p class="rounded-xl border border-gray-200 bg-white p-6 text-gray-600">No hay cursos disponibles en este momento.</p>
        <?php else: ?>
            <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
                <?php $__currentLoopData = $cursos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $curso): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $gruposDisponibles = $curso->horarios->filter(fn ($horario) =>
                            $horario->fecha_fin >= now()->toDateString()
                            && $horario->inscripciones_count < $horario->cupo_maximo
                        )->values();
                    ?>
                    <article class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">
                        <?php if($curso->imagen_url): ?>
                            <a href="<?php echo e(asset('storage/' . $curso->imagen_url)); ?>" target="_blank" rel="noopener" aria-label="Ver afiche de <?php echo e($curso->nombre); ?>">
                                <img src="<?php echo e(asset('storage/' . $curso->imagen_url)); ?>" alt="Afiche del curso <?php echo e($curso->nombre); ?>" loading="lazy" decoding="async" class="max-h-[36rem] w-full bg-gray-50 object-contain">
                            </a>
                        <?php else: ?>
                            <div class="flex h-64 w-full items-center justify-center bg-gray-100 text-gray-400"><i class="fas fa-book fa-3x" aria-hidden="true"></i></div>
                        <?php endif; ?>
                        <div class="p-5">
                            <h2 class="mb-2 text-2xl font-bold text-gray-800"><?php echo e($curso->nombre); ?></h2>
                            <p class="mb-4 text-sm text-gray-500">Instructor: <?php echo e($curso->instructor->nombre ?? 'N/A'); ?></p>
                            <?php if($curso->descripcion): ?>
                                <p class="mb-5 whitespace-pre-line leading-relaxed text-gray-700"><?php echo e($curso->descripcion); ?></p>
                            <?php else: ?>
                                <p class="mb-5 text-gray-500">No hay una descripción disponible.</p>
                            <?php endif; ?>
                            <p class="mb-5 text-2xl font-bold text-green-600">Bs. <?php echo e(number_format($curso->costo, 2)); ?></p>

                            <section aria-label="Grupos disponibles">
                                <h3 class="mb-3 text-lg font-bold text-gray-800">Grupos disponibles</h3>
                                <?php $__empty_1 = true; $__currentLoopData = $gruposDisponibles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $horario): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <div class="mb-3 rounded-lg border border-gray-200 bg-gray-50 p-3">
                                        <p class="font-semibold text-gray-800">Grupo <?php echo e($index + 1); ?>: <?php echo e($horario->dia_semana); ?></p>
                                        <p class="text-sm text-gray-600">
                                            <?php echo e(\Carbon\Carbon::parse($horario->hora_inicio)->format('H:i')); ?>–<?php echo e(\Carbon\Carbon::parse($horario->hora_fin)->format('H:i')); ?>

                                            · <?php echo e(\Carbon\Carbon::parse($horario->fecha_inicio)->format('d/m/Y')); ?> al <?php echo e(\Carbon\Carbon::parse($horario->fecha_fin)->format('d/m/Y')); ?>

                                        </p>
                                        <p class="text-sm text-gray-600">Cupos disponibles: <?php echo e(max(0, $horario->cupo_maximo - $horario->inscripciones_count)); ?></p>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <p class="rounded-lg bg-gray-50 p-3 text-sm text-gray-600">No hay grupos disponibles para inscripción actualmente.</p>
                                <?php endif; ?>
                            </section>
                        </div>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div class="mt-6">
                <?php echo e($cursos->links()); ?>

            </div>
        <?php endif; ?>
    </main>
</body>
</html>
<?php /**PATH C:\universidad Celenia\ACTUAL\TALLER DE GRADO 1(9 SEMESTRE)\proyecto\cappias-app\resources\views/publico/cursos.blade.php ENDPATH**/ ?>