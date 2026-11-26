<?php

namespace Tests\Feature;

use App\Models\Feria;
use App\Models\Rol;
use App\Models\Socio;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class FeriaWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_feria_estado_accessor_returns_terminado_for_past_date(): void
    {
        $feriaPasada = Feria::create([
            'nombre' => 'Feria Pasada',
            'fecha' => now()->subDays(5)->toDateString(),
            'lugar' => 'Camiri',
        ]);
        $feriaRangoPasado = Feria::create([
            'nombre' => 'Feria Rango',
            'fecha' => now()->subDays(5)->toDateString(),
            'fecha_fin' => now()->subDay()->toDateString(),
            'lugar' => 'Camiri',
        ]);
        $feriaActiva = Feria::create([
            'nombre' => 'Feria Activa',
            'fecha' => now()->addDay()->toDateString(),
            'lugar' => 'Camiri',
        ]);

        $this->assertSame('TERMINADO', $feriaPasada->estado);
        $this->assertSame('TERMINADO', $feriaRangoPasado->estado);
        $this->assertSame('ACTIVA', $feriaActiva->estado);
    }

    public function test_feria_index_filtra_estado_en_query_y_pagina(): void
    {
        $rol = Rol::create(['nombre' => 'Directiva']);
        $directiva = Usuario::create([
            'nombre' => 'Directiva',
            'correo' => 'directiva-filtro@gmail.com',
            'contrasena_hash' => Hash::make('password'),
            'activo' => true,
        ]);
        $directiva->roles()->attach($rol->id_rol);

        for ($i = 1; $i <= 16; $i++) {
            Feria::create([
                'nombre' => 'Activa '.$i,
                'fecha' => now()->addDays($i)->toDateString(),
                'lugar' => 'Camiri',
            ]);
        }
        Feria::create([
            'nombre' => 'Terminada por fecha',
            'fecha' => now()->subDays(2)->toDateString(),
            'lugar' => 'Camiri',
        ]);
        Feria::create([
            'nombre' => 'Terminada por rango',
            'fecha' => now()->subDays(5)->toDateString(),
            'fecha_fin' => now()->subDay()->toDateString(),
            'lugar' => 'Camiri',
        ]);

        $activas = $this->actingAs($directiva)->get('/admin/ferias?filtro=activas');
        $activas->assertOk();
        $activas->assertViewHas('ferias', function ($ferias) {
            return $ferias->total() === 16
                && $ferias->perPage() === 15
                && $ferias->count() === 15
                && $ferias->getCollection()->every(fn ($f) => $f->estado === 'ACTIVA');
        });

        $activasPag2 = $this->actingAs($directiva)->get('/admin/ferias?filtro=activas&page=2');
        $activasPag2->assertOk();
        $activasPag2->assertViewHas('ferias', fn ($ferias) => $ferias->count() === 1);

        $terminadas = $this->actingAs($directiva)->get('/admin/ferias?filtro=terminadas');
        $terminadas->assertOk();
        $terminadas->assertViewHas('ferias', function ($ferias) {
            return $ferias->total() === 2
                && $ferias->getCollection()->every(fn ($f) => $f->estado === 'TERMINADO');
        });
    }

    public function test_directiva_can_change_participant_status(): void
    {
        $rol = Rol::create(['nombre' => 'Directiva']);
        $directiva = Usuario::create([
            'nombre' => 'Directiva',
            'correo' => 'directiva@gmail.com',
            'contrasena_hash' => Hash::make('password'),
            'activo' => true,
        ]);
        $directiva->roles()->attach($rol->id_rol);

        $socioUser = Usuario::create([
            'nombre' => 'Socio Uno',
            'correo' => 'socio@gmail.com',
            'contrasena_hash' => Hash::make('password'),
            'activo' => true,
        ]);
        $socio = Socio::create([
            'id_usuario' => $socioUser->id_usuario,
            'ci' => '1234567',
            'telefono' => '70000000',
            'fecha_inscripcion' => now()->toDateString(),
            'estado' => 'ACTIVO',
        ]);
        $feria = Feria::create([
            'nombre' => 'Feria Test',
            'fecha' => now()->addDays(3)->toDateString(),
            'lugar' => 'Camiri',
        ]);
        $feria->socios()->attach($socio->id_socio, ['estado' => 'PENDIENTE']);

        $this->actingAs($directiva)
            ->put("/admin/ferias/{$feria->id_feria}/participantes/{$socio->id_socio}", ['estado' => 'CONFIRMADO'])
            ->assertRedirect();

        $this->assertDatabaseHas('feria_socio', [
            'id_feria' => $feria->id_feria,
            'id_socio' => $socio->id_socio,
            'estado' => 'CONFIRMADO',
        ]);
    }

    public function test_directiva_can_force_approval_after_deadline(): void
    {
        $rol = Rol::create(['nombre' => 'Directiva']);
        $directiva = Usuario::create([
            'nombre' => 'Directiva Forzar',
            'correo' => 'directiva-forzar@gmail.com',
            'contrasena_hash' => Hash::make('password'),
            'activo' => true,
        ]);
        $directiva->roles()->attach($rol->id_rol);
        $socioUser = Usuario::create([
            'nombre' => 'Socio Dos',
            'correo' => 'socio2@gmail.com',
            'contrasena_hash' => Hash::make('password'),
            'activo' => true,
        ]);
        $socio = Socio::create([
            'id_usuario' => $socioUser->id_usuario,
            'ci' => '7654321',
            'telefono' => '70000001',
            'fecha_inscripcion' => now()->toDateString(),
            'estado' => 'ACTIVO',
        ]);
        $feria = Feria::create([
            'nombre' => 'Feria Vencida',
            'fecha' => now()->addDays(3)->toDateString(),
            'fecha_limite_confirmacion' => now()->subDay()->toDateString(),
            'lugar' => 'Camiri',
        ]);
        $feria->socios()->attach($socio->id_socio, ['estado' => 'PENDIENTE']);

        $this->actingAs($directiva)
            ->from("/admin/ferias/{$feria->id_feria}/participantes")
            ->put("/admin/ferias/{$feria->id_feria}/participantes/{$socio->id_socio}", ['estado' => 'CONFIRMADO'])
            ->assertRedirect("/admin/ferias/{$feria->id_feria}/participantes")
            ->assertSessionHas('error');

        $this->assertDatabaseHas('feria_socio', ['id_feria' => $feria->id_feria, 'id_socio' => $socio->id_socio, 'estado' => 'PENDIENTE']);

        $this->actingAs($directiva)
            ->put("/admin/ferias/{$feria->id_feria}/participantes/{$socio->id_socio}", ['estado' => 'CONFIRMADO', 'forzar_confirmacion' => '1'])
            ->assertRedirect();

        $this->assertDatabaseHas('feria_socio', ['id_feria' => $feria->id_feria, 'id_socio' => $socio->id_socio, 'estado' => 'CONFIRMADO']);
    }
}
