<?php

namespace Database\Seeders;

use App\Models\Curso;
use App\Models\HorarioCurso;
use App\Models\Usuario;
use Illuminate\Database\Seeder;

class CursoSeeder extends Seeder
{
        private const CURSOS = [
        ['nombre' => 'Repostería Básica', 'costo' => 100, 'instructor' => 'juan.quispe@gmail.com', 'estado' => 'ABIERTO'],
        ['nombre' => 'Corte y Confección', 'costo' => 150, 'instructor' => 'maria.mamani@gmail.com', 'estado' => 'ABIERTO'],
        ['nombre' => 'Tejido a Palillo', 'costo' => 80, 'instructor' => 'pedro.choque@gmail.com', 'estado' => 'ABIERTO'],
        ['nombre' => 'Electricidad Básica', 'costo' => 120, 'instructor' => 'ana.condori@gmail.com', 'estado' => 'ABIERTO'],
        ['nombre' => 'Belleza Integral', 'costo' => 200, 'instructor' => 'luis.flores@gmail.com', 'estado' => 'ABIERTO'],
        ['nombre' => 'Artesanía en Cuero', 'costo' => 130, 'instructor' => 'juan.quispe@gmail.com', 'estado' => 'CERRADO', 'terminado' => true],
        ['nombre' => 'Serigrafía Básica', 'costo' => 110, 'instructor' => 'maria.mamani@gmail.com', 'estado' => 'CERRADO', 'terminado' => true],
        ['nombre' => 'Panadería Artesanal', 'costo' => 140, 'instructor' => 'pedro.choque@gmail.com', 'estado' => 'CERRADO', 'terminado' => true],
    ];

    public function run(): void
    {
        $fechaInicio = now()->addWeek()->toDateString();
        $fechaFin = now()->addMonths(3)->toDateString();
        $grupos = [
            ['dia_semana' => 'Lunes y Miércoles', 'hora_inicio' => '08:00', 'hora_fin' => '12:00', 'fecha_limite_inscripcion' => now()->subDay()->toDateString()],
            ['dia_semana' => 'Martes y Jueves', 'hora_inicio' => '14:00', 'hora_fin' => '18:00', 'fecha_limite_inscripcion' => now()->addWeek()->toDateString()],
        ];

        foreach (self::CURSOS as $datos) {
            $terminado = (bool) ($datos['terminado'] ?? false);
            $inicio = $terminado ? now()->subMonths(4)->toDateString() : $fechaInicio;
            $fin = $terminado ? now()->subWeek()->toDateString() : $fechaFin;
            $gruposCurso = $terminado
                ? [['dia_semana' => 'Sábado', 'hora_inicio' => '09:00', 'hora_fin' => '12:00', 'fecha_limite_inscripcion' => now()->subMonths(4)->toDateString()]]
                : $grupos;

            $instructor = Usuario::where('correo', $datos['instructor'])->firstOrFail();
            $curso = Curso::whereRaw('LOWER(nombre) = ?', [mb_strtolower($datos['nombre'], 'UTF-8')])->first();

            if (! $curso) {
                $curso = Curso::create([
                    'id_usuario_instructor' => $instructor->id_usuario,
                    'nombre' => $datos['nombre'],
                    'costo' => $datos['costo'],
                    'estado' => $datos['estado'] ?? 'ABIERTO',
                ]);
            } else {
                $curso->update(['estado' => $datos['estado'] ?? $curso->estado]);
            }

            foreach ($gruposCurso as $grupo) {
                HorarioCurso::firstOrCreate(
                    [
                        'id_curso' => $curso->id_curso,
                        'dia_semana' => $grupo['dia_semana'],
                        'hora_inicio' => $grupo['hora_inicio'],
                        'hora_fin' => $grupo['hora_fin'],
                    ],
                    [
                        'fecha_inicio' => $inicio,
                        'fecha_fin' => $fin,
                        'cupo_maximo' => 15,
                        'fecha_limite_inscripcion' => $grupo['fecha_limite_inscripcion'] ?? null,
                    ]
                );
            }
        }
    }
}
