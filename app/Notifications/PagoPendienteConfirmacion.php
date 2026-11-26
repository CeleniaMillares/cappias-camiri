<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PagoPendienteConfirmacion extends Notification
{
    use Queueable;

    public function __construct(public string $origen, public string $url) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'tipo' => 'directiva',
            'titulo' => 'Pagos pendientes de confirmación',
            'mensaje' => 'Tienes pagos pendientes de confirmación (Efectivo/QR).',
            'icono' => 'fas fa-money-check-alt',
            'color' => 'yellow',
            'url' => $this->url,
            'origen' => $this->origen,
        ];
    }
}
