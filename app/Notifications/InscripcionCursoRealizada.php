<?php

namespace App\Notifications;

use App\Models\Inscripcion;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class InscripcionCursoRealizada extends Notification
{
    use Queueable;

    public function __construct(public Inscripcion $inscripcion, public float $comision) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $curso = $this->inscripcion->horarioCurso->curso ?? null;
        $alumno = $this->inscripcion->alumno ?? null;

        return [
            'tipo' => 'socio',
            'titulo' => 'Nueva inscripción en tu curso',
            'mensaje' => "El alumno {$alumno?->nombres} se inscribió en {$curso?->nombre}. Comisión CAPPIAS: Bs. ".number_format($this->comision, 2).'.',
            'icono' => 'fas fa-user-graduate',
            'color' => 'green',
            'url' => '/admin/cursos?mis=1',
            'id_inscripcion' => $this->inscripcion->id_inscripcion,
            'id_curso' => $curso?->id_curso,
            'comision' => $this->comision,
        ];
    }
}
