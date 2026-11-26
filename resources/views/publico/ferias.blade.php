<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ferias - CAPPIAS Camiri</title>
    @include('partials.theme-head')
</head>
<body class="bg-gray-50 text-slate-800">
    <nav class="bg-white p-4 shadow-sm">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4">
            <a href="/" class="text-xl font-bold text-slate-800"><img src="{{ asset('img/logo_cappias.png') }}" alt="CAPPIAS" class="h-10 w-auto"></a>
            <div class="flex flex-wrap items-center justify-end gap-3 sm:gap-4">
                <a href="/" class="font-semibold text-gray-600 hover:text-green-600">← Volver al Inicio</a>
                <a href="/vitrina/cursos" class="font-semibold text-gray-600 hover:text-green-600">Cursos</a>
                <a href="/vitrina/productos" class="font-semibold text-gray-600 hover:text-green-600">Productos</a>
                <a href="/vitrina/ferias" class="font-semibold text-green-600">Ferias</a>
                <button type="button" data-theme-toggle class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-gray-200 bg-white p-2 text-gray-700" aria-label="Activar modo oscuro" aria-pressed="false" title="Activar modo oscuro"><i class="fas fa-moon" aria-hidden="true"></i></button>
            </div>
        </div>
    </nav>

    <main class="mx-auto mt-8 max-w-7xl p-4 sm:p-6">
        <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-green-700">Vitrina CAPPIAS</p>
                <h1 class="text-3xl font-bold text-gray-800 dark:text-gray-100">Ferias Activas</h1>
                <p class="mt-1 text-gray-600 dark:text-gray-300">Conoce las ferias donde participan nuestros socios y sus productos.</p>
            </div>
            <a href="/" class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700"><i class="fas fa-arrow-left" aria-hidden="true"></i> Volver a la Página Principal</a>
        </div>

        @if($ferias->isEmpty())
            <div class="rounded-xl border border-gray-200 bg-white p-8 text-center text-gray-600 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                <i class="fas fa-store text-4xl text-gray-300 dark:text-gray-600 mb-3 block"></i>
                No hay ferias activas en este momento.
            </div>
        @else
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                @foreach($ferias as $feria)
                    <article class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                        @if($feria->imagen_url)
                            <a href="{{ asset('storage/' . $feria->imagen_url) }}" target="_blank" class="block cursor-zoom-in" title="Ver afiche completo">
                                <img src="{{ asset('storage/' . $feria->imagen_url) }}" alt="Afiche de {{ $feria->nombre }}" loading="lazy" decoding="async" class="h-56 w-full object-cover cursor-zoom-in hover:opacity-80 transition">
                            </a>
                        @else
                            <div class="flex h-56 w-full items-center justify-center bg-gray-100 text-gray-400 dark:bg-gray-700 dark:text-gray-500"><i class="fas fa-image fa-3x" aria-hidden="true"></i></div>
                        @endif
                        <div class="p-5">
                            <div class="mb-3 flex items-start justify-between gap-3">
                                <h2 class="text-xl font-bold text-gray-800 dark:text-gray-100">{{ $feria->nombre }}</h2>
                                <span class="shrink-0 rounded-full bg-green-100 px-2.5 py-1 text-xs font-bold text-green-700 dark:bg-green-900/40 dark:text-green-300">ACTIVA</span>
                            </div>
                            <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-300">
                                <i class="far fa-calendar-alt mr-1 text-green-700"></i>
                                {{ \Carbon\Carbon::parse($feria->fecha)->format('d/m/Y') }}@if($feria->fecha_fin) - {{ \Carbon\Carbon::parse($feria->fecha_fin)->format('d/m/Y') }}@endif
                            </p>
                            @if($feria->lugar)
                                <p class="mb-3 text-sm text-gray-600 dark:text-gray-300"><i class="fas fa-map-marker-alt mr-1 text-gray-400"></i>{{ $feria->lugar }}</p>
                            @endif
                            @if($feria->descripcion)
                                <p class="mb-4 text-sm leading-relaxed text-gray-600 dark:text-gray-300 whitespace-pre-line">{{ $feria->descripcion }}</p>
                            @else
                                <p class="mb-4 text-sm text-gray-500 dark:text-gray-400">Pronto más información sobre esta feria.</p>
                            @endif
                            @if($feria->imagen_url)
                                <a href="{{ asset('storage/' . $feria->imagen_url) }}" target="_blank" class="inline-flex items-center gap-2 rounded-lg bg-green-700 px-4 py-2 text-sm font-semibold text-white hover:bg-green-800 transition">
                                    <i class="fas fa-info-circle" aria-hidden="true"></i> Más información
                                </a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
            <div class="mt-6">{{ $ferias->links() }}</div>
        @endif
    </main>
</body>
</html>
