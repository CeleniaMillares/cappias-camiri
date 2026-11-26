<?php

namespace Database\Seeders;

use App\Models\Alumno;
use Illuminate\Database\Seeder;

class AlumnoSeeder extends Seeder
{
    public static function nombresDemo(): array
    {
        return self::NOMBRES;
    }

    private const NOMBRES = [
        'Maria Lopez',
        'Jose Perez',
        'Ana Gomez',
        'Juan Carlos',
        'Rosa Fernandez',
        'Pedro Gomez',
        'Elena Vargas',
        'Luis Mamani',
        'Carla Rojas',
        'Jorge Torres',
        'Silvia Cruz',
        'Mario Gutierrez',
        'Lucia Paredes',
        'Fernando Rios',
        'Teresa Aguilar',
        'Ricardo Castro',
        'Claudia Ortiz',
        'Andres Flores',
        'Paola Reyes',
        'Diego Vargas',
    ];

    public function run(): void
    {
        foreach (self::NOMBRES as $index => $nombre) {
            $digits = fake()->boolean(50) ? 7 : 8;
            Alumno::firstOrCreate(
                ['nombres' => $nombre],
                [
                    'ci' => fake()->unique()->numerify(str_repeat('#', $digits)),
                    'telefono' => fake()->numerify(str_repeat('#', fake()->boolean() ? 7 : 8)),
                    'edad' => 18 + ($index % 25),
                    'activo' => true,
                ]
            );
        }
    }
}
