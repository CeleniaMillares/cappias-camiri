<?php

namespace App\Notifications;

use App\Models\Feria;
use App\Models\Socio;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class SocioSolicitoFeria extends Notification
{
    use Queueable;

    public function __construct(public Feria $feria, public Socio $socio) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $nombreSocio = $this->socio->usuario->nombre ?? 'Un socio';
        return [
            'tipo' => 'directiva',
            'titulo' => 'Solicitud de participación en feria',
            'mensaje' => "{$nombreSocio} solicitó participar en la feria {$this->feria->nombre}.",
            'icono' => 'fas fa-store',
            'color' => 'yellow',
            'url' => '/admin/ferias/'.$this->feria->id_feria.'/participantes',
            'id_feria' => $this->feria->id_feria,
            'id_socio' => $this->socio->id_socio,
        ];
    }
}
