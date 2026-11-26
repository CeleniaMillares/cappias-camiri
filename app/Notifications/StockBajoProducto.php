<?php

namespace App\Notifications;

use App\Models\Producto;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class StockBajoProducto extends Notification
{
    use Queueable;

    public function __construct(public Producto $producto, public int $stock) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'tipo' => 'alerta',
            'titulo' => 'Stock bajo de producto',
            'mensaje' => "Alerta: El producto {$this->producto->nombre} tiene stock bajo (quedan {$this->stock} unidades).",
            'icono' => 'fas fa-box-open',
            'color' => 'red',
            'url' => '/admin/productos',
            'id_producto' => $this->producto->id_producto,
            'stock' => $this->stock,
        ];
    }
}
