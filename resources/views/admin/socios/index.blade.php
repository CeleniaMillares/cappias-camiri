@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Gestión de Socios</h1>
        <p class="text-gray-500 text-sm mt-1">Administra las matrículas, mensualidades y el estado de los socios.</p>
    </div>
    <a href="/admin/socios/crear" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg font-semibold text-sm transition-colors bg-green-600 hover:bg-green-700 text-white dark:bg-green-500 dark:hover:bg-green-400 dark:text-gray-900">
        <i class="fas fa-user-plus"></i> Inscribir Nuevo Socio
    </a>
</div>

<!-- Mensajes de éxito o error -->
@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6 shadow-sm">
        <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6 shadow-sm">
        <i class="fas fa-exclamation-circle mr-2"></i> {{ session('error') }}
    </div>
@endif

<!-- Buscador -->
<div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-6">
    <form method="GET" action="/admin/socios" class="flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-[200px]">
            <label class="block text-sm font-semibold text-gray-700 mb-1">Buscar Socio:</label>
            <input type="text" name="buscar" value="{{ $buscar ?? '' }}" placeholder="Nombre o CI del socio..." class="w-full border-gray-300 rounded-lg shadow-sm p-2 border focus:ring-blue-500 focus:border-blue-500">
        </div>
        <div class="min-w-[180px]">
            <label class="block text-sm font-semibold text-gray-700 mb-1">Ordenar por:</label>
            <select name="orden" class="w-full border-gray-300 rounded-lg shadow-sm p-2 border focus:ring-blue-500 focus:border-blue-500">
                <option value="recientes" {{ ($orden ?? request('orden','recientes')) == 'recientes' ? 'selected' : '' }}>Más recientes primero</option>
                <option value="antiguos" {{ ($orden ?? request('orden')) == 'antiguos' ? 'selected' : '' }}>Más antiguos primero</option>
                <option value="nombre_asc" {{ ($orden ?? request('orden')) == 'nombre_asc' ? 'selected' : '' }}>Nombre A-Z</option>
            </select>
        </div>
        <button type="submit" class="bg-cappias-green text-white px-4 py-2 rounded-lg font-semibold shadow-sm transition-colors duration-200 hover:bg-cappias-green-dark h-[42px]">
            <i class="fas fa-search mr-2"></i> Filtrar
        </button>
        <a href="/admin/socios" class="inline-flex items-center justify-center bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 px-4 py-2 rounded-lg font-semibold shadow-sm transition-colors duration-200 hover:bg-gray-300 dark:hover:bg-gray-600 h-[42px]">
            <i class="fas fa-times mr-2" aria-hidden="true"></i> Limpiar
        </a>
    </form>
</div>

<!-- Tabla de Socios -->
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-x-auto">
    <table class="min-w-full w-full text-left text-sm text-gray-600 dark:text-gray-200">
        <thead class="bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-200 uppercase font-semibold">
            <tr>
                <th class="p-4">Socio</th>
                <th class="p-4">CI</th>
                <th class="p-4">Inscripción</th>
                <th class="p-4">Estado Mes</th>
                <th class="p-4">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
            @forelse($socios as $socio)
            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                <!-- Datos del Socio -->
                <td class="p-4">
                    <p class="font-bold text-gray-800">{{ $socio->usuario->nombre ?? 'N/A' }}</p>
                    <p class="text-xs text-gray-500">{{ $socio->usuario->correo ?? '' }}</p>
                </td>
                
                <td class="p-4 font-medium">{{ $socio->ci }}</td>
                
                <td class="p-4 text-xs">
                    <span class="bg-gray-100 text-gray-700 px-2 py-1 rounded">
                        {{ \Carbon\Carbon::parse($socio->fecha_inscripcion)->format('d/m/Y') }}
                    </span>
                </td>
                
                <!-- Estado del Pago Mensual -->
                <td class="p-4">
                    @if($socio->pago_mes_actual)
                        <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-bold border border-green-200">
                            <i class="fas fa-check-circle mr-1"></i> Al día
                        </span>
                    @else
                        <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs font-bold border border-red-200">
                            <i class="fas fa-exclamation-circle mr-1"></i> Pendiente
                        </span>
                    @endif
                </td>
                
                <!-- Acciones -->
                <td class="p-4">
                    <div class="flex flex-wrap gap-2">
                        @if($socio->cuotasPendientes->isNotEmpty())
                            <div class="w-full text-xs bg-yellow-50 border border-yellow-200 rounded p-2 mb-1 dark:bg-yellow-900/20 dark:border-yellow-700 text-left">
                                <p class="font-semibold text-yellow-800 dark:text-yellow-300">Pago pendiente de verificar</p>
                                <p class="text-gray-700 dark:text-gray-300">Bs. {{ number_format($socio->totalPendiente, 2) }} — {{ implode(', ', $socio->conceptosPendientes) }}</p>
                                <p class="text-gray-500 dark:text-gray-400">Método(s): {{ $socio->cuotasPendientes->pluck('metodo')->unique()->implode(', ') ?: 'N/A' }}</p>
                            </div>
                            <form method="POST" action="/admin/socios/{{ $socio->id_socio }}/confirmar-pendientes" class="inline" onsubmit="return confirm('¿Confirmas todos los pagos pendientes por un total de Bs. {{ number_format($socio->totalPendiente, 2) }}?');">
                                @csrf
                                <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg font-semibold text-xs transition-colors bg-green-600 hover:bg-green-700 text-white dark:bg-green-500 dark:hover:bg-green-400 dark:text-gray-900"><i class="fas fa-check-double"></i> Confirmar</button>
                            </form>
                        @endif
                        <a href="/admin/socios/{{ $socio->id_socio }}/pago-mensual" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg font-semibold text-xs transition-colors bg-green-600 hover:bg-green-700 text-white dark:bg-green-500 dark:hover:bg-green-400 dark:text-gray-900"><i class="fas fa-money-bill-wave"></i> Pagar Mes</a>
                        <a href="/admin/socios/{{ $socio->id_socio }}/historial" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg font-semibold text-xs transition-colors bg-slate-700 hover:bg-slate-800 text-white dark:bg-slate-600 dark:hover:bg-slate-500 dark:text-white"><i class="fas fa-history"></i> Historial</a>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="p-8 text-center text-gray-500">
                    <i class="fas fa-users-slash text-4xl text-gray-300 mb-3 block"></i>
                    No se encontraron socios con esos filtros.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">
    {{ $socios->links() }}
</div>
@endsection
