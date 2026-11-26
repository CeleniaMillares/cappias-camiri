<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Curso;
use App\Models\Feria;
use App\Models\Producto;

class PublicController extends Controller
{
    public function home()
    {
        $productos = Producto::with('socio')
            ->where('activo', true)
            ->where('stock_actual', '>', 0)
            ->latest()
            ->take(4)
            ->get();

        return view('welcome', compact('productos'));
    }

    public function cursos() {
        $cursos = Curso::with([
            'instructor',
            'horarios' => fn ($query) => $query
                ->withCount('inscripciones')
                ->orderBy('created_at')
                ->orderBy('id_horario_curso'),
        ])
            ->where('estado', 'ABIERTO')
            ->orderBy('nombre')
            ->paginate(12)
            ->withQueryString();

        return view('publico.cursos', compact('cursos'));
    }

    public function productos() {
        $productos = Producto::with('categoria', 'socio')
            ->where('activo', true)
            ->where('stock_actual', '>', 0)
            ->orderBy('nombre')
            ->paginate(12)
            ->withQueryString();
        return view('publico.productos', compact('productos'));
    }

    public function ferias() {
        $hoy = now()->toDateString();
        $ferias = Feria::query()
            ->where(function ($q) use ($hoy) {
                $q->where(function ($q) use ($hoy) {
                    $q->whereNotNull('fecha_fin')->where('fecha_fin', '>=', $hoy);
                })->orWhere(function ($q) use ($hoy) {
                    $q->whereNull('fecha_fin')->where(function ($q) use ($hoy) {
                        $q->whereNull('fecha')->orWhere('fecha', '>=', $hoy);
                    });
                });
            })
            ->orderBy('fecha')
            ->paginate(9)
            ->withQueryString();

        return view('publico.ferias', compact('ferias'));
    }
}