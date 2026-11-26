<?php

namespace Tests\Feature;

use App\Models\Alumno;
use App\Models\HorarioCurso;
use App\Models\Pago;
use App\Models\Rol;
use App\Models\Usuario;
use Database\Seeders\ParametroSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FormValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_hotmail_correo_is_rejected_when_creating_user(): void
    {
        $rolAdministrador = Rol::create([
            'nombre' => 'Administrador',
            'descripcion' => 'Acceso total al sistema.',
        ]);
        $administrador = Usuario::create([
            'nombre' => 'Administrador Prueba',
            'correo' => 'admin@gmail.com',
            'contrasena_hash' => Hash::make('password'),
            'activo' => true,
        ]);
        $administrador->roles()->attach($rolAdministrador->id_rol);

        $this->from('/admin/usuarios/crear')
            ->actingAs($administrador)
            ->post('/admin/usuarios', [
                'nombre' => 'Usuario Externo',
                'correo' => 'usuario@hotmail.com',
                'contrasena' => 'password123',
                'roles' => [$rolAdministrador->id_rol],
            ])
            ->assertRedirect('/admin/usuarios/crear')
            ->assertSessionHasErrors('correo');

        $this->assertDatabaseMissing('usuarios', ['correo' => 'usuario@hotmail.com']);
    }

    public function test_api_busca_alumno_por_ci_y_devuelve_nombre(): void
    {
        $rolAdministrador = Rol::create([
            'nombre' => 'Administrador',
            'descripcion' => 'Acceso total al sistema.',
        ]);
        $administrador = Usuario::create([
            'nombre' => 'Administrador Prueba',
            'correo' => 'admin@gmail.com',
            'contrasena_hash' => Hash::make('password'),
            'activo' => true,
        ]);
        $administrador->roles()->attach($rolAdministrador->id_rol);

        $alumno = Alumno::create([
            'nombres' => 'Juan Perez',
            'ci' => '6012345',
            'telefono' => '71234567',
            'edad' => 25,
            'activo' => true,
        ]);

        $this->actingAs($administrador)
            ->getJson('/admin/buscar-alumno/'.$alumno->ci)
            ->assertOk()
            ->assertJsonPath('encontrado', true)
            ->assertJsonPath('id_alumno', $alumno->id_alumno)
            ->assertJsonPath('nombres', 'Juan Perez');

        $this->actingAs($administrador)
            ->getJson('/admin/buscar-alumno/9999999')
            ->assertNotFound()
            ->assertJsonPath('encontrado', false);
    }

    public function test_qr_oficial_default_is_seeded(): void
    {
        $this->seed(ParametroSeeder::class);

        $this->assertDatabaseHas('parametros', [
            'clave' => 'qr_oficial',
            'valor' => 'qr/official.png',
        ]);
        $this->assertFileExists(storage_path('app/public/qr/official.png'));
    }

    public function test_inscribir_view_shows_qr_and_temporary_upload(): void
    {
        $this->seed();

        $directiva = Usuario::where('correo', 'directiva@gmail.com')->firstOrFail();

        $this->actingAs($directiva)
            ->get('/admin/alumnos/inscribir')
            ->assertOk()
            ->assertSee('storage/qr/official.png', false)
            ->assertSee('Subir QR temporal')
            ->assertSee('name="qr_alternativo"', false)
            ->assertSee('enctype="multipart/form-data"', false);
    }

    public function test_inscribir_alumno_route_loads(): void
    {
        $rolDirectiva = Rol::create([
            'nombre' => 'Directiva',
            'descripcion' => 'Gestiona inscripciones y pagos.',
        ]);
        $directiva = Usuario::create([
            'nombre' => 'Directiva Prueba',
            'correo' => 'directiva@gmail.com',
            'contrasena_hash' => Hash::make('password'),
            'activo' => true,
        ]);
        $directiva->roles()->attach($rolDirectiva->id_rol);

        $this->actingAs($directiva)
            ->get('/admin/alumnos/inscribir')
            ->assertOk()
            ->assertViewIs('admin.alumnos.inscribir')
            ->assertSee('Inscribir Alumno');
    }

    public function test_inscripcion_guarda_qr_temporal_en_pago(): void
    {
        $this->seed();

        $directiva = Usuario::where('correo', 'directiva@gmail.com')->firstOrFail();
        $horario = HorarioCurso::firstOrFail();
        $horario->update(['fecha_limite_inscripcion' => now()->addDays(7)->toDateString()]);

        $this->actingAs($directiva)
            ->post('/admin/inscripciones', [
                'id_horario_curso' => $horario->id_horario_curso,
                'nombres' => 'Ana Nueva',
                'ci' => '6099999',
                'telefono' => '71234568',
                'edad' => 28,
                'metodo_pago' => 'QR',
                'confirmar_qr' => 1,
                'qr_alternativo' => UploadedFile::fake()->image('qr-temporal.png', 100, 100),
            ])
            ->assertRedirect('/admin/alumnos');

        $pago = Pago::where('metodo', 'QR')
            ->where('comprobante_url', 'like', 'qr_temporales/%')
            ->firstOrFail();

        $this->assertStringStartsWith('qr_temporales/', $pago->comprobante_url);
        Storage::disk('public')->assertExists($pago->comprobante_url);
        Storage::disk('public')->delete($pago->comprobante_url);
    }
}
