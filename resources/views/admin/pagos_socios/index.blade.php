@extends('layouts.app')

@section('content')
@php($esMiEspacio = request()->boolean('mis'))
@php($canGestion = !$esMiEspacio && (Auth::user()?->hasRole('Directiva') || Auth::user()?->hasRole('Administrador')))
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">{{ $esMiEspacio ? 'Mis Pagos Recibidos' : 'Pagos a Socios' }}</h1>
    <p class="text-gray-500 text-sm mt-1">{{ $esMiEspacio ? 'Historial de ganancias abonadas por tus ventas y cursos.' : 'Administra los saldos pendientes y revisa el historial de pagos realizados.' }}</p>
</div>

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

@if($canGestion)
<!-- Barra de filtros (socio, fecha de inicio y fecha de fin) -->
<div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-6">
    <form method="GET" action="/admin/pagos-socios" class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
        <div class="md:col-span-2">
            <label class="block text-sm font-semibold text-gray-700 mb-1">Buscar por Socio:</label>
            <input type="text" name="buscar" value="{{ $buscar ?? '' }}" placeholder="Ej: María, Pedro..." class="w-full border-gray-300 rounded-lg shadow-sm p-2 border focus:ring-blue-500 focus:border-blue-500">
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Desde:</label>
            <input type="date" name="fecha_inicio" value="{{ $fechaInicio ?? '' }}" class="w-full border-gray-300 rounded-lg shadow-sm p-2 border focus:ring-blue-500 focus:border-blue-500">
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Hasta:</label>
            <input type="date" name="fecha_fin" value="{{ $fechaFin ?? '' }}" class="w-full border-gray-300 rounded-lg shadow-sm p-2 border focus:ring-blue-500 focus:border-blue-500">
        </div>
        <div class="md:col-span-4 flex gap-2 justify-end mt-2">
            <button type="submit" class="bg-cappias-green text-white px-4 py-2 rounded-lg font-semibold shadow-sm transition-colors duration-200 hover:bg-cappias-green-dark h-[42px]">
                <i class="fas fa-search mr-2"></i> Filtrar
            </button>
            <a href="/admin/pagos-socios" class="inline-flex items-center justify-center bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 px-4 py-2 rounded-lg font-semibold shadow-sm transition-colors duration-200 hover:bg-gray-300 dark:hover:bg-gray-600 h-[42px]">
                <i class="fas fa-times mr-2" aria-hidden="true"></i> Limpiar
            </a>
        </div>
    </form>
</div>
@endif

<div class="grid grid-cols-1 {{ $esMiEspacio ? '' : 'xl:grid-cols-2' }} gap-6">

    <!-- ============================================= -->
    <!-- Sección 1: saldos pendientes -->
    <!-- ============================================= -->
    @if($canGestion)
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
        <div class="p-4 border-b border-gray-100 dark:border-gray-700 bg-red-50 flex justify-between items-center">
            <div>
                <h2 class="font-bold text-gray-800"><i class="fas fa-hourglass-half text-red-500 mr-2"></i> Saldos Pendientes de Pago</h2>
                <p class="text-xs text-gray-500 mt-1">Deuda total acumulada por cada socio.</p>
            </div>
            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold">{{ $saldos->total() }} Socios</span>
        </div>
        <table class="w-full text-left text-sm text-gray-600 dark:text-gray-200">
            <thead class="bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-200 uppercase font-semibold">
                <tr>
                    @if($canGestion)<th class="p-4">Socio</th>@endif
                    <th class="p-4 text-right">Saldo</th>
                    <th class="p-4 text-center">Acción</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                @forelse($saldos as $item)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                    <td class="p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 bg-indigo-100 text-indigo-700 rounded-full flex items-center justify-center font-bold text-sm">
                                {{ substr($item['socio']->nombre, 0, 1) }}
                            </div>
                            <span class="font-bold text-gray-800">{{ $item['socio']->nombre }}</span>
                        </div>
                        <p class="mt-1 pl-12 text-xs text-gray-500">
                            Pendiente: ventas Bs. {{ number_format($item['ventas_saldo'], 2) }}                                        • cursos Bs. {{ number_format($item['cursos_saldo'], 2) }}
                        </p>
                    </td>
                    <td class="p-4 text-right font-bold text-red-600">
                        Bs. {{ number_format($item['saldo'], 2) }}
                    </td>
                    <td class="p-4 text-center">
                        <a href="/admin/pagos-socios/crear/{{ $item['socio']->id_usuario }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg font-semibold text-xs transition-colors bg-green-600 hover:bg-green-700 text-white dark:bg-green-500 dark:hover:bg-green-400 dark:text-gray-900"><i class="fas fa-hand-holding-usd"></i> Pagar</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="p-8 text-center text-gray-500">
                        <i class="fas fa-check-circle text-3xl text-green-300 mb-2 block"></i>
                        No hay socios con saldo pendiente.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        @if($saldos->hasPages())
        <div class="p-4 border-t border-gray-100 dark:border-gray-700">
            {{ $saldos->links() }}
        </div>
        @endif
    </div>

    <!-- ============================================= -->
    <!-- Sección 2: historial de pagos realizados -->
    <!-- ============================================= -->
    @endif

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
        <div class="p-4 border-b border-gray-100 dark:border-gray-700 bg-green-50 flex justify-between items-center">
            <div>
                <h2 class="font-bold text-gray-800"><i class="fas fa-history text-green-600 mr-2"></i> {{ $esMiEspacio ? 'Mis Pagos Recibidos' : 'Historial de Pagos Realizados' }}</h2>
                <p class="text-xs text-gray-500 mt-1">Abonos entregados (filtrados por las fechas seleccionadas).</p>
            </div>
            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">{{ $historial->count() }} Pagos</span>
        </div>
        <div class="max-h-[600px] overflow-y-auto">
            <table class="w-full text-left text-sm text-gray-600 dark:text-gray-200">
                <thead class="bg-gray-50 text-gray-700 uppercase font-semibold sticky top-0">
                    <tr>
                        <th class="p-4">Fecha</th>
                        @if($canGestion)<th class="p-4">Socio</th>@endif
                        <th class="p-4">Monto Pagado</th>
                        <th class="p-4">Método</th>
                        <th class="p-4 text-center">Estado</th>
                        <th class="p-4 text-center">Acción</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($historial as $pago)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                        <td class="p-4 text-xs text-gray-500">{{ $pago->created_at->timezone('America/La_Paz')->format('d/m/Y H:i') }}</td>
                        <td class="p-4">
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 bg-gray-100 text-gray-700 rounded-full flex items-center justify-center font-bold text-xs">
                                    {{ substr($pago->socio->nombre ?? 'N', 0, 1) }}
                                </div>
                                <span class="font-semibold text-gray-800 text-xs">{{ $pago->socio->nombre ?? 'N/A' }}</span>
                            </div>
                        </td>
                        <td class="p-4 font-bold text-green-600">Bs. {{ number_format($pago->monto_neto, 2) }}</td>
                        <td class="p-4 text-xs">{{ $pago->metodo ?? 'No especificado' }}</td>
                        <td class="p-4 text-center">
                            @if($pago->estado === 'ANULADA')
                                <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs font-bold">Anulada</span>
                            @else
                                <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-bold">Pagada</span>
                            @endif
                        </td>
                        <td class="p-4 text-center">
                            <div class="flex flex-wrap gap-2 justify-center">
                                <a href="/admin/pagos-socios/{{ $pago->id_pago_socio }}/recibo" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg font-semibold text-xs transition-colors bg-slate-700 hover:bg-slate-800 text-white dark:bg-slate-600 dark:hover:bg-slate-500 dark:text-white">
                                    <i class="fas fa-file-pdf"></i> Recibo
                                </a>
                                @if($canGestion && $pago->estado === 'PAGADA')
                                    <form method="POST" action="/admin/pagos-socios/{{ $pago->id_pago_socio }}/anular" onsubmit="return confirm('¿Confirmas anular este pago? El saldo volverá a estar pendiente.');" class="inline">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg font-semibold text-xs transition-colors bg-red-600 hover:bg-red-700 text-white dark:bg-red-500 dark:hover:bg-red-400 dark:text-white">
                                            <i class="fas fa-ban"></i> Anular
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ $canGestion ? 6 : 5 }}" class="p-8 text-center text-gray-500">No hay pagos registrados en este periodo.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($historial, 'hasPages') && $historial->hasPages())
            <div class="p-3 border-t border-gray-100 dark:border-gray-700">{{ $historial->links() }}</div>
        @endif
    </div>

</div>
@endsection