<?php

namespace App\Listeners;

use App\Events\VentaConfirmada;
use App\Models\Parametro;
use App\Models\Venta;
use App\Notifications\VentaRealizada;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CalcularComisionVenta
{
    public function handle(VentaConfirmada $event): void
    {
        $comision = 0.0;
        $debeNotificar = false;

        DB::transaction(function () use ($event, &$comision, &$debeNotificar) {
            $venta = Venta::whereKey($event->venta->id_venta)
                ->lockForUpdate()
                ->firstOrFail();

            if ($venta->comision_calculada) {
                Log::info("Comisión ya calculada para Venta {$venta->id_venta}");
                return;
            }

            $porcentaje = (float) (Parametro::where('clave', 'comision_venta')->value('valor') ?? 5);
            $comision = round(((float) $venta->total * $porcentaje) / 100, 2);

            $venta->update([
                'comision_cappias' => $comision,
                'comision_calculada' => true,
            ]);

            Log::info("Comisión calculada para Venta {$venta->id_venta}: Bs. {$comision}");
            $debeNotificar = true;
        });

        if (! $debeNotificar) {
            return;
        }

        $venta = Venta::with('detalles.producto.socio')->findOrFail($event->venta->id_venta);
        $socios = $venta->detalles
            ->pluck('producto.socio')
            ->filter()
            ->unique(fn ($socio) => $socio->id_usuario);

        foreach ($socios as $socio) {
            $socio->notify(new VentaRealizada($venta, $comision));
        }
    }
}
