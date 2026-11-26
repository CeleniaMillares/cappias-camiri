<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolSeeder::class,
            ParametroSeeder::class,
            CategoriaSeeder::class,
            UsuarioSeeder::class,
            SocioSeeder::class,
            ProductoSeeder::class,
            FeriaSeeder::class,
            CursoSeeder::class,
            AlumnoSeeder::class,
            InscripcionSeeder::class,
            VentaSeeder::class,
        ]);
    }
}
