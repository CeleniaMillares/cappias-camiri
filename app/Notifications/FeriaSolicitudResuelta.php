<?php

namespace App\Notifications;

use App\Models\Feria;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class FeriaSolicitudResuelta extends Notification
{
    use Queueable;

    public function __construct(public Feria $feria, public string $estado) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $estado = $this->estado === 'CONFIRMADO' ? 'APROBADA' : 'RECHAZADA';
        return [
            'tipo' => 'socio',
            'titulo' => 'Solicitud de feria actualizada',
            'mensaje' => "Tu solicitud para participar en la feria {$this->feria->nombre} ha sido {$estado}.",
            'icono' => $estado === 'APROBADA' ? 'fas fa-check-circle' : 'fas fa-times-circle',
            'color' => $estado === 'APROBADA' ? 'green' : 'red',
            'url' => '/admin/ferias?mis=1',
            'id_feria' => $this->feria->id_feria,
            'estado' => $estado,
        ];
    }
}
