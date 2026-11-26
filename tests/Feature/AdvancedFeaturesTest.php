<?php

namespace Tests\Feature;

use App\Models\Alumno;
use App\Models\Curso;
use App\Models\HorarioCurso;
use App\Models\Inscripcion;
use App\Models\Pago;
use App\Models\Rol;
use App\Models\Usuario;
use App\Models\Venta;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdvancedFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_recibos_pdf_se_descargan_con_estado_200(): void
    {
        $directiva = $this->createDirectiva();

        $venta = Venta::create([
            'id_usuario_directiva' => $directiva->id_usuario,
            'total' => 150,
            'estado' => 'PAGADA',
        ]);
        Pago::create([
            'id_venta' => $venta->id_venta,
            'monto' => 150,
            'metodo' => 'EFECTIVO',
            'estado' => 'CONFIRMADO',
        ]);

        $curso = $this->createCourse($directiva, 'Curso Recibo');
        $horario = $this->createSchedule($curso);
        $alumno = Alumno::create([
            'nombres' => 'Alumno Recibo',
            'ci' => '76543210',
            'telefono' => '70000002',
            'edad' => 22,
        ]);
        $inscripcion = Inscripcion::create([
            'id_alumno' => $alumno->id_alumno,
            'id_horario_curso' => $horario->id_horario_curso,
            'estado' => 'CONFIRMADA',
        ]);
        Pago::create([
            'id_inscripcion' => $inscripcion->id_inscripcion,
            'monto' => 100,
            'metodo' => 'QR',
            'estado' => 'CONFIRMADO',
        ]);

        $this->actingAs($directiva)
            ->get("/admin/ventas/{$venta->id_venta}/recibo")
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        $this->actingAs($directiva)
            ->get("/admin/inscripciones/{$inscripcion->id_inscripcion}/recibo")
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_no_se_puede_inscribir_en_un_curso_cerrado(): void
    {
        $directiva = $this->createDirectiva();
        $curso = $this->createCourse($directiva, 'Curso Cerrado');
        $curso->update(['estado' => 'CERRADO']);
        $horario = $this->createSchedule($curso);

        $this->from('/admin/alumnos/inscribir')
            ->actingAs($directiva)
            ->post('/admin/inscripciones', [
                'id_horario_curso' => $horario->id_horario_curso,
                'nombres' => 'Alumno Cerrado',
                'ci' => '1234567',
                'telefono' => '70000003',
                'edad' => 20,
                'metodo_pago' => 'EFECTIVO',
            ])
            ->assertRedirect('/admin/alumnos/inscribir')
            ->assertSessionHasErrors('error');

        $this->assertDatabaseMissing('inscripciones', [
            'id_horario_curso' => $horario->id_horario_curso,
        ]);
    }

    public function test_inscripcion_falla_si_paso_fecha_limite_y_pasa_si_se_fuerza(): void
    {
        $directiva = $this->createDirectiva();
        $curso = $this->createCourse($directiva, 'Curso Fecha Limite');
        $horario = HorarioCurso::create([
            'id_curso' => $curso->id_curso,
            'dia_semana' => 'Sabado',
            'hora_inicio' => '09:00',
            'hora_fin' => '12:00',
            'fecha_inicio' => now()->toDateString(),
            'fecha_fin' => now()->addMonth()->toDateString(),
            'cupo_maximo' => 10,
            'fecha_limite_inscripcion' => now()->subDay()->toDateString(),
        ]);

        $payload = [
            'id_horario_curso' => $horario->id_horario_curso,
            'nombres' => 'Alumno Tarde',
            'ci' => '12345678',
            'telefono' => '70000004',
            'edad' => 20,
            'metodo_pago' => 'EFECTIVO',
        ];

        $this->from('/admin/alumnos/inscribir')
            ->actingAs($directiva)
            ->post('/admin/inscripciones', $payload)
            ->assertRedirect('/admin/alumnos/inscribir')
            ->assertSessionHasErrors('error');
        $this->assertDatabaseMissing('inscripciones', ['id_horario_curso' => $horario->id_horario_curso]);

        $this->actingAs($directiva)
            ->post('/admin/inscripciones', $payload + ['forzar_inscripcion' => '1'])
            ->assertRedirect('/admin/alumnos');
        $this->assertDatabaseHas('inscripciones', ['id_horario_curso' => $horario->id_horario_curso]);
    }

    public function test_recibo_pdf_de_inscripcion_devuelve_200_y_pdf(): void
    {
        $directiva = $this->createDirectiva();
        $curso = $this->createCourse($directiva, 'Curso PDF');
        $horario = $this->createSchedule($curso);
        $alumno = Alumno::create([
            'nombres' => 'Alumno PDF',
            'ci' => '76543211',
            'telefono' => '70000005',
            'edad' => 22,
        ]);
        $inscripcion = Inscripcion::create([
            'id_alumno' => $alumno->id_alumno,
            'id_horario_curso' => $horario->id_horario_curso,
            'estado' => 'CONFIRMADA',
        ]);
        Pago::create([
            'id_inscripcion' => $inscripcion->id_inscripcion,
            'monto' => 100,
            'metodo' => 'EFECTIVO',
            'estado' => 'CONFIRMADO',
        ]);

        $this->actingAs($directiva)
            ->get("/admin/inscripciones/{$inscripcion->id_inscripcion}/recibo")
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_resumenes_pdf_de_feria_y_curso_devuelven_200_y_pdf(): void
    {
        $directiva = $this->createDirectiva();
        $curso = $this->createCourse($directiva, 'Curso Resumen PDF');
        $this->createSchedule($curso);

        $feria = \App\Models\Feria::create([
            'nombre' => 'Feria PDF',
            'fecha' => now()->toDateString(),
            'lugar' => 'Camiri',
        ]);

        $this->actingAs($directiva)
            ->get("/admin/ferias/{$feria->id_feria}/resumen-pdf")
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        $this->actingAs($directiva)
            ->get("/admin/cursos/{$curso->id_curso}/resumen-pdf")
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_liquidacion_socio_pdf_contiene_producto_y_curso(): void
    {
        $directiva = $this->createDirectiva();
        $rolSocio = \App\Models\Rol::create(['nombre' => 'Socio/Instructor']);
        $socioUser = Usuario::create([
            'nombre' => 'Socio Liquidacion',
            'correo' => 'socio.liq@gmail.com',
            'contrasena_hash' => \Illuminate\Support\Facades\Hash::make('password'),
            'activo' => true,
        ]);
        $socioUser->roles()->attach($rolSocio->id_rol);
        $socio = \App\Models\Socio::create([
            'id_usuario' => $socioUser->id_usuario,
            'ci' => '8899001',
            'telefono' => '70000001',
            'direccion' => 'Camiri',
            'fecha_inscripcion' => now()->toDateString(),
            'estado' => 'ACTIVO',
        ]);

        $categoria = \App\Models\Categoria::create(['nombre' => 'Artesania', 'activa' => true]);
        $producto = \App\Models\Producto::create([
            'id_categoria' => $categoria->id_categoria,
            'id_usuario_socio' => $socioUser->id_usuario,
            'nombre' => 'Mate Tallado',
            'precio' => 50,
            'precio_venta' => 50,
            'stock_actual' => 10,
            'stock_minimo' => 1,
            'activo' => true,
        ]);
        $venta = \App\Models\Venta::create([
            'id_usuario_directiva' => $directiva->id_usuario,
            'total' => 50,
            'estado' => 'PAGADA',
        ]);
        \App\Models\DetalleVenta::create([
            'id_venta' => $venta->id_venta,
            'id_producto' => $producto->id_producto,
            'cantidad' => 1,
            'precio_unitario' => 50,
            'subtotal' => 50,
        ]);

        $curso = $this->createCourse($socioUser, 'Curso Liquidacion');
        $horario = $this->createSchedule($curso);
        $alumno = Alumno::create(['nombres' => 'Alumno Liq', 'ci' => '7788990', 'telefono' => '70000009', 'edad' => 20]);
        $inscripcion = Inscripcion::create([
            'id_alumno' => $alumno->id_alumno,
            'id_horario_curso' => $horario->id_horario_curso,
            'estado' => 'CONFIRMADA',
        ]);
        Pago::create([
            'id_inscripcion' => $inscripcion->id_inscripcion,
            'monto' => 100,
            'metodo' => 'EFECTIVO',
            'estado' => 'CONFIRMADO',
        ]);

        $pagoSocio = \App\Models\PagoSocio::create([
            'id_usuario_socio' => $socioUser->id_usuario,
            'periodo_inicio' => now()->startOfMonth(),
            'periodo_fin' => now(),
            'monto_bruto' => 150,
            'comision' => 22.5,
            'monto_neto' => 127.5,
            'origen' => 'MIXTO',
            'monto_bruto_ventas' => 50,
            'comision_ventas' => 2.5,
            'monto_bruto_cursos' => 100,
            'comision_cursos' => 20,
            'metodo' => 'EFECTIVO',
            'estado' => 'PAGADA',
        ]);

        $response = $this->actingAs($directiva)->get("/admin/pagos-socios/{$pagoSocio->id_pago_socio}/recibo");
        $response->assertOk()->assertHeader('Content-Type', 'application/pdf');

        $view = $this->view('pdf.liquidacion_socio', [
            'pago' => $pagoSocio->fresh('socio.socio'),
            'socio' => $socioUser,
            'ci' => '8899001',
            'periodo' => now()->startOfMonth()->format('d/m/Y').' - '.now()->format('d/m/Y'),
            'detalleVentas' => [['producto' => 'Mate Tallado', 'cantidad' => 1, 'bruto' => 50.0, 'comision' => 2.5, 'neto' => 47.5]],
            'detalleCursos' => [['curso' => 'Curso Liquidacion', 'bruto' => 100.0, 'comision' => 20.0, 'neto' => 80.0]],
            'totalBrutoVentas' => 50.0, 'totalComisionVentas' => 2.5, 'totalNetoVentas' => 47.5,
            'totalBrutoCursos' => 100.0, 'totalComisionCursos' => 20.0, 'totalNetoCursos' => 80.0,
            'totalComisiones' => 22.5,
        ]);
        $view->assertSee('Mate Tallado');
        $view->assertSee('Curso Liquidacion');
    }

    public function test_resumen_curso_pdf_contiene_grupo_y_alumno_por_grupo(): void
    {
        $directiva = $this->createDirectiva();
        $curso = $this->createCourse($directiva, 'Curso Detallado');
        $horario = $this->createSchedule($curso);
        $alumno = Alumno::create(['nombres' => 'Alumno Grupo', 'ci' => '1234567', 'telefono' => '70000010', 'edad' => 20]);
        $ins = Inscripcion::create(['id_alumno' => $alumno->id_alumno, 'id_horario_curso' => $horario->id_horario_curso, 'estado' => 'CONFIRMADA']);
        Pago::create(['id_inscripcion' => $ins->id_inscripcion, 'monto' => 50, 'metodo' => 'EFECTIVO', 'estado' => 'CONFIRMADO']);

        $response = $this->actingAs($directiva)->get("/admin/cursos/{$curso->id_curso}/resumen-pdf");
        $response->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $controller = app(\App\Http\Controllers\Web\CursoController::class);
        $data = \Closure::bind(fn ($id) => $this->resumenData($id), $controller, $controller)($curso->id_curso);
        $html = view('pdf.resumen_curso', $data)->render();
        $this->assertStringContainsString('Grupo:', $html);
        $this->assertStringContainsString('Sabado', $html);
        $this->assertStringContainsString('Alumno Grupo', $html);
    }

    public function test_historial_alumno_muestra_recibo_y_recibo_combinado_devuelve_pdf(): void
    {
        $directiva = $this->createDirectiva();
        $curso1 = $this->createCourse($directiva, 'Curso Uno');
        $curso2 = $this->createCourse($directiva, 'Curso Dos');
        $h1 = $this->createSchedule($curso1);
        $h2 = HorarioCurso::create(['id_curso' => $curso2->id_curso, 'dia_semana' => 'Domingo', 'hora_inicio' => '14:00', 'hora_fin' => '17:00', 'fecha_inicio' => now()->toDateString(), 'fecha_fin' => now()->addMonth()->toDateString(), 'cupo_maximo' => 10]);
        $alumno = Alumno::create(['nombres' => 'Alumno Combo', 'ci' => '7654321', 'telefono' => '70000011', 'edad' => 21]);
        $i1 = Inscripcion::create(['id_alumno' => $alumno->id_alumno, 'id_horario_curso' => $h1->id_horario_curso, 'estado' => 'CONFIRMADA']);
        $i2 = Inscripcion::create(['id_alumno' => $alumno->id_alumno, 'id_horario_curso' => $h2->id_horario_curso, 'estado' => 'CONFIRMADA']);
        Pago::create(['id_inscripcion' => $i1->id_inscripcion, 'monto' => 100, 'metodo' => 'EFECTIVO', 'estado' => 'CONFIRMADO']);
        Pago::create(['id_inscripcion' => $i2->id_inscripcion, 'monto' => 100, 'metodo' => 'QR', 'estado' => 'CONFIRMADO']);

        $this->actingAs($directiva)->get("/admin/alumnos/{$alumno->id_alumno}/historial")
            ->assertOk()->assertSee('Descargar Recibo')->assertSee("/admin/alumnos/{$alumno->id_alumno}/recibo");

        $response = $this->actingAs($directiva)->get("/admin/alumnos/{$alumno->id_alumno}/recibo?inscripciones[]={$i1->id_inscripcion}&inscripciones[]={$i2->id_inscripcion}");
        $response->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $html = view('pdf.recibo_alumno', [
            'alumno' => $alumno,
            'items' => collect([
                ['curso' => 'Curso Uno', 'grupo' => 'Sabado 09:00-12:00', 'fecha_inscripcion' => now(), 'costo' => 100, 'pagado' => 100, 'saldo' => 0, 'metodos' => 'EFECTIVO', 'estado' => 'CONFIRMADA'],
                ['curso' => 'Curso Dos', 'grupo' => 'Domingo 14:00-17:00', 'fecha_inscripcion' => now(), 'costo' => 100, 'pagado' => 100, 'saldo' => 0, 'metodos' => 'QR', 'estado' => 'CONFIRMADA'],
            ]),
            'totalPagado' => 200, 'totalSaldo' => 0, 'fechaEmision' => now(),
        ])->render();
        $this->assertStringContainsString('Curso Uno', $html);
        $this->assertStringContainsString('Curso Dos', $html);
    }

    private function createDirectiva(): Usuario
    {
        $rol = Rol::create(['nombre' => 'Directiva']);
        $usuario = Usuario::create([
            'nombre' => 'Directiva Prueba',
            'correo' => 'directiva.pdf@gmail.com',
            'contrasena_hash' => Hash::make('password'),
            'activo' => true,
        ]);
        $usuario->roles()->attach($rol->id_rol);

        return $usuario;
    }

    private function createCourse(Usuario $instructor, string $nombre): Curso
    {
        return Curso::create([
            'id_usuario_instructor' => $instructor->id_usuario,
            'nombre' => $nombre,
            'costo' => 100,
            'estado' => 'ABIERTO',
        ]);
    }

    private function createSchedule(Curso $curso): HorarioCurso
    {
        return HorarioCurso::create([
            'id_curso' => $curso->id_curso,
            'dia_semana' => 'Sabado',
            'hora_inicio' => '09:00',
            'hora_fin' => '12:00',
            'fecha_inicio' => now()->toDateString(),
            'fecha_fin' => now()->addMonth()->toDateString(),
            'cupo_maximo' => 10,
        ]);
    }
}
