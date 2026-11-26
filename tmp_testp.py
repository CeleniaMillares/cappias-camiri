from pathlib import Path
p=Path(r"tests\Feature\ProductoDeactivationTest.php")
p.write_text(r"""<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Rol;
use App\Models\Socio;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ProductoDeactivationTest extends TestCase
{
    use RefreshDatabase;

    public function test_producto_desactivado_no_se_lista_en_venta_y_no_se_puede_vender(): void
    {
        $rolAdmin = Rol::create(['nombre' => 'Administrador', 'descripcion' => 'Admin']);
        $rolDirectiva = Rol::create(['nombre' => 'Directiva', 'descripcion' => 'Directiva']);
        $rolSocio = Rol::create(['nombre' => 'Socio/Instructor', 'descripcion' => 'Socio']);

        $directiva = Usuario::create(['nombre' => 'Dir', 'correo' => 'dir@test.test', 'contrasena_hash' => bcrypt('password'), 'activo' => true]);
        $directiva->roles()->attach($rolDirectiva->id_rol);

        $socioUser = Usuario::create(['nombre' => 'Socio', 'correo' => 'socio@test.test', 'contrasena_hash' => bcrypt('password'), 'activo' => true]);
        $socioUser->roles()->attach($rolSocio->id_rol);
        Socio::create(['id_usuario' => $socioUser->id_usuario, 'ci' => '1234567', 'telefono' => '70000000', 'direccion' => 'X', 'fecha_inscripcion' => now()->toDateString(), 'estado' => 'ACTIVO']);

        $categoria = Categoria::create(['nombre' => 'Test', 'descripcion' => 'T', 'activo' => true]);
        $producto = Producto::create([
            'id_categoria' => $categoria->id_categoria,
            'id_usuario_socio' => $socioUser->id_usuario,
            'nombre' => 'Producto Test',
            'descripcion' => 'Desc',
            'precio' => 10.00,
            'stock_actual' => 5,
            'stock_minimo' => 1,
            'activo' => true,
        ]);

        $this->actingAs($directiva)->delete('/admin/productos/'.$producto->id_producto)->assertRedirect('/admin/productos');
        $producto->refresh();
        $this->assertFalse((bool) $producto->activo);
        $this->assertDatabaseHas('productos', ['id_producto' => $producto->id_producto]); // no borrado físico

        $this->actingAs($directiva)->get('/admin/ventas/crear')
            ->assertOk()
            ->assertDontSee('Producto Test');

        $response = $this->actingAs($directiva)->post('/admin/ventas', [
            'metodo_pago' => 'EFECTIVO',
            'productos' => [
                ['id_producto' => $producto->id_producto, 'cantidad' => 1],
            ],
        ]);

        $response->assertSessionHasErrors('productos');
        $this->assertDatabaseCount('ventas', 0);
    }
}
""", encoding='utf-8', newline='\n')
print('ok')
