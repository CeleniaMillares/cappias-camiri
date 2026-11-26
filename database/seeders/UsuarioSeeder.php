<?php

namespace Database\Seeders;

use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        $rolAdmin = Rol::where('nombre', 'Administrador')->firstOrFail();
        $rolDirectiva = Rol::where('nombre', 'Directiva')->firstOrFail();

        $admin = Usuario::firstOrCreate(['correo' => 'admin@gmail.com'], [
            'nombre' => 'Administrador General',
            'contrasena_hash' => Hash::make('admin123'),
            'activo' => true,
        ]);
        $admin->roles()->syncWithoutDetaching([$rolAdmin->id_rol]);

        $directiva = Usuario::firstOrCreate(['correo' => 'directiva@gmail.com'], [
            'nombre' => 'Directiva CAPPIAS',
            'contrasena_hash' => Hash::make('directiva123'),
            'activo' => true,
        ]);
        $directiva->roles()->syncWithoutDetaching([$rolDirectiva->id_rol]);
    }
}
