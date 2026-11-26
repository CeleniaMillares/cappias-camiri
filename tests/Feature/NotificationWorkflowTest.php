<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\CuotaSocio;
use App\Models\Curso;
use App\Models\Feria;
use App\Models\HorarioCurso;
use App\Models\Inscripcion;
use App\Models\Pago;
use App\Models\PagoSocio;
use App\Models\Parametro;
use App\Models\Producto;
use App\Models\Rol;
use App\Models\Socio;
use App\Models\Usuario;
use App\Models\Venta;
use App\Notifications\FeriaSolicitudResuelta;
use App\Notifications\LiquidacionRegistrada;
use App\Notifications\MensualidadPendiente;
use App\Notifications\PagoPendienteConfirmacion;
use App\Notifications\SocioSolicitoFeria;
use App\Notifications\StockBajoProducto;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class NotificationWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Rol::create(['nombre' => 'Administrador']);
        Rol::create(['nombre' => 'Directiva']);
        Rol::create(['nombre' => 'Socio/Instructor']);
        Parametro::create(['clave' => 'comision_venta', 'valor' => '5']);
        Parametro::create(['clave' => 'comision_curso', 'valor' => '20']);
        Parametro::create(['clave' => 'monto_mensualidad', 'valor' => '50']);
        Parametro::create(['clave' => 'monto_inscripcion', 'valor' => '100']);
    }

    private function createUser(string $nombre, string $rol): Usuario
    {
        $user = Usuario::create([
            'nombre' => $nombre,
            'correo' => strtolower(str_replace(' ', '.', $nombre)).'@gmail.com',
            'contrasena_hash' => bcrypt('password'),
            'activo' => true,
        ]);
        $user->roles()->attach(Rol::where('nombre', $rol)->first()->id_rol);
        return $user;
    }

    public function test_solicitud_feria_notifica_directiva(): void
    {
        Notification::fake();
        $directiva = $this->createUser('Directiva Uno', 'Directiva');
        $socioUser = $this->createUser('Socio Uno', 'Socio/Instructor');
        $socio = Socio::create(['id_usuario' => $socioUser->id_usuario, 'ci' => '1111111', 'telefono' => '70000001', 'fecha_inscripcion' => now()->toDateString(), 'estado' => 'ACTIVO']);
        $feria = Feria::create(['nombre' => 'Feria Test', 'fecha' => now()->addDays(5)->toDateString(), 'lugar' => 'Plaza', 'fecha_limite_confirmacion' => now()->addDays(2)->toDateString()]);

        $this->actingAs($socioUser)->post("/perfil/socio/feria/{$feria->id_feria}")->assertRedirect();

        Notification::assertSentTo($directiva, SocioSolicitoFeria::class, function ($n) use ($feria) {
            return ($n->feria->id_feria ?? null) === $feria->id_feria;
        });
    }

    public function test_resolucion_feria_notifica_socio(): void
    {
        Notification::fake();
        $directiva = $this->createUser('Directiva Dos', 'Directiva');
        $socioUser = $this->createUser('Socio Dos', 'Socio/Instructor');
        $socio = Socio::create(['id_usuario' => $socioUser->id_usuario, 'ci' => '2222222', 'telefono' => '70000002', 'fecha_inscripcion' => now()->toDateString(), 'estado' => 'ACTIVO']);
        $feria = Feria::create(['nombre' => 'Feria Dos', 'fecha' => now()->addDays(5)->toDateString(), 'lugar' => 'Plaza']);
        $feria->socios()->attach($socio->id_socio, ['estado' => 'PENDIENTE']);

        $this->actingAs($directiva)->put("/admin/ferias/{$feria->id_feria}/participantes/{$socio->id_socio}", [
            'estado' => 'CONFIRMADO',
        ])->assertRedirect();

        Notification::assertSentTo($socioUser, FeriaSolicitudResuelta::class, fn ($n) => $n->estado === 'CONFIRMADO');
    }

    public function test_venta_confirmada_con_stock_bajo_notifica_directiva(): void
    {
        Notification::fake();
        $directiva = $this->createUser('Directiva Tres', 'Directiva');
        $socioUser = $this->createUser('Socio Tres', 'Socio/Instructor');
        $categoria = Categoria::create(['nombre' => 'Cat Notif', 'descripcion' => 'Test']);
        $producto = Producto::create(['id_categoria' => $categoria->id_categoria, 'id_usuario_socio' => $socioUser->id_usuario, 'nombre' => 'Prod', 'precio' => 10, 'stock_actual' => 2, 'stock_minimo' => 2, 'activo' => true]);

        $this->actingAs($directiva)->post('/admin/ventas', [
            'metodo_pago' => 'EFECTIVO',
            'productos' => [['id_producto' => $producto->id_producto, 'cantidad' => 1]],
        ])->assertRedirect('/admin/ventas');

        Notification::assertSentTo($directiva, StockBajoProducto::class);
    }

    public function test_venta_pendiente_notifica_directiva(): void
    {
        Notification::fake();
        $directiva = $this->createUser('Directiva Cuatro', 'Directiva');
        $socioUser = $this->createUser('Socio Cuatro', 'Socio/Instructor');
        $categoria = Categoria::create(['nombre' => 'Cat Notif2', 'descripcion' => 'Test']);
        $producto = Producto::create(['id_categoria' => $categoria->id_categoria, 'id_usuario_socio' => $socioUser->id_usuario, 'nombre' => 'Prod2', 'precio' => 10, 'stock_actual' => 10, 'stock_minimo' => 1, 'activo' => true]);

        $this->actingAs($directiva)->post('/admin/ventas', [
            'metodo_pago' => 'QR',
            'confirmar_qr' => false,
            'productos' => [['id_producto' => $producto->id_producto, 'cantidad' => 1]],
        ])->assertRedirect('/admin/ventas');

        Notification::assertSentTo($directiva, PagoPendienteConfirmacion::class, fn ($n) => $n->origen === 'venta');
    }

    public function test_liquidacion_registrada_notifica_socio(): void
    {
        Notification::fake();
        $directiva = $this->createUser('Directiva Cinco', 'Directiva');
        $socioUser = $this->createUser('Socio Cinco', 'Socio/Instructor');
        $categoria = Categoria::create(['nombre' => 'Cat Notif3', 'descripcion' => 'Test']);
        $producto = Producto::create(['id_categoria' => $categoria->id_categoria, 'id_usuario_socio' => $socioUser->id_usuario, 'nombre' => 'Prod3', 'precio' => 100, 'stock_actual' => 10, 'stock_minimo' => 1, 'activo' => true]);
        $venta = Venta::create(['id_usuario_directiva' => $directiva->id_usuario, 'total' => 100, 'estado' => 'PAGADA', 'comision_calculada' => true, 'comision_cappias' => 5]);
        $venta->detalles()->create(['id_producto' => $producto->id_producto, 'cantidad' => 1, 'precio_unitario' => 100, 'subtotal' => 100]);

        $this->actingAs($directiva)->post("/admin/pagos-socios/crear/{$socioUser->id_usuario}", [
            'monto_pagar' => 95,
            'metodo' => 'EFECTIVO',
        ])->assertRedirect('/admin/pagos-socios');

        Notification::assertSentTo($socioUser, LiquidacionRegistrada::class);
    }

    public function test_comando_mensualidad_pendiente_notifica_socio(): void
    {
        Notification::fake();
        $socioUser = $this->createUser('Socio Seis', 'Socio/Instructor');
        Socio::create(['id_usuario' => $socioUser->id_usuario, 'ci' => '3333333', 'telefono' => '70000003', 'fecha_inscripcion' => now()->subMonths(2)->toDateString(), 'estado' => 'ACTIVO']);

        Artisan::call('socios:notificar-mensualidades');

        Notification::assertSentTo($socioUser, MensualidadPendiente::class);
    }
}
