@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Gestión de Inscripciones</h1>
        <p class="text-gray-500 text-sm mt-1">Administra los alumnos inscritos en los cursos.</p>
    </div>
</div>

<div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-6">
    <form method="GET" action="/admin/inscripciones" class="flex flex-wrap gap-4 items-end">
        <div class="min-w-[200px]">
            <label class="block text-sm font-semibold text-gray-700 mb-1">Ordenar por:</label>
            <select name="orden" class="w-full border-gray-300 rounded-lg shadow-sm p-2 border">
                <option value="recientes" {{ ($orden ?? request('orden','recientes')) == 'recientes' ? 'selected' : '' }}>Más recientes primero</option>
                <option value="antiguos" {{ ($orden ?? request('orden')) == 'antiguos' ? 'selected' : '' }}>Más antiguos primero</option>
                <option value="nombre_asc" {{ ($orden ?? request('orden')) == 'nombre_asc' ? 'selected' : '' }}>Nombre A-Z</option>
            </select>
        </div>
        <button type="submit" class="bg-cappias-green text-white px-4 py-2 rounded-lg font-semibold shadow-sm h-[42px]"><i class="fas fa-sort mr-2"></i> Ordenar</button>
        @if(($orden ?? 'recientes') !== 'recientes')
        <a href="/admin/inscripciones" class="inline-flex items-center justify-center bg-gray-200 text-gray-700 px-4 py-2 rounded-lg font-semibold h-[42px]"><i class="fas fa-times mr-2"></i> Limpiar</a>
        @endif
    </form>
</div>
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

<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-x-auto">
    <table class="min-w-full w-full text-left text-sm text-gray-600 dark:text-gray-200">
        <thead class="bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-200 uppercase font-semibold">
            <tr>
                <th class="p-4">Alumno</th>
                <th class="p-4">Curso</th>
                <th class="p-4">Estado</th>
                <th class="p-4">Pago</th>
                @php($canDirectiva = $canDirectiva ?? auth()->user()?->hasRole('Directiva'))
@if($canDirectiva)
                <th class="p-4">Acciones</th>
                @endif
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
            @forelse($inscripciones as $ins)
            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                <td class="p-4">
                    <span class="font-bold text-gray-800">{{ $ins->alumno->nombres }}</span> <br>
                    <span class="text-xs text-gray-500">CI: {{ $ins->alumno->ci }}</span>
                </td>
                <td class="p-4">{{ $ins->horarioCurso->curso->nombre }}</td>
                <td class="p-4">
                    @if($ins->estado == 'CONFIRMADA')
                        <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-bold border border-green-200">Confirmada</span>
                    @else
                        <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs font-bold border border-yellow-200">PENDIENTE_PAGO — cupo reservado, pago por verificar</span>
                    @endif
                </td>
                <td class="p-4">
                    @forelse($ins->pagos as $pago)
                        <div class="mb-1">
                            <span class="font-medium">{{ $pago->metodo }}</span>
                            <span>Bs. {{ number_format($pago->monto, 2) }}</span>
                            <span class="text-xs {{ $pago->estado === 'CONFIRMADO' ? 'text-green-700' : 'text-yellow-700' }}">
                                ({{ $pago->estado === 'CONFIRMADO' ? 'Verificado' : 'Pendiente de verificación' }})
                            </span>
                            @if($pago->comprobante_url)
                                <a href="{{ asset('storage/' . $pago->comprobante_url) }}" target="_blank" rel="noopener noreferrer" class="ml-2 inline-flex items-center gap-1 rounded bg-blue-600 px-2 py-1 text-xs font-semibold text-white hover:bg-blue-700">
                                    <i class="fas fa-image" aria-hidden="true"></i> Comprobante
                                </a>
                            @endif
                        </div>
                    @empty
                        <span class="text-xs text-gray-400">Sin pago registrado</span>
                    @endforelse
                </td>
                
                @if($canDirectiva)
                <td class="p-4">
                    <div class="flex flex-wrap gap-2">
                        <a href="/admin/inscripciones/{{ $ins->id_inscripcion }}/recibo" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg font-semibold text-xs transition-colors bg-slate-700 hover:bg-slate-800 text-white dark:bg-slate-600 dark:hover:bg-slate-500 dark:text-white"><i class="fas fa-file-pdf"></i> Recibo</a>
                        @if($ins->estado == 'PENDIENTE_PAGO')
                            <form method="POST" action="/admin/inscripciones/{{ $ins->id_inscripcion }}/confirmar" class="inline" onsubmit="return confirm('¿Confirmas que el pago ya fue recibido? Se calculará la comisión del 20%.');">
                                @csrf
                                <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg font-semibold text-xs transition-colors bg-green-600 hover:bg-green-700 text-white dark:bg-green-500 dark:hover:bg-green-400 dark:text-gray-900"><i class="fas fa-check-circle"></i> Confirmar</button>
                            </form>
                        @endif
                    </div>
                </td>
                @endif
            </tr>
            @empty
            <tr>
                <td colspan="{{ $canDirectiva ? 5 : 4 }}" class="p-8 text-center text-gray-500">
                    <i class="fas fa-user-graduate text-4xl text-gray-300 mb-3 block"></i>
                    No hay inscripciones registradas.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">
    {{ $inscripciones->links() }}
</div>
@endsection