<?php

namespace Database\Seeders;

use App\Models\Rol;
use App\Models\Socio;
use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SocioSeeder extends Seeder
{
    private const SOCIOS = [
        ['nombre' => 'Juan Quispe', 'correo' => 'juan.quispe@gmail.com'],
        ['nombre' => 'Maria Mamani', 'correo' => 'maria.mamani@gmail.com'],
        ['nombre' => 'Pedro Choque', 'correo' => 'pedro.choque@gmail.com'],
        ['nombre' => 'Ana Condori', 'correo' => 'ana.condori@gmail.com'],
        ['nombre' => 'Luis Flores', 'correo' => 'luis.flores@gmail.com'],
        ['nombre' => 'Rosa Huanca', 'correo' => 'rosa.huanca@gmail.com'],
        ['nombre' => 'Carlos Ticona', 'correo' => 'carlos.ticona@gmail.com'],
        ['nombre' => 'Elena Apaza', 'correo' => 'elena.apaza@gmail.com'],
        ['nombre' => 'Jorge Limachi', 'correo' => 'jorge.limachi@gmail.com'],
        ['nombre' => 'Silvia Colque', 'correo' => 'silvia.colque@gmail.com'],
        ['nombre' => 'Mario Nina', 'correo' => 'mario.nina@gmail.com'],
        ['nombre' => 'Lucia Callisaya', 'correo' => 'lucia.callisaya@gmail.com'],
        ['nombre' => 'Fernando Cusi', 'correo' => 'fernando.cusi@gmail.com'],
        ['nombre' => 'Teresa Choque', 'correo' => 'teresa.choque@gmail.com'],
        ['nombre' => 'Ricardo Alcon', 'correo' => 'ricardo.alcon@gmail.com'],
    ];

    public function run(): void
    {
        $rolSocio = Rol::where('nombre', 'Socio/Instructor')->firstOrFail();
        $password = Hash::make('socio123');

        foreach (self::SOCIOS as $index => $datos) {
            $usuario = Usuario::firstOrCreate(['correo' => $datos['correo']], [
                'nombre' => $datos['nombre'],
                'contrasena_hash' => $password,
                'activo' => true,
            ]);
            $usuario->roles()->syncWithoutDetaching([$rolSocio->id_rol]);

            $ciDigits = fake()->boolean(50) ? 7 : 8;
            $telDigits = fake()->boolean() ? 7 : 8;
            Socio::updateOrCreate(['id_usuario' => $usuario->id_usuario], [
                'ci' => fake()->unique()->numerify(str_repeat('#', $ciDigits)),
                'telefono' => fake()->numerify(str_repeat('#', $telDigits)),
                'direccion' => 'Camiri, Santa Cruz',
                'fecha_inscripcion' => now()->subMonths(6)->addDays($index)->toDateString(),
                'estado' => 'ACTIVO',
            ]);
        }
    }
}
