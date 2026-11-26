<?php

namespace App\Notifications;

use App\Models\PagoSocio;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class LiquidacionRegistrada extends Notification
{
    use Queueable;

    public function __construct(public PagoSocio $pago) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'tipo' => 'socio',
            'titulo' => 'Liquidación registrada',
            'mensaje' => 'Se registró una liquidación a tu favor por Bs. '.number_format((float) $this->pago->monto_neto, 2).'.',
            'icono' => 'fas fa-hand-holding-usd',
            'color' => 'green',
            'url' => '/admin/pagos-socios?mis=1',
            'id_pago_socio' => $this->pago->id_pago_socio,
            'monto' => $this->pago->monto_neto,
        ];
    }
}
