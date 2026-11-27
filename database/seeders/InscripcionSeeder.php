<?php

namespace Database\Seeders;

use App\Models\Alumno;
use App\Models\Curso;
use App\Models\Inscripcion;
use App\Models\Pago;
use App\Models\Parametro;
use Illuminate\Database\Seeder;

class InscripcionSeeder extends Seeder
{
    private const NOMBRES_CURSOS = [
        'Repostería Básica',
        'Corte y Confección',
        'Tejido a Palillo',
        'Electricidad Básica',
        'Belleza Integral',
    ];

    public function run(): void
    {
        $alumnos = Alumno::whereIn('nombres', AlumnoSeeder::nombresDemo())->orderBy('nombres')->get();
        $horarios = collect(self::NOMBRES_CURSOS)
            ->flatMap(function (string $nombre) {
                $curso = Curso::whereRaw('LOWER(nombre) = ?', [mb_strtolower($nombre, 'UTF-8')])->first();
                if (! $curso) {
                    return collect();
                }
                return $curso->horarios()->orderBy('dia_semana')->get();
            })
            ->values();

        if ($alumnos->count() !== 20 || $horarios->count() !== 10) {
            throw new \RuntimeException('Se requieren 20 alumnos y 10 grupos para crear las inscripciones.');
        }

        $porcentaje = (float) (Parametro::where('clave', 'comision_curso')->value('valor') ?? 20);

        foreach ($alumnos as $index => $alumno) {
            $horario = $horarios[$index % $horarios->count()];
            $curso = $horario->curso;
            $confirmada = $index < 10;

            $inscripcion = Inscripcion::firstOrCreate(
                [
                    'id_alumno' => $alumno->id_alumno,
                    'id_horario_curso' => $horario->id_horario_curso,
                ],
                [
                    'estado' => $confirmada ? 'CONFIRMADA' : 'PENDIENTE_PAGO',
                    'comision_cappias' => $confirmada
                        ? round(((float) $curso->costo * $porcentaje) / 100, 2)
                        : 0,
                    'comision_calculada' => $confirmada,
                ]
            );

            if ($inscripcion->wasRecentlyCreated) {
                Pago::create([
                    'id_inscripcion' => $inscripcion->id_inscripcion,
                    'monto' => $curso->costo,
                    'metodo' => $confirmada ? 'EFECTIVO' : 'QR',
                    'estado' => $confirmada ? 'CONFIRMADO' : 'PENDIENTE',
                ]);
            }
        }
    }
}
