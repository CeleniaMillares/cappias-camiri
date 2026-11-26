<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Usuario;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    private const SOCIO_EMAILS = [
        'juan.quispe@gmail.com',
        'maria.mamani@gmail.com',
        'pedro.choque@gmail.com',
        'ana.condori@gmail.com',
        'luis.flores@gmail.com',
        'rosa.huanca@gmail.com',
        'carlos.ticona@gmail.com',
        'elena.apaza@gmail.com',
        'jorge.limachi@gmail.com',
        'silvia.colque@gmail.com',
        'mario.nina@gmail.com',
        'lucia.callisaya@gmail.com',
        'fernando.cusi@gmail.com',
        'teresa.choque@gmail.com',
        'ricardo.alcon@gmail.com',
    ];

    private const PRODUCTOS = [
        'Textiles' => [
            ['Chompa de alpaca', 150],
            ['Aguayo tradicional', 80],
            ['Manta de lana de oveja', 120],
            ['Chalina de vicuña', 200],
            ['Gorro de lana', 35],
            ['Poncho de lana', 180],
            ['Bolso de tela andina', 45],
            ['Tapiz de lana', 250],
            ['Muñeca de trapo andina', 30],
        ],
        'Cerámica' => [
            ['Plato decorativo', 45],
            ['Taza de barro', 25],
            ['Vasija grande', 90],
            ['Maceta pintada', 50],
            ['Jarrón de barro', 70],
            ['Set de tazas', 80],
            ['Incensario', 25],
            ['Cenicero de barro', 15],
        ],
        'Madera' => [
            ['Tabla de picar de tarumá', 60],
            ['Cucharas de palo', 20],
            ['Portarretrato tallado', 75],
            ['Llavero tallado', 10],
            ['Cuadro de madera', 150],
            ['Bandeja de tarumá', 85],
            ['Yerbera de madera', 40],
        ],
        'Cuero' => [
            ['Billetera', 40],
            ['Cinturón', 70],
            ['Estuche para lentes', 30],
            ['Monedero', 25],
            ['Funda de celular', 50],
            ['Portalápices', 35],
            ['Mochila de cuero', 300],
        ],
        'Bisutería' => [
            ['Aretes de plata', 55],
            ['Collar de semillas', 25],
            ['Pulsera de chaquira', 15],
            ['Anillo de plata', 80],
            ['Topos de plata', 120],
            ['Diadema andina', 45],
            ['Tobillera', 20],
        ],
        'Gastronomía' => [
            ['Mermelada de durazno', 20],
            ['Queso artesanal', 35],
        ],
    ];

    public function run(): void
    {
        $socios = Usuario::whereIn('correo', self::SOCIO_EMAILS)
            ->orderBy('correo')
            ->get();

        if ($socios->count() !== count(self::SOCIO_EMAILS)) {
            throw new \RuntimeException('Deben existir los 15 usuarios socios antes de crear productos.');
        }

        $categorias = Categoria::whereIn('nombre', array_keys(self::PRODUCTOS))
            ->get()
            ->keyBy('nombre');
        $productoIndex = 0;

        foreach (self::PRODUCTOS as $nombreCategoria => $productos) {
            $categoria = $categorias->get($nombreCategoria);
            if (! $categoria) {
                throw new \RuntimeException("No existe la categoría {$nombreCategoria}.");
            }

            foreach ($productos as [$nombre, $precio]) {
                $socio = $socios[$productoIndex % $socios->count()];
                $producto = Producto::where('id_usuario_socio', $socio->id_usuario)
                    ->whereRaw('LOWER(nombre) = ?', [mb_strtolower($nombre, 'UTF-8')])
                    ->first();

                if (! $producto) {
                    Producto::create([
                        'id_usuario_socio' => $socio->id_usuario,
                        'id_categoria' => $categoria->id_categoria,
                        'nombre' => $nombre,
                        'precio' => $precio,
                        'stock_actual' => random_int(10, 50),
                        'stock_minimo' => 5,
                        'activo' => fake()->boolean(80),
                    ]);
                }

                $productoIndex++;
            }
        }
    }
}
