<?php

namespace Tests\Feature;

use App\Models\Inscripcion;
use App\Models\Pago;
use App\Models\Usuario;
use App\Models\Venta;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CoreSeedersTest extends TestCase
{
    use RefreshDatabase;

    public function test_core_seeders_can_be_run_more_than_once(): void
    {
        $this->seed();
        $this->seed();

        $this->assertDatabaseCount('roles', 4);
        $this->assertDatabaseCount('usuarios', 17);
        $this->assertDatabaseCount('socios', 15);
        $this->assertDatabaseCount('categorias', 6);
        $this->assertDatabaseCount('parametros', 10);
        $this->assertDatabaseCount('productos', 40);
        $this->assertDatabaseCount('ferias', 4);
        $this->assertDatabaseCount('cursos', 5);
        $this->assertDatabaseCount('horario_cursos', 10);
        $this->assertDatabaseCount('alumnos', 20);
        $this->assertDatabaseCount('inscripciones', 20);
        $this->assertDatabaseCount('ventas', 20);
        $this->assertDatabaseCount('pagos', 41);

        $this->assertSame(15, Venta::where('estado', 'PAGADA')->count());
        $this->assertSame(5, Venta::where('estado', 'PENDIENTE_PAGO')->count());
        $this->assertSame(10, Inscripcion::where('estado', 'CONFIRMADA')->count());
        $this->assertSame(10, Inscripcion::where('estado', 'PENDIENTE_PAGO')->count());
        $this->assertSame(15, Usuario::whereHas('roles', fn ($query) => $query->where('nombre', 'Socio/Instructor'))->count());
        $this->assertSame(5, Pago::whereNotNull('id_venta')
            ->where('metodo', 'QR')
            ->where('estado', 'PENDIENTE')
            ->count());
        $this->assertSame(2, Venta::where('estado', 'PAGADA')
            ->whereHas('pagos', fn ($query) => $query->where('metodo', 'QR'))
            ->whereDoesntHave('pagos', fn ($query) => $query->where('metodo', 'EFECTIVO'))
            ->count());
        $this->assertSame(1, Venta::where('estado', 'PAGADA')
            ->whereHas('pagos', fn ($query) => $query->where('metodo', 'QR'))
            ->whereHas('pagos', fn ($query) => $query->where('metodo', 'EFECTIVO'))
            ->count());

        $fechaInicial = Carbon::parse(Venta::min('created_at'));
        $fechaFinal = Carbon::parse(Venta::max('created_at'));
        $this->assertSame(89, (int) $fechaInicial->diffInDays($fechaFinal));

        Venta::where('estado', 'PAGADA')->each(function (Venta $venta): void {
            $this->assertTrue($venta->comision_calculada);
            $this->assertEquals(round((float) $venta->total * 0.05, 2), (float) $venta->comision_cappias);
        });

        Inscripcion::where('estado', 'CONFIRMADA')->with('horarioCurso.curso')->each(
            function (Inscripcion $inscripcion): void {
                $this->assertTrue($inscripcion->comision_calculada);
                $costo = (float) $inscripcion->horarioCurso->curso->costo;
                $this->assertEquals(round($costo * 0.20, 2), (float) $inscripcion->comision_cappias);
            }
        );
    }
}
