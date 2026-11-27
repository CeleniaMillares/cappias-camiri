<?php

namespace Database\Seeders;

use App\Models\Curso;
use App\Models\HorarioCurso;
use App\Models\Usuario;
use Illuminate\Database\Seeder;

class CursoSeeder extends Seeder
{
    private const CURSOS = [
        ['nombre' => 'Repostería Básica', 'costo' => 100, 'instructor' => 'juan.quispe@gmail.com'],
        ['nombre' => 'Corte y Confección', 'costo' => 150, 'instructor' => 'maria.mamani@gmail.com'],
        ['nombre' => 'Tejido a Palillo', 'costo' => 80, 'instructor' => 'pedro.choque@gmail.com'],
        ['nombre' => 'Electricidad Básica', 'costo' => 120, 'instructor' => 'ana.condori@gmail.com'],
        ['nombre' => 'Belleza Integral', 'costo' => 200, 'instructor' => 'luis.flores@gmail.com'],
    ];

    public function run(): void
    {
        $fechaInicio = now()->addWeek()->toDateString();
        $fechaFin = now()->addMonths(3)->toDateString();
        $grupos = [
            ['dia_semana' => 'Lunes y Miércoles', 'hora_inicio' => '08:00', 'hora_fin' => '12:00', 'fecha_limite_inscripcion' => now()->subDay()->toDateString()],
            ['dia_semana' => 'Martes y Jueves', 'hora_inicio' => '14:00', 'hora_fin' => '18:00', 'fecha_limite_inscripcion' => now()->addWeek()->toDateString()],
        ];

        $nombresEsperados = array_column(self::CURSOS, 'nombre');

        foreach (self::CURSOS as $datos) {
            $instructor = Usuario::where('correo', $datos['instructor'])->firstOrFail();

            $curso = Curso::whereRaw('LOWER(nombre) = ?', [mb_strtolower($datos['nombre'], 'UTF-8')])->first();
            if ($curso) {
                $curso->update([
                    'nombre' => $datos['nombre'],
                    'id_usuario_instructor' => $instructor->id_usuario,
                    'costo' => $datos['costo'],
                    'estado' => 'ABIERTO',
                ]);
            } else {
                $curso = Curso::create([
                    'nombre' => $datos['nombre'],
                    'id_usuario_instructor' => $instructor->id_usuario,
                    'costo' => $datos['costo'],
                    'estado' => 'ABIERTO',
                ]);
            }

            foreach ($grupos as $grupo) {
                HorarioCurso::updateOrCreate(
                    [
                        'id_curso' => $curso->id_curso,
                        'dia_semana' => $grupo['dia_semana'],
                        'hora_inicio' => $grupo['hora_inicio'],
                        'hora_fin' => $grupo['hora_fin'],
                    ],
                    [
                        'fecha_inicio' => $fechaInicio,
                        'fecha_fin' => $fechaFin,
                        'cupo_maximo' => 15,
                        'fecha_limite_inscripcion' => $grupo['fecha_limite_inscripcion'],
                    ]
                );
            }
        }

    }
}
