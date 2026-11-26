from pathlib import Path
p=Path(r"resources\views\admin\mi_perfil.blade.php")
p.write_text(r"""@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Mi Perfil</h1>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6 shadow-sm">
            {{ session('success') }}
        </div>
    @endif
    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6 shadow-sm">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <form method="POST" action="/admin/mi-perfil">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nombre</label>
                <input type="text" name="nombre" value="{{ old('nombre', $user->nombre) }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 p-3 border" required>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Correo</label>
                <input type="email" name="correo" value="{{ old('correo', $user->correo) }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 p-3 border" required>
            </div>

            <div class="border-t border-gray-200 pt-5">
                <h2 class="text-lg font-bold text-gray-800 mb-1"><i class="fas fa-lock text-yellow-500 mr-2"></i>Cambiar contraseña</h2>
                <p class="text-sm text-gray-500 mb-4">Deja estos campos vacíos si no deseas cambiar tu contraseña.</p>

                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Contraseña actual</label>
                    <input type="password" name="contrasena_actual" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 p-3 border" autocomplete="current-password">
                    <p class="text-xs text-gray-500 mt-1">Obligatoria solo si vas a cambiar la contraseña.</p>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nueva contraseña</label>
                    <input type="password" name="contrasena_nueva" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 p-3 border" autocomplete="new-password">
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Confirmar nueva contraseña</label>
                    <input type="password" name="contrasena_nueva_confirmation" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 p-3 border" autocomplete="new-password">
                </div>
            </div>

            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg font-semibold shadow-sm transition-colors duration-200 hover:bg-green-700 dark:hover:bg-green-500 w-full flex justify-center items-center gap-2">
                <i class="fas fa-save"></i> Guardar cambios
            </button>
        </form>
    </div>
</div>
@endsection
""", encoding='utf-8', newline='\n')
print('ok')
