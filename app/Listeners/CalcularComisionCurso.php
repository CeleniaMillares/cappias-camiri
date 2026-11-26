<?php

namespace App\Listeners;

use App\Events\InscripcionConfirmada;
use App\Models\Inscripcion;
use App\Models\Parametro;
use App\Notifications\InscripcionCursoRealizada;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CalcularComisionCurso
{
    public function handle(InscripcionConfirmada $event): void
    {
        $comision = 0.0;
        $debeNotificar = false;

        DB::transaction(function () use ($event, &$comision, &$debeNotificar) {
            $inscripcion = Inscripcion::whereKey($event->inscripcion->id_inscripcion)
                ->lockForUpdate()
                ->firstOrFail();

            if ($inscripcion->comision_calculada) {
                Log::info("Comisión ya calculada para Inscripción {$inscripcion->id_inscripcion}");
                return;
            }

            $inscripcion->load('horarioCurso.curso');
            $costoCurso = (float) $inscripcion->horarioCurso->curso->costo;
            $porcentaje = (float) (Parametro::where('clave', 'comision_curso')->value('valor') ?? 20);
            $comision = round(($costoCurso * $porcentaje) / 100, 2);

            $inscripcion->update([
                'comision_cappias' => $comision,
                'comision_calculada' => true,
            ]);

            Log::info("Comisión de curso calculada: Bs. {$comision} (Inscripción: {$inscripcion->id_inscripcion})");
            $debeNotificar = true;
        });

        if (! $debeNotificar) {
            return;
        }

        $inscripcion = Inscripcion::with('alumno', 'horarioCurso.curso.instructor')
            ->findOrFail($event->inscripcion->id_inscripcion);
        $instructor = $inscripcion->horarioCurso->curso->instructor ?? null;

        if ($instructor) {
            $instructor->notify(new InscripcionCursoRealizada($inscripcion, $comision));
        }
    }
}
