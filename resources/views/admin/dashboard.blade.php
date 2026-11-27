@extends('layouts.app')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-extrabold text-gray-800">Panel de Control</h1>
    <p class="text-gray-500 mt-1">Resumen según tus roles en CAPPIAS Camiri.</p>
</div>

@if($canAdmin)
<div class="mb-10">
    <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2"><i class="fas fa-shield-alt text-slate-600"></i> Resumen de Sistema</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 border-l-4 border-l-slate-600">
            <h3 class="text-gray-500 text-sm font-bold uppercase tracking-wide">Usuarios</h3>
            <p class="text-3xl font-extrabold text-gray-800 mt-1">{{ $totalUsuarios ?? 0 }}</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 border-l-4 border-l-slate-600">
            <h3 class="text-gray-500 text-sm font-bold uppercase tracking-wide">Auditorías</h3>
            <p class="text-3xl font-extrabold text-gray-800 mt-1">{{ $totalAuditorias ?? 0 }}</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <h3 class="text-gray-500 text-sm font-bold uppercase tracking-wide mb-2">Últimas acciones</h3>
            <ul class="text-sm text-gray-600 space-y-1">
                @forelse(($ultimasAcciones ?? collect()) as $a)
                    <li class="truncate">{{ $a->accion }} - {{ $a->entidad }}</li>
                @empty
                    <li class="text-gray-400">Sin registros.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endif

@if($canDirectiva)
<div class="mb-10">
    <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2"><i class="fas fa-chart-line text-blue-600"></i> Resumen de Gestión</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 border-l-4 border-l-cappias-green">
            <h3 class="text-gray-500 text-sm font-bold uppercase tracking-wide">Ventas del Mes</h3>
            <p class="text-3xl font-extrabold text-gray-800 mt-1">Bs. {{ number_format($ventasMes ?? 0, 2) }}</p>
            <p class="text-xs text-gray-500 mt-1">Global: Bs. {{ number_format($totalVentasGlobales ?? 0, 2) }}</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 border-l-4 border-l-green-500">
            <h3 class="text-gray-500 text-sm font-bold uppercase tracking-wide">Ingresos CAPPIAS</h3>
            <p class="text-3xl font-extrabold text-gray-800 mt-1">Bs. {{ number_format($ingresosCappias ?? 0, 2) }}</p>
            <p class="text-xs text-gray-500 mt-1">Inscripciones Activas: {{ $inscripcionesActivas ?? 0 }}</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 border-l-4 border-l-cappias-blue">
            <h3 class="text-gray-500 text-sm font-bold uppercase tracking-wide">Cursos Activos</h3>
            <p class="text-3xl font-extrabold text-gray-800 mt-1">{{ $totalCursosActivos ?? 0 }}</p>
            <p class="text-xs text-gray-500 mt-1">Socios: {{ $totalSocios ?? 0 }} | Alumnos: {{ $totalAlumnos ?? 0 }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2"><i class="fas fa-boxes text-red-500"></i> Productos por Agotarse</h3>
            @if(($productosBajoStock ?? collect())->isEmpty())
                <div class="bg-green-50 text-green-700 p-4 rounded-lg flex items-center gap-3"><i class="fas fa-check-circle text-xl"></i><p>Todo el inventario está en niveles óptimos.</p></div>
            @else
                <ul class="space-y-3">
                    @foreach($productosBajoStock as $prod)
                    <li class="flex justify-between items-center bg-red-50 border border-red-100 p-3 rounded-lg">
                        <div>
                            <p class="font-bold text-gray-800">{{ $prod->nombre }}</p>
                            <p class="text-xs text-gray-500">Categoría: {{ $prod->categoria->nombre ?? 'N/A' }}</p>
                        </div>
                        <span class="bg-white text-red-600 px-3 py-1 rounded-full text-sm font-bold shadow-sm border border-red-200">Quedan: {{ $prod->stock_actual }} / Mín: {{ $prod->stock_minimo }}</span>
                    </li>
                    @endforeach
                </ul>
            @endif
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2"><i class="fas fa-history text-cappias-green"></i> Últimas Ventas</h3>
            @if(($ultimasVentas ?? collect())->isEmpty())
                <p class="text-gray-500 text-center py-4">Aún no hay ventas registradas.</p>
            @else
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 text-gray-600"><tr><th class="py-2 px-3 rounded-l-lg">Hora</th><th class="py-2 px-3">Registrado por</th><th class="py-2 px-3 rounded-r-lg text-right">Total</th></tr></thead>
                    <tbody>
                        @foreach($ultimasVentas as $venta)
                        <tr class="border-b border-gray-50 last:border-0">
                            <td class="py-3 px-3 text-gray-600">{{ $venta->created_at->timezone('America/La_Paz')->format('H:i') }}</td>
                            <td class="py-3 px-3 font-medium">{{ $venta->directiva->nombre ?? 'Usuario' }}</td>
                            <td class="py-3 px-3 text-right font-bold text-green-600">Bs. {{ number_format($venta->total, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</div>
@endif

@if($canSocioInstructor)
<div class="mb-10">
    <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2"><i class="fas fa-user text-green-600"></i> Mi Resumen Personal</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 border-l-4 border-l-green-600">
            <h3 class="text-gray-500 text-sm font-bold uppercase tracking-wide">Mis Ventas</h3>
            <p class="text-3xl font-extrabold text-gray-800 mt-1">Bs. {{ number_format($misVentas ?? 0, 2) }}</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 border-l-4 border-l-blue-500">
            <h3 class="text-gray-500 text-sm font-bold uppercase tracking-wide">Mis Cursos</h3>
            <p class="text-3xl font-extrabold text-gray-800 mt-1">{{ $misCursos ?? 0 }}</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 border-l-4 border-l-amber-500">
            <h3 class="text-gray-500 text-sm font-bold uppercase tracking-wide">Mis Pagos</h3>
            <p class="text-3xl font-extrabold text-gray-800 mt-1">Bs. {{ number_format($misPagos ?? 0, 2) }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Mis Productos</h3>
            <ul class="space-y-2">
                @forelse(($misProductos ?? collect()) as $prod)
                <li class="flex justify-between items-center bg-gray-50 p-2 rounded">
                    <span>{{ $prod->nombre }}</span>
                    <span class="text-sm font-bold bg-blue-100 text-blue-700 px-2 py-1 rounded">Stock: {{ $prod->stock_actual }}</span>
                </li>
                @empty
                <li class="text-gray-500 text-sm">No tienes productos registrados.</li>
                @endforelse
            </ul>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Mis Ventas Recientes</h3>
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50"><tr><th class="p-2">Producto</th><th class="p-2">Cant.</th><th class="p-2">Total</th></tr></thead>
                <tbody>
                    @forelse(($misVentasRecientes ?? collect()) as $v)
                    <tr class="border-b">
                        <td class="p-2">{{ $v->producto->nombre ?? 'N/A' }}</td>
                        <td class="p-2">{{ $v->cantidad }}</td>
                        <td class="p-2 font-bold text-green-600">Bs. {{ number_format($v->subtotal, 2) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="p-2 text-gray-500 text-center">No hay ventas registradas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif
@endsection