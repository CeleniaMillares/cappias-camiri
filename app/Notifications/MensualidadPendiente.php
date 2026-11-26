<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class MensualidadPendiente extends Notification
{
    use Queueable;

    public function __construct(public string $mes) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'tipo' => 'alerta',
            'titulo' => 'Mensualidad pendiente',
            'mensaje' => "Tienes una deuda pendiente por la mensualidad del mes de {$this->mes}.",
            'icono' => 'fas fa-exclamation-circle',
            'color' => 'red',
            'url' => '/admin/mi-perfil-socio',
            'mes' => $this->mes,
        ];
    }
}
