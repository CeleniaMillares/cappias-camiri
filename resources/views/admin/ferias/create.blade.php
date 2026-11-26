@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="/admin/ferias" class="mb-2 inline-flex items-center bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 px-4 py-2 rounded-lg font-semibold shadow-sm transition-colors duration-200 hover:bg-gray-300 dark:hover:bg-gray-600">
            <i class="fas fa-arrow-left mr-1"></i> Volver a la lista
        </a>
        <h1 class="text-2xl font-bold text-gray-800">Registrar Nueva Feria</h1>
    </div>

    <!-- Mostrar errores de validación si los hay -->
    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6 shadow-sm">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100">
        <form method="POST" action="/admin/ferias" enctype="multipart/form-data">
            @csrf
            
            <div class="mb-5">
                <label class="block mb-2 font-semibold text-gray-700">Nombre de la Feria:</label>
                <input type="text" name="nombre" value="{{ old('nombre') }}" class="w-full border-gray-300 rounded-lg shadow-sm p-3 border" required>
            </div>

            <div class="mb-5">
                <label class="block mb-2 font-semibold text-gray-700">Descripción:</label>
                <textarea name="descripcion" rows="3" class="w-full border-gray-300 rounded-lg shadow-sm p-3 border">{{ old('descripcion') }}</textarea>
            </div>

            <div class="mb-5 grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="block mb-2 font-semibold text-gray-700">Fecha Inicio:</label>
                    <input type="date" name="fecha" value="{{ old('fecha') }}" class="w-full border-gray-300 rounded-lg shadow-sm p-3 border" required>
                </div>
                <div>
                    <label class="block mb-2 font-semibold text-gray-700">Fecha Fin (opcional):</label>
                    <input type="date" name="fecha_fin" value="{{ old('fecha_fin') }}" class="w-full border-gray-300 rounded-lg shadow-sm p-3 border">
                </div>
            </div>

            <div class="mb-5">
                <label class="block mb-2 font-semibold text-gray-700">Fecha Límite de Confirmación (opcional):</label>
                <input type="date" name="fecha_limite_confirmacion" value="{{ old('fecha_limite_confirmacion') }}" class="w-full border-gray-300 rounded-lg shadow-sm p-3 border">
            </div>

            <div class="mb-5">
                <label class="block mb-2 font-semibold text-gray-700">Lugar:</label>
                <input type="text" name="lugar" value="{{ old('lugar') }}" class="w-full border-gray-300 rounded-lg shadow-sm p-3 border" required>
            </div>

            <div class="mb-6">
                <label class="block mb-2 font-semibold text-gray-700">Imagen de Publicidad (Opcional):</label>
                <input type="file" name="imagen_url" accept="image/*" class="w-full border p-2 rounded bg-gray-50">
            </div>

            <button type="submit" class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition w-full font-bold shadow-sm flex justify-center items-center gap-2">
                <i class="fas fa-save text-lg"></i> Guardar Feria
            </button>
        </form>
    </div>
</div>
@endsection