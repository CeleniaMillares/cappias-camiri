<?php

namespace Tests\Feature;

use App\Models\Auditoria;
use App\Models\Rol;
use App\Models\Socio;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_creating_user_only_assigns_administrador_role(): void
    {
        $roles = $this->createRoles();
        $admin = $this->createAdmin($roles['admin']);

        $this->actingAs($admin)
            ->get('/admin/usuarios/crear')
            ->assertOk()
            ->assertViewIs('admin.crear_usuario')
            ->assertViewHas('roles', fn ($formRoles) => $formRoles->pluck('nombre')->all() === ['Administrador'])
            ->assertDontSee('value="'.$roles['socio']->id_rol.'"', false)
            ->assertDontSee('value="'.$roles['directiva']->id_rol.'"', false);

        $this->actingAs($admin)
            ->post('/admin/usuarios', [
                'nombre' => 'Nuevo Admin',
                'correo' => 'nuevo-admin@gmail.com',
                'contrasena' => 'password123',
                'roles' => [$roles['admin']->id_rol],
            ])
            ->assertRedirect('/admin/usuarios')
            ->assertSessionHas('success');

        $creado = Usuario::where('correo', 'nuevo-admin@gmail.com')->firstOrFail();
        $this->assertTrue($creado->hasRole('Administrador'));
        $this->assertFalse($creado->hasRole('Socio/Instructor'));
        $this->assertFalse($creado->hasRole('Directiva'));

        $this->actingAs($admin)
            ->post('/admin/usuarios', [
                'nombre' => 'Admin Default',
                'correo' => 'admin-default@gmail.com',
                'contrasena' => 'password123',
            ])
            ->assertRedirect('/admin/usuarios')
            ->assertSessionHas('success');

        $porDefecto = Usuario::where('correo', 'admin-default@gmail.com')->firstOrFail();
        $this->assertTrue($porDefecto->hasRole('Administrador'));
        $this->assertSame(1, $porDefecto->roles()->count());
    }

    public function test_editing_user_does_not_change_existing_roles(): void
    {
        $roles = $this->createRoles();
        $admin = $this->createAdmin($roles['admin']);
        $usuario = $this->createUser('socio-editar@gmail.com', 'Socio Editar');
        $usuario->roles()->attach([$roles['socio']->id_rol, $roles['directiva']->id_rol]);

        $this->actingAs($admin)
            ->get('/admin/usuarios/'.$usuario->id_usuario.'/editar')
            ->assertOk()
            ->assertViewIs('admin.editar_usuario')
            ->assertViewHas('usuario')
            ->assertViewMissing('roles')
            ->assertSee('Roles actuales:')
            ->assertSee('Socio/Instructor')
            ->assertSee('Directiva')
            ->assertDontSee('name="roles[]"', false);

        $this->actingAs($admin)
            ->put('/admin/usuarios/'.$usuario->id_usuario, [
                'nombre' => 'Socio Editado',
                'correo' => 'socio-editado@gmail.com',
                'roles' => [$roles['admin']->id_rol],
            ])
            ->assertRedirect('/admin/usuarios')
            ->assertSessionHas('success');

        $usuario->refresh();
        $this->assertSame('Socio Editado', $usuario->nombre);
        $this->assertSame('socio-editado@gmail.com', $usuario->correo);
        $this->assertTrue($usuario->hasRole('Socio/Instructor'));
        $this->assertTrue($usuario->hasRole('Directiva'));
        $this->assertFalse($usuario->hasRole('Administrador'));
        $this->assertSame(2, $usuario->roles()->count());
    }

    public function test_user_and_audit_lists_are_paginated(): void
    {
        $roles = $this->createRoles();
        $admin = $this->createAdmin($roles['admin']);

        for ($i = 1; $i <= 16; $i++) {
            $this->createUser(sprintf('usuario%02d@gmail.com', $i), 'Usuario '.$i);
        }

        for ($i = 1; $i <= 51; $i++) {
            Auditoria::create([
                'nombre_usuario' => 'Sistema',
                'accion' => 'EDITAR',
                'entidad' => 'Registro '.$i,
            ]);
        }

        $this->actingAs($admin)
            ->get('/admin/usuarios')
            ->assertOk()
            ->assertViewHas('usuarios', fn ($usuarios) => $usuarios->perPage() === 15
                && $usuarios->count() === 15
                && $usuarios->total() >= 17);

        $this->actingAs($admin)
            ->get('/admin/auditoria')
            ->assertOk()
            ->assertViewHas('registros', fn ($registros) => $registros->perPage() === 50
                && $registros->count() === 50
                && $registros->total() >= 51);
    }

    public function test_user_search_filters_by_name_or_email(): void
    {
        $roles = $this->createRoles();
        $admin = $this->createAdmin($roles['admin']);
        $this->createUser('ana@gmail.com', 'Ana Buscada');
        $this->createUser('otro@gmail.com', 'Otro Usuario');

        $this->actingAs($admin)
            ->get('/admin/usuarios?buscar=ANA')
            ->assertOk()
            ->assertViewHas('buscar', 'ANA')
            ->assertViewHas('usuarios', fn ($usuarios) => $usuarios->total() === 1
                && $usuarios->first()->correo === 'ana@gmail.com');

        $this->actingAs($admin)
            ->get('/admin/usuarios?buscar=otro@gmail')
            ->assertOk()
            ->assertViewHas('usuarios', fn ($usuarios) => $usuarios->total() === 1
                && $usuarios->first()->correo === 'otro@gmail.com');
    }

    public function test_designating_and_removing_directiva_keeps_socio_role(): void
    {
        $roles = $this->createRoles();
        $admin = $this->createAdmin($roles['admin']);
        $socioUsuario = $this->createUser('socio-cargo@gmail.com', 'Socio Cargo');
        $socioUsuario->roles()->attach($roles['socio']->id_rol);
        $socio = Socio::create([
            'id_usuario' => $socioUsuario->id_usuario,
            'ci' => '70000001',
            'telefono' => '70000000',
            'fecha_inscripcion' => today()->toDateString(),
            'estado' => 'ACTIVO',
        ]);

        $this->actingAs($admin)
            ->from('/admin/usuarios/promover')
            ->post('/admin/usuarios/promover/'.$socio->id_socio)
            ->assertRedirect('/admin/usuarios/promover');

        $this->assertTrue($socioUsuario->fresh()->hasRole('Socio/Instructor'));
        $this->assertTrue($socioUsuario->fresh()->hasRole('Directiva'));

        $this->actingAs($admin)
            ->put('/admin/usuarios/'.$socioUsuario->id_usuario, [
                'nombre' => 'Socio Cargo',
                'correo' => 'socio-cargo@gmail.com',
                'roles' => [$roles['socio']->id_rol],
            ])
            ->assertRedirect('/admin/usuarios');

        $this->assertTrue($socioUsuario->fresh()->hasRole('Socio/Instructor'));
        $this->assertTrue($socioUsuario->fresh()->hasRole('Directiva'));

        $this->actingAs($admin)
            ->from('/admin/usuarios/promover')
            ->post('/admin/usuarios/retirar-directiva/'.$socio->id_socio)
            ->assertRedirect('/admin/usuarios/promover');

        $this->assertTrue($socioUsuario->fresh()->hasRole('Socio/Instructor'));
        $this->assertFalse($socioUsuario->fresh()->hasRole('Directiva'));
    }

    private function createRoles(): array
    {
        return [
            'admin' => Rol::create(['nombre' => 'Administrador']),
            'socio' => Rol::create(['nombre' => 'Socio/Instructor']),
            'directiva' => Rol::create(['nombre' => 'Directiva']),
        ];
    }

    private function createAdmin(Rol $adminRole): Usuario
    {
        $admin = $this->createUser('admin@gmail.com', 'Administrador Prueba');
        $admin->roles()->attach($adminRole->id_rol);

        return $admin;
    }

    private function createUser(string $email, string $name): Usuario
    {
        return Usuario::create([
            'nombre' => $name,
            'correo' => $email,
            'contrasena_hash' => Hash::make('password'),
            'activo' => true,
        ]);
    }
}
