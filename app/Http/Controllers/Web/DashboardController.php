<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Venta;
use App\Models\Inscripcion;
use App\Models\Producto;
use App\Models\CuotaSocio;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index() {
        /** @var \App\Models\Usuario $user */
        $user = Auth::user();
        $canAdmin = $user->hasRole('Administrador');
        $canDirectiva = $user->hasRole('Directiva');
        $canSocioInstructor = $user->hasRole('Socio/Instructor');

        $data = compact('canAdmin', 'canDirectiva', 'canSocioInstructor');

        if ($canAdmin) {
            $data['totalUsuarios'] = \App\Models\Usuario::count();
            $data['totalAuditorias'] = \App\Models\Auditoria::count();
            $data['ultimasAcciones'] = \App\Models\Auditoria::with('usuario:id_usuario,nombre')->orderBy('created_at', 'desc')->take(5)->get(['id_auditoria','id_usuario','accion','entidad','created_at']);
        }

        if ($canDirectiva || $canAdmin) {
            $estadosVentaPagada = ['PAGADA', 'LIQUIDADA'];
            $data['totalVentasGlobales'] = Venta::whereIn('estado', $estadosVentaPagada)->sum('total');
            $data['totalCursosActivos'] = \App\Models\Curso::where('estado', 'ABIERTO')->count();
            $data['totalSocios'] = \App\Models\Socio::count();
            $data['ventasHoy'] = Venta::whereDate('created_at', today())->whereIn('estado', $estadosVentaPagada)->sum('total');
            $data['totalAlumnos'] = Inscripcion::distinct('id_alumno')->count('id_alumno');
            $data['productosBajoStock'] = Producto::whereColumn('stock_actual', '<=', 'stock_minimo')->where('activo', true)->get();
            $data['ultimasVentas'] = Venta::with('directiva')->whereIn('estado', $estadosVentaPagada)->orderBy('created_at', 'desc')->take(5)->get();
            $comisionVentas = Venta::whereIn('estado', $estadosVentaPagada)->sum('comision_cappias');
            $comisionCursos = Inscripcion::where('estado', 'CONFIRMADA')->sum('comision_cappias');
            $totalMembresias = CuotaSocio::where('estado', 'CONFIRMADO')->sum('monto');
            $data['ventasMes'] = Venta::whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])->whereIn('estado', $estadosVentaPagada)->sum('total');
            $data['ingresosCappias'] = $comisionVentas + $comisionCursos + $totalMembresias;
            $data['inscripcionesActivas'] = Inscripcion::where('estado', 'CONFIRMADA')->count();
        }

        if ($canSocioInstructor) {
            $data['misProductos'] = $user->productosComoSocio()->select('id_producto','nombre','precio','stock_actual','stock_minimo','activo')->get();
            $data['misVentasRecientes'] = \App\Models\DetalleVenta::whereHas('producto', function($q) use ($user) {
                $q->where('id_usuario_socio', $user->id_usuario);
            })->with('producto:id_producto,nombre', 'venta:id_venta,total,estado,created_at')->latest()->take(10)->get();
            $data['misVentas'] = \App\Models\DetalleVenta::whereHas('producto', function($q) use ($user) {
                $q->where('id_usuario_socio', $user->id_usuario);
            })->sum('subtotal');
            $data['misCursos'] = $user->cursosComoInstructor()->count();
            $data['misPagos'] = \App\Models\PagoSocio::where('id_usuario_socio', $user->id_usuario)->where('estado', 'PAGADA')->sum('monto_neto');
        }

        return view('admin.dashboard', $data);
    }
}