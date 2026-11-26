@extends('layouts.app')

@php($canDirectiva = $canDirectiva ?? auth()->user()?->hasRole('Directiva'))
@php($esMiEspacio = request('mis') == 1)
@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Gestión de Cursos</h1>
        <p class="text-gray-500 text-sm mt-1">{{ $esMiEspacio ? 'Consulta tus cursos y revisa tus alumnos inscritos.' : 'Administra los cursos, horarios e instructores.' }}</p>
    </div>
    
    @if(!$esMiEspacio && $canDirectiva)
    <a href="/admin/cursos/crear" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg font-semibold text-sm transition-colors bg-green-600 hover:bg-green-700 text-white dark:bg-green-500 dark:hover:bg-green-400 dark:text-gray-900">
        <i class="fas fa-plus"></i> Nuevo Curso
    </a>
    @endif
</div>

<form method="GET" action="/admin/cursos" class="mb-4 flex flex-wrap items-end gap-2">
    <div>
        <label for="buscar" class="block text-sm font-semibold text-gray-700 mb-1">Buscar</label>
        <input type="text" name="buscar" id="buscar" value="{{ $buscar ?? '' }}" placeholder="Nombre del curso..." class="border-gray-300 border p-2 rounded-lg text-sm w-56">
    </div>
    <div>
        <label for="estado" class="block text-sm font-semibold text-gray-700 mb-1">Estado</label>
        <select name="estado" id="estado" class="border-gray-300 border p-2 rounded-lg text-sm">
            <option value="ACTIVO" {{ ($estado ?? 'ACTIVO') === 'ACTIVO' ? 'selected' : '' }}>Activos</option>
            <option value="CERRADO" {{ ($estado ?? '') === 'CERRADO' ? 'selected' : '' }}>Terminados/Cerrados</option>
            <option value="TODOS" {{ ($estado ?? '') === 'TODOS' ? 'selected' : '' }}>Todos</option>
        </select>
    </div>
    <div>
        <label for="orden" class="block text-sm font-semibold text-gray-700 mb-1">Ordenar por</label>
        <select name="orden" id="orden" class="border-gray-300 border p-2 rounded-lg text-sm">
            <option value="recientes" {{ ($orden ?? request('orden','recientes')) == 'recientes' ? 'selected' : '' }}>Más recientes primero</option>
            <option value="antiguos" {{ ($orden ?? request('orden')) == 'antiguos' ? 'selected' : '' }}>Más antiguos primero</option>
            <option value="nombre_asc" {{ ($orden ?? request('orden')) == 'nombre_asc' ? 'selected' : '' }}>Nombre A-Z</option>
        </select>
    </div>
    <button type="submit" class="inline-flex items-center gap-1 px-3 py-2 rounded-lg font-semibold text-xs transition-colors bg-slate-700 hover:bg-slate-800 text-white dark:bg-slate-600 dark:hover:bg-slate-500"><i class="fas fa-search"></i> Filtrar</button>
    @if(($buscar ?? '') !== '' || ($estado ?? 'ACTIVO') !== 'ACTIVO' || ($orden ?? 'recientes') !== 'recientes')
        <a href="/admin/cursos" class="inline-flex items-center gap-1 px-3 py-2 rounded-lg font-semibold text-xs transition-colors bg-gray-200 hover:bg-gray-300 text-gray-700 dark:bg-gray-700 dark:hover:bg-gray-600 dark:text-gray-200">Limpiar</a>
    @endif
</form>

@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6 shadow-sm">
        <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
    </div>
@endif

<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-x-auto">
    <table class="min-w-full w-full text-left text-sm text-gray-600 dark:text-gray-200">
        <thead class="bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-200 uppercase font-semibold">
            <tr>
                <th class="p-4">Curso</th>
                <th class="p-4">Instructor</th>
                <th class="p-4">Costo</th>
                <th class="p-4">Estado</th>
                <th class="p-4">Horarios</th>
                <th class="p-4">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
            @forelse($cursos as $curso)
            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                <!-- Datos del Curso -->
                <td class="p-4">
                    <p class="font-bold text-gray-800">{{ $curso->nombre }}</p>
                    @if($curso->imagen_url)
                        <span class="text-xs text-green-600"><i class="fas fa-image"></i> Con publicidad</span>
                    @endif
                </td>
                
                <td class="p-4">{{ $curso->instructor->nombre ?? 'N/A' }}</td>
                
                <td class="p-4 font-semibold">Bs. {{ number_format($curso->costo, 2) }}</td>

                <td class="p-4">
                    @if($curso->estado === 'CERRADO')
                        <span class="text-xs font-semibold px-2 py-1 rounded-full bg-red-100 text-red-800">Terminado</span>
                    @else
                        <span class="text-xs font-semibold px-2 py-1 rounded-full bg-green-100 text-green-800">Activo</span>
                    @endif
                </td>
                
                <!-- Horarios -->
                <td class="p-4">
                    @forelse($curso->horarios as $horario)
                        <span class="bg-gray-100 px-2 py-1 text-xs rounded inline-block mb-1 border border-gray-200">
                            {{ $horario->dia_semana }} ({{ \Carbon\Carbon::parse($horario->hora_inicio)->format('H:i') }})
                        </span>
                    @empty
                        <span class="text-red-500 text-xs">Sin horarios</span>
                    @endforelse
                </td>

                <!-- Acciones -->
                <td class="p-4">
                    <div class="flex flex-wrap gap-2">
                        <a href="/admin/cursos/{{ $curso->id_curso }}/alumnos" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg font-semibold text-xs transition-colors bg-slate-700 hover:bg-slate-800 text-white dark:bg-slate-600 dark:hover:bg-slate-500 dark:text-white"><i class="fas fa-users"></i> Ver Alumnos</a>
                        @if(!$esMiEspacio && $canDirectiva)
                        @if($curso->estado !== 'CERRADO' && $curso->horarios->isNotEmpty())
                        <a href="/admin/alumnos/inscribir?id_curso={{ urlencode($curso->id_curso) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg font-semibold text-xs transition-colors bg-green-600 hover:bg-green-700 text-white dark:bg-green-500 dark:hover:bg-green-400 dark:text-gray-900"><i class="fas fa-user-plus"></i> Inscribir</a>
                        @endif
                        <a href="/admin/cursos/{{ $curso->id_curso }}/resumen" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg font-semibold text-xs transition-colors bg-slate-700 hover:bg-slate-800 text-white dark:bg-slate-600 dark:hover:bg-slate-500 dark:text-white"><i class="fas fa-chart-bar"></i> Resumen</a>
                        @if($curso->estado !== 'CERRADO')
                        <a href="/admin/cursos/{{ $curso->id_curso }}/editar" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg font-semibold text-xs transition-colors bg-blue-600 hover:bg-blue-700 text-white dark:bg-blue-500 dark:hover:bg-blue-400 dark:text-white"><i class="fas fa-edit"></i> Editar</a>
                        <form method="POST" action="/admin/cursos/{{ $curso->id_curso }}/cerrar" class="inline" onsubmit="return confirm('¿Cerrar este curso? Ya no aparecerá para nuevas inscripciones.');">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg font-semibold text-xs transition-colors bg-red-600 hover:bg-red-700 text-white dark:bg-red-500 dark:hover:bg-red-400 dark:text-white"><i class="fas fa-ban"></i> Cerrar</button>
                        </form>
                        @else
                            @php($fechaFinCurso = $curso->horarios->max('fecha_fin'))
                            @if($fechaFinCurso && $fechaFinCurso >= now()->toDateString())
                            <form method="POST" action="/admin/cursos/{{ $curso->id_curso }}/reabrir" class="inline" onsubmit="return confirm('¿Reabrir este curso? Volverá a estar disponible según las reglas normales.');">
                                @csrf
                                <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg font-semibold text-xs transition-colors bg-green-600 hover:bg-green-700 text-white dark:bg-green-500 dark:hover:bg-green-400 dark:text-gray-900"><i class="fas fa-lock-open"></i> Reabrir</button>
                            </form>
                            @endif
                        @endif
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="p-8 text-center text-gray-500">
                    <i class="fas fa-chalkboard-teacher text-4xl text-gray-300 mb-3 block"></i>
                    No hay cursos registrados en el sistema.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">
    {{ $cursos->links() }}
</div>
@endsection
