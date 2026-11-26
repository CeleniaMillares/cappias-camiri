<?php

namespace Database\Seeders;

use App\Models\Parametro;
use Illuminate\Database\Seeder;

class ParametroSeeder extends Seeder
{
    public function run(): void
    {
        $parametros = [
            ['clave' => 'comision_venta', 'valor' => '5', 'descripcion' => 'Porcentaje de comisión para CAPPIAS en ventas.'],
            ['clave' => 'comision_curso', 'valor' => '20', 'descripcion' => 'Porcentaje de comisión para CAPPIAS en inscripciones.'],
            ['clave' => 'comision_excepcion', 'valor' => '0', 'descripcion' => 'Comisión para socios de comunidades rurales.'],
            ['clave' => 'cupo_minimo', 'valor' => '6', 'descripcion' => 'Cantidad mínima de alumnos por curso.'],
            ['clave' => 'cupo_maximo', 'valor' => '15', 'descripcion' => 'Cantidad máxima de alumnos por curso.'],
            ['clave' => 'stock_minimo', 'valor' => '5', 'descripcion' => 'Stock mínimo antes de generar alerta.'],
            ['clave' => 'monto_inscripcion', 'valor' => '100', 'descripcion' => 'Monto fijo de inscripción (matrícula) para nuevos socios.'],
            ['clave' => 'monto_mensualidad', 'valor' => '5', 'descripcion' => 'Monto fijo de la mensualidad de los socios.'],
            ['clave' => 'qr_oficial', 'valor' => 'qr/official.png', 'descripcion' => 'Ruta del QR oficial de CAPPIAS para pagos.'],
            ['clave' => 'qr_image_url', 'valor' => 'qr/official.png', 'descripcion' => 'Ruta del QR oficial de CAPPIAS para pagos (compatibilidad).'],
        ];

        foreach ($parametros as $parametro) {
            Parametro::updateOrCreate(['clave' => $parametro['clave']], $parametro);
        }

        $qrPath = storage_path('app/public/qr/official.png');
        if (!is_file($qrPath)) {
            \Illuminate\Support\Facades\File::ensureDirectoryExists(dirname($qrPath));
            \Illuminate\Support\Facades\File::put($qrPath, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+ip1sAAAAASUVORK5CYII='));
        }
    }
}
