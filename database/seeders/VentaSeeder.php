<?php

namespace Database\Seeders;

use App\Models\DetalleVenta;
use App\Models\Feria;
use App\Models\Pago;
use App\Models\Parametro;
use App\Models\Producto;
use App\Models\Usuario;
use App\Models\Venta;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VentaSeeder extends Seeder
{
    public function run(): void
    {
        $directiva = Usuario::where('correo', 'directiva@gmail.com')->firstOrFail();
        $productos = Producto::where('activo', true)
            ->where('stock_actual', '>', 0)
            ->get();
        $ferias = Feria::whereRaw('LOWER(nombre) <> ?', ['expocamiri 2023'])->get();
        $porcentaje = (float) (Parametro::where('clave', 'comision_venta')->value('valor') ?? 5);
        $ventas = array_merge(
            array_fill(0, 10, ['metodo' => 'EFECTIVO', 'estado' => 'PAGADA']),
            array_fill(0, 5, ['metodo' => 'QR', 'estado' => 'PENDIENTE_PAGO']),
            array_fill(0, 2, ['metodo' => 'QR', 'estado' => 'PAGADA']),
            array_fill(0, 2, ['metodo' => 'EFECTIVO', 'estado' => 'PAGADA']),
            [['metodo' => 'MIXTO', 'estado' => 'PAGADA']]
        );

        foreach ($ventas as $index => $datos) {
            $idVenta = $this->idVenta($index + 1);
            if (Venta::find($idVenta)) {
                continue;
            }

            $productosVenta = $productos->filter(fn (Producto $producto) => $producto->stock_actual > 0);
            if ($productosVenta->isEmpty()) {
                throw new \RuntimeException('No hay productos con stock para generar las ventas de demostración.');
            }

            $cantidadProductos = random_int(1, min(3, $productosVenta->count()));
            $lineas = $productosVenta->shuffle()->take($cantidadProductos);
            $total = round($lineas->sum(fn (Producto $producto) => (float) $producto->precio), 2);
            $pagada = $datos['estado'] === 'PAGADA';
            $fecha = now()->subDays(89)->startOfDay()->addDays((int) round($index * 89 / 19));
            $feria = $ferias->isNotEmpty() ? $ferias[$index % $ferias->count()] : null;

            DB::transaction(function () use (
                $idVenta,
                $directiva,
                $datos,
                $lineas,
                $total,
                $pagada,
                $fecha,
                $feria,
                $porcentaje

            ): void {
                $venta = new Venta([
                    'id_feria' => $feria?->id_feria,
                    'id_usuario_directiva' => $directiva->id_usuario,
                    'total' => $total,
                    'comision_cappias' => $pagada ? round(($total * $porcentaje) / 100, 2) : 0,
                    'comision_calculada' => $pagada,
                    'stock_procesado' => $pagada,
                    'estado' => $datos['estado'],
                ]);
                $venta->id_venta = $idVenta;
                $venta->save();

                foreach ($lineas as $producto) {
                    DetalleVenta::create([
                        'id_venta' => $idVenta,
                        'id_producto' => $producto->id_producto,
                        'cantidad' => 1,
                        'precio_unitario' => $producto->precio,
                        'subtotal' => $producto->precio,
                    ]);

                    if ($pagada) {
                        $producto->decrement('stock_actual');
                    }
                }

                $estadoPago = $pagada ? 'CONFIRMADO' : 'PENDIENTE';
                if ($datos['metodo'] === 'MIXTO') {
                    $montoEfectivo = round($total / 2, 2);
                    Pago::create([
                        'id_venta' => $idVenta,
                        'monto' => $montoEfectivo,
                        'metodo' => 'EFECTIVO',
                        'estado' => $estadoPago,
                    ]);
                    Pago::create([
                        'id_venta' => $idVenta,
                        'monto' => round($total - $montoEfectivo, 2),
                        'metodo' => 'QR',
                        'estado' => $estadoPago,
                    ]);
                } else {
                    Pago::create([
                        'id_venta' => $idVenta,
                        'monto' => $total,
                        'metodo' => $datos['metodo'],
                        'estado' => $estadoPago,
                    ]);
                }

                DB::table('ventas')->where('id_venta', $idVenta)->update([
                    'created_at' => $fecha,
                    'updated_at' => $fecha,
                ]);
            });
        }
    }

    private function idVenta(int $numero): string
    {
        return 'c4a00000-0000-4000-8000-'.str_pad(dechex($numero), 12, '0', STR_PAD_LEFT);
    }
}
