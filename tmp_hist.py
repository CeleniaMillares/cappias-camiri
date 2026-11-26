from pathlib import Path
p=Path(r"resources\views\admin\socios\historial.blade.php")
p.write_text(r"""@extends('layouts.app')

@section('content')
<div class="mb-6">
    <a href="/admin/socios" class="mb-2 inline-flex items-center bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 px-4 py-2 rounded-lg font-semibold shadow-sm transition-colors duration-200 hover:bg-gray-300 dark:hover:bg-gray-600"><i class="fas fa-arrow-left mr-2" aria-hidden="true"></i> Volver a la lista</a>
    <h1 class="text-2xl font-bold text-gray-800">Historial de Pagos: {{ $socio->usuario->nombre }}</h1>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-left text-sm text-gray-600">
        <thead class="bg-gray-50 text-gray-700 uppercase font-semibold">
            <tr>
                <th class="p-4">Fecha</th>
                <th class="p-4">Tipo</th>
                <th class="p-4">Periodo</th>
                <th class="p-4">Método</th>
                <th class="p-4">Estado</th>
                <th class="p-4 text-right">Monto</th>
                <th class="p-4">Recibo</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($lotes as $lote)
            <tr>
                <td class="p-4">{{ \Carbon\Carbon::parse($lote->fecha_pago)->format('d/m/Y') }}</td>
                <td class="p-4 font-bold">{{ $lote->tipo }}@if($lote->cantidad > 1) <span class="text-xs font-normal text-gray-500">({{ $lote->cantidad }})</span>@endif</td>
                <td class="p-4">{{ $lote->periodo_resumen }}</td>
                <td class="p-4">{{ $lote->metodo }}</td>
                <td class="p-4">
                    @if($lote->estado == 'CONFIRMADO')
                        <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-bold">Pagado</span>
                    @elseif($lote->estado == 'PENDIENTE')
                        <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs font-bold">Pendiente</span>
                    @else
                        <span class="bg-orange-100 text-orange-700 px-2 py-1 rounded text-xs font-bold">{{ $lote->estado }}</span>
                    @endif
                </td>
                <td class="p-4 text-right font-bold text-green-600">Bs. {{ number_format($lote->monto_total, 2) }}</td>
                <td class="p-4">
                    <a href="/admin/socios/lotes/{{ $lote->id_lote_pago }}/recibo" class="inline-flex items-center gap-1 rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-indigo-700">
                        <i class="fas fa-file-pdf"></i> {{ $lote->cantidad > 1 ? 'Recibo Consolidado' : 'Recibo PDF' }}
                    </a>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="p-8 text-center text-gray-500">No hay pagos registrados.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
""", encoding='utf-8', newline='\n')
print('ok')
