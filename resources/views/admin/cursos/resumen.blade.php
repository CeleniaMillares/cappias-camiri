@extends('layouts.app')

@section('content')
<div class="mb-6 flex justify-between items-start gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Resumen del Curso</h1>
        <p class="text-gray-500 text-sm mt-1">{{ $curso->nombre }} · Instructor: {{ $curso->instructor->nombre ?? 'N/A' }}</p>
    </div>
    <a href="/admin/cursos/{{ $curso->id_curso }}/resumen-pdf" class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700"><i class="fas fa-file-pdf"></i> Descargar Reporte PDF</a>
</div>

<div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 border-l-4 border-l-blue-500"><p class="text-xs font-bold uppercase text-gray-500">Estado</p><p class="text-xl font-extrabold text-gray-800 mt-1">{{ $curso->estado }}</p></div>
    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 border-l-4 border-l-green-500"><p class="text-xs font-bold uppercase text-gray-500">Alumnos inscritos</p><p class="text-xl font-extrabold text-gray-800 mt-1">{{ $totalInscritos }}</p></div>
    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 border-l-4 border-l-indigo-500"><p class="text-xs font-bold uppercase text-gray-500">Total recaudado</p><p class="text-xl font-extrabold text-gray-800 mt-1">Bs. {{ number_format($totalRecaudado, 2) }}</p></div>
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 border-l-4 border-l-yellow-500"><p class="text-xs font-bold uppercase text-gray-500">Comisión CAPPIAS ({{ number_format($comisionCursoPorc ?? 20, 0) }}%)</p><p class="text-xl font-extrabold text-gray-800 mt-1">Bs. {{ number_format($comisionCappias ?? 0, 2) }}</p></div>
    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 border-l-4 border-l-teal-500"><p class="text-xs font-bold uppercase text-gray-500">Neto instructor ({{ number_format($netoInstructorPorc ?? 80, 0) }}%)</p><p class="text-xl font-extrabold text-gray-800 mt-1">Bs. {{ number_format($netoInstructor ?? 0, 2) }}</p></div>
</div>

@foreach($curso->horarios as $horario)
    @php
        $grupoIns = ($inscripcionesPorHorario[$horario->id_horario_curso] ?? collect());
        $grupoNombre = $horario->dia_semana.' '.\Carbon\Carbon::parse($horario->hora_inicio)->format('H:i').'-'.\Carbon\Carbon::parse($horario->hora_fin)->format('H:i');
    @endphp
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden mb-6">
        <div class="px-5 py-4 border-b border-gray-100 dark:border-gray-700 bg-blue-50/40">
            <h2 class="text-lg font-bold text-gray-800">Grupo: {{ $grupoNombre }}</h2>
            <p class="text-sm text-gray-500">Cupo: {{ $horario->cupo_maximo }} | Inscritos: {{ $grupoIns->count() }}</p>
        </div>
        <table class="w-full text-left text-sm text-gray-600 dark:text-gray-200">
            <thead class="bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-200 uppercase font-semibold"><tr><th class="p-4">Alumno</th><th class="p-4">CI</th><th class="p-4">Teléfono</th><th class="p-4">Estado</th><th class="p-4">Método / Detalle de pago</th><th class="p-4">Pagado confirmado</th><th class="p-4">Saldo</th></tr></thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                @forelse($grupoIns as $ins)
                @php
                    $pagado = (float) $ins->pagos->where('estado','CONFIRMADO')->sum('monto');
                    $costoCurso = (float) ($curso->costo ?? 0);
                    $saldo = max(0, round($costoCurso - $pagado, 2));
                @endphp
                <tr>
                    <td class="p-4">{{ $ins->alumno->nombres ?? 'N/A' }}</td>
                    <td class="p-4">{{ $ins->alumno->ci ?? 'N/A' }}</td>
                    <td class="p-4">{{ $ins->alumno->telefono ?? 'N/A' }}</td>
                    <td class="p-4">{{ $ins->estado }}</td>
                    <td class="p-4">
                        @forelse($ins->pagos as $pago)
                            <div class="mb-1">
                                <span class="font-medium">{{ $pago->metodo }}</span>
                                <span>Bs. {{ number_format($pago->monto, 2) }}</span>
                                <span class="text-xs {{ $pago->estado === 'CONFIRMADO' ? 'text-green-700' : 'text-yellow-700' }}">({{ $pago->estado === 'CONFIRMADO' ? 'Verificado' : 'Pendiente' }})</span>
                            </div>
                        @empty
                            <span class="text-xs text-gray-400">Sin pago registrado</span>
                        @endforelse
                    </td>
                    <td class="p-4">Bs. {{ number_format($pagado, 2) }}</td>
                    <td class="p-4">Bs. {{ number_format($saldo, 2) }}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="p-6 text-center text-gray-500">Sin alumnos inscritos</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endforeach

<div class="flex gap-3">
    <a href="/admin/cursos" class="inline-flex items-center rounded-lg bg-gray-200 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-300"><i class="fas fa-arrow-left mr-2"></i> Volver a cursos</a>
    @if(($curso->estado ?? '') !== 'CERRADO')
    <form method="POST" action="/admin/cursos/{{ $curso->id_curso }}/cerrar" onsubmit="return confirm('¿Cerrar curso definitivamente? No se podrán realizar nuevas inscripciones.');">
        @csrf
        <button type="submit" class="inline-flex items-center rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700"><i class="fas fa-lock mr-2"></i> Cerrar Curso Definitivamente</button>
    </form>
    @else
        @php($fechaFinCurso = $curso->horarios->max('fecha_fin'))
        @if($fechaFinCurso && $fechaFinCurso >= now()->toDateString())
        <form method="POST" action="/admin/cursos/{{ $curso->id_curso }}/reabrir" onsubmit="return confirm('¿Reabrir este curso? Volverá a estar disponible según las reglas normales.');">
            @csrf
            <button type="submit" class="inline-flex items-center rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700"><i class="fas fa-lock-open mr-2"></i> Reabrir Curso</button>
        </form>
        @endif
    @endif
</div>
@endsection
