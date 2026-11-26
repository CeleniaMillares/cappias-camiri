<?php

namespace Database\Seeders;

use App\Models\Feria;
use Illuminate\Database\Seeder;

class FeriaSeeder extends Seeder
{
    public function run(): void
    {
        $year = now()->year;
        // Dates and the generic venue are demo placeholders; only the names were provided.
        $ferias = [
            ['nombre' => 'ExpoCamiri 2023', 'descripcion' => 'Feria de exhibición de productos locales.', 'fecha' => '2023-01-01', 'fecha_fin' => '2023-01-03', 'fecha_limite_confirmacion' => '2022-12-25'],
            ['nombre' => 'Feria de la Tradición', 'descripcion' => 'Celebración cultural y artesanal de Camiri.', 'fecha' => sprintf('%04d-09-21', $year), 'fecha_fin' => sprintf('%04d-09-23', $year), 'fecha_limite_confirmacion' => sprintf('%04d-09-15', $year)],
            ['nombre' => 'ExpoArtesanos Navideña', 'descripcion' => 'Feria navideña con artesanías y regalos.', 'fecha' => sprintf('%04d-12-15', $year), 'fecha_fin' => null, 'fecha_limite_confirmacion' => sprintf('%04d-12-10', $year)],
            ['nombre' => 'Feria de Invierno Camiri', 'descripcion' => 'Evento de invierno con productores locales.', 'fecha' => sprintf('%04d-06-21', $year), 'fecha_fin' => sprintf('%04d-06-22', $year), 'fecha_limite_confirmacion' => now()->subDay()->toDateString()],
        ];

        foreach ($ferias as $feria) {
            $record = Feria::whereRaw('LOWER(nombre) = ?', [mb_strtolower($feria['nombre'], 'UTF-8')])->first()
                ?? new Feria;

            $record->fill([
                'nombre' => $feria['nombre'],
                'descripcion' => $feria['descripcion'],
                'fecha' => $feria['fecha'],
                'fecha_fin' => $feria['fecha_fin'],
                'fecha_limite_confirmacion' => $feria['fecha_limite_confirmacion'] ?? null,
                'lugar' => 'Camiri, Bolivia',
            ])->save();
        }
    }
}
