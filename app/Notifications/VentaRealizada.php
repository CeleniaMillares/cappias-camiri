<?php

namespace App\Notifications;

use App\Models\Venta;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class VentaRealizada extends Notification
{
    use Queueable;

    public function __construct(public Venta $venta, public float $comision) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'tipo' => 'socio',
            'titulo' => 'Nueva venta de tus productos',
            'mensaje' => 'Se registró una venta por Bs. '.number_format((float) $this->venta->total, 2).'. Comisión CAPPIAS: Bs. '.number_format($this->comision, 2).'.',
            'icono' => 'fas fa-shopping-cart',
            'color' => 'green',
            'url' => '/admin/ventas?mis=1',
            'id_venta' => $this->venta->id_venta,
            'total' => $this->venta->total,
            'comision' => $this->comision,
        ];
    }
}
