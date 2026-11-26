@extends('layouts.app')

@section('content')
<div class="mb-6 flex justify-between items-start gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Resumen de Feria</h1>
        <p class="text-gray-500 text-sm mt-1">{{ $feria->nombre }} · {{ \Carbon\Carbon::parse($feria->fecha)->format('d/m/Y') }}</p>
    </div>
    <a href="/admin/ferias/{{ $feria->id_feria }}/resumen-pdf" class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700"><i class="fas fa-file-pdf"></i> Descargar Reporte PDF</a>
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white p-5 rounded-xl shadow-sm border border-l-4 border-l-blue-500"><p class="text-xs font-bold uppercase text-gray-500">Total socios</p><p class="text-2xl font-extrabold text-gray-800 mt-1">{{ $total }}</p></div>
    <div class="bg-white p-5 rounded-xl shadow-sm border border-l-4 border-l-green-500"><p class="text-xs font-bold uppercase text-gray-500">Confirmados</p><p class="text-2xl font-extrabold text-gray-800 mt-1">{{ $confirmados }}</p></div>
    <div class="bg-white p-5 rounded-xl shadow-sm border border-l-4 border-l-yellow-500"><p class="text-xs font-bold uppercase text-gray-500">Pendientes</p><p class="text-2xl font-extrabold text-gray-800 mt-1">{{ $pendientes }}</p></div>
    <div class="bg-white p-5 rounded-xl shadow-sm border border-l-4 border-l-red-500"><p class="text-xs font-bold uppercase text-gray-500">Rechazados</p><p class="text-2xl font-extrabold text-gray-800 mt-1">{{ $rechazados }}</p></div>
</div>

<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden mb-6">
    <div class="px-5 py-4 border-b"><h2 class="text-lg font-bold text-gray-800">Listado de socios</h2></div>
    <table class="w-full text-left text-sm text-gray-600 dark:text-gray-200">
        <thead class="bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-200 uppercase font-semibold"><tr><th class="p-4">Socio</th><th class="p-4">CI</th><th class="p-4">Estado</th></tr></thead>
        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
            @forelse($participantes as $socio)
            <tr>
                <td class="p-4">{{ $socio->usuario->nombre ?? 'N/A' }}</td>
                <td class="p-4">{{ $socio->ci ?? 'N/A' }}</td>
                <td class="p-4"><span class="px-2 py-1 rounded text-xs font-bold {{ $socio->pivot->estado === 'CONFIRMADO' ? 'bg-green-100 text-green-700' : ($socio->pivot->estado === 'PENDIENTE' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">{{ $socio->pivot->estado }}</span></td>
            </tr>
            @empty
            <tr><td colspan="3" class="p-6 text-center text-gray-500">No hay socios registrados en esta feria.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<a href="/admin/ferias" class="inline-flex items-center rounded-lg bg-gray-200 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-300"><i class="fas fa-arrow-left mr-2"></i> Volver a ferias</a>
@endsection
