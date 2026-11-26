<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Feria;
use App\Models\Socio;
use App\Notifications\FeriaSolicitudResuelta;
use App\Support\InsensitiveSearch;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class FeriaController extends Controller
{
    public function index(Request $request) {
        $query = Feria::query();

        if ($request->filled('buscar')) {
            $query->where(function($q) use ($request) {
                $q->where(function ($q) use ($request) {
                    InsensitiveSearch::whereContains($q, 'nombre', $request->buscar);
                })->orWhere(function ($q) use ($request) {
                    InsensitiveSearch::whereContains($q, 'lugar', $request->buscar);
                });
            });
        }

        if ($request->filled('fecha')) {
            $query->whereDate('fecha', $request->fecha);
        }

        $filtro = $request->input('filtro', 'todas');
        $hoy = now()->toDateString();
        if ($filtro === 'activas') {
            $query->where(function ($q) use ($hoy) {
                $q->where(function ($q) use ($hoy) {
                    $q->whereNotNull('fecha_fin')->where('fecha_fin', '>=', $hoy);
                })->orWhere(function ($q) use ($hoy) {
                    $q->whereNull('fecha_fin')->where(function ($q) use ($hoy) {
                        $q->whereNull('fecha')->orWhere('fecha', '>=', $hoy);
                    });
                });
            });
        } elseif ($filtro === 'terminadas') {
            $query->where(function ($q) use ($hoy) {
                $q->where(function ($q) use ($hoy) {
                    $q->whereNotNull('fecha_fin')->where('fecha_fin', '<', $hoy);
                })->orWhere(function ($q) use ($hoy) {
                    $q->whereNull('fecha_fin')->where('fecha', '<', $hoy);
                });
            });
        }

        $user = $request->user();
        $esGestion = $user && $user->hasRole('Directiva');
        $soloMios = $request->boolean('mis') && $user && $user->hasRole('Socio/Instructor');
        $esSocioContexto = $user && $user->hasRole('Socio/Instructor') && (! $esGestion || $soloMios);
        $query->withCount('ventas');
        if ($user && $user->hasRole('Socio/Instructor') && $user->socio) {
            $query->with(['socios' => fn ($q) => $q->where('socios.id_socio', $user->socio->id_socio)]);
        }
        if ($esSocioContexto) {
            $query->where(function ($q) use ($hoy) {
                $q->where(function ($q) use ($hoy) {
                    $q->whereNotNull('fecha_fin')->where('fecha_fin', '>=', $hoy);
                })->orWhere(function ($q) use ($hoy) {
                    $q->whereNull('fecha_fin')->where(function ($q) use ($hoy) {
                        $q->whereNull('fecha')->orWhere('fecha', '>=', $hoy);
                    });
                });
            });
        }

        $orden = $request->input('orden', 'recientes');
        if ($orden === 'antiguos') {
            $query->orderBy('created_at', 'asc');
        } elseif ($orden === 'nombre_asc') {
            $query->orderBy('nombre', 'asc');
        } else {
            $query->orderByDesc('created_at');
        }

        $ferias = $query->paginate(15)->withQueryString();

        return view('admin.ferias.index', compact('ferias', 'filtro', 'orden'));
    }

    public function create() {
        return view('admin.ferias.create');
    }

    public function store(Request $request) {
        $request->validate([
            'nombre' => ['required', 'string', 'max:150', 'regex:/^[\pL\s\-]+$/u'],
            'descripcion' => 'nullable|string',
            'fecha' => 'required|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha',
            'fecha_limite_confirmacion' => 'nullable|date',
            'lugar' => 'required|string|max:255',
            'imagen_url' => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['nombre', 'descripcion', 'fecha', 'fecha_fin', 'fecha_limite_confirmacion', 'lugar']);

        if ($request->hasFile('imagen_url')) {
            $data['imagen_url'] = $request->file('imagen_url')->store('ferias', 'public');
        }

        Feria::create($data);
        return redirect('/admin/ferias')->with('success', 'Feria registrada correctamente.');
    }

    public function edit($id) {
        $feria = Feria::findOrFail($id);
        return view('admin.ferias.edit', compact('feria'));
    }

    public function update(Request $request, $id) {
        $request->validate([
            'nombre' => ['required', 'string', 'max:150', 'regex:/^[\pL\s\-]+$/u'],
            'descripcion' => 'nullable|string',
            'fecha' => 'required|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha',
            'fecha_limite_confirmacion' => 'nullable|date',
            'lugar' => 'required|string|max:255',
            'imagen_url' => 'nullable|image|max:2048',
        ]);

        $feria = Feria::findOrFail($id);
        $data = $request->only(['nombre', 'descripcion', 'fecha', 'fecha_fin', 'fecha_limite_confirmacion', 'lugar']);

        if ($request->hasFile('imagen_url')) {
            if ($feria->imagen_url) {
                Storage::disk('public')->delete($feria->imagen_url);
            }
            $data['imagen_url'] = $request->file('imagen_url')->store('ferias', 'public');
        }

        $feria->update($data);

        return redirect('/admin/ferias')->with('success', 'Feria actualizada correctamente.');
    }

    public function participantes($id_feria, Request $request)
    {
        $feria = Feria::with(['socios.usuario'])->findOrFail($id_feria);
        $q = trim((string) $request->input('q'));
        $sociosDisponibles = collect();
        if ($q !== '') {
            $asignados = $feria->socios->pluck('id_socio')->all();
            $sociosDisponibles = Socio::with('usuario')
                ->whereNotIn('id_socio', $asignados)
                ->where(function ($query) use ($q) {
                    $query->whereHas('usuario', fn ($u) => InsensitiveSearch::whereContains($u, 'nombre', $q))
                        ->orWhere(fn ($s) => InsensitiveSearch::whereContains($s, 'ci', $q));
                })
                ->get()
                ->sortBy(fn ($s) => $s->usuario->nombre ?? '')
                ->values();
        }

        return view('admin.ferias.participantes', compact('feria', 'sociosDisponibles', 'q'));
    }

    public function agregarParticipante(Request $request, $id_feria)
    {
        $request->validate([
            'id_socio' => ['required', 'uuid', Rule::exists('socios', 'id_socio')->whereNull('deleted_at')],
        ]);
        $feria = Feria::findOrFail($id_feria);
        $feria->socios()->syncWithoutDetaching([$request->id_socio => ['estado' => 'CONFIRMADO']]);

        return redirect("/admin/ferias/{$id_feria}/participantes")->with('success', 'Socio asignado correctamente.');
    }

    public function actualizarEstadoParticipante(Request $request, $id_feria, $id_socio)
    {
        $request->validate([
            'estado' => 'required|in:CONFIRMADO,PENDIENTE,RECHAZADO',
            'forzar_confirmacion' => 'nullable|boolean',
        ]);
        $feria = Feria::findOrFail($id_feria);
        if (! $feria->socios()->where('socios.id_socio', $id_socio)->exists()) {
            abort(404);
        }

        if ($request->estado === 'CONFIRMADO'
            && $feria->fecha_limite_confirmacion
            && now()->startOfDay()->gt(\Carbon\Carbon::parse($feria->fecha_limite_confirmacion)->startOfDay())
            && ! $request->boolean('forzar_confirmacion')) {
            return back()->with('error', 'El plazo para confirmar participantes ha vencido. Use "Forzar aprobación" si desea confirmar igualmente.');
        }

        $feria->socios()->updateExistingPivot($id_socio, ['estado' => $request->estado]);

        if (in_array($request->estado, ['CONFIRMADO', 'RECHAZADO'], true)) {
            $socio = Socio::with('usuario')->find($id_socio);
            $usuario = $socio?->usuario;
            if ($usuario && $usuario->activo) {
                $usuario->notify(new FeriaSolicitudResuelta($feria, $request->estado));
            }
        }

        return back()->with('success', 'Estado actualizado.');
    }

    public function destroy($id) {
        $feria = Feria::findOrFail($id);

        if ($feria->estado === 'TERMINADO') {
            return redirect('/admin/ferias')->with('error', 'No se puede eliminar una feria terminada.');
        }

        if ($feria->ventas()->exists()) {
            return redirect('/admin/ferias')->with('error', 'No se puede eliminar la feria porque tiene ventas registradas.');
        }

        $feria->socios()->detach();
        $feria->delete();
        return redirect('/admin/ferias')->with('success', 'Feria eliminada correctamente.');
    }

    public function resumen($id_feria)
    {
        $feria = Feria::with(['socios.usuario'])->findOrFail($id_feria);
        $participantes = $feria->socios;
        $total = $participantes->count();
        $confirmados = $participantes->where('pivot.estado', 'CONFIRMADO')->count();
        $pendientes = $participantes->where('pivot.estado', 'PENDIENTE')->count();
        $rechazados = $participantes->where('pivot.estado', 'RECHAZADO')->count();

        return view('admin.ferias.resumen', compact('feria', 'participantes', 'total', 'confirmados', 'pendientes', 'rechazados'));
    }

    public function resumenPdf($id_feria)
    {
        $feria = Feria::with(['socios.usuario'])->findOrFail($id_feria);
        $participantes = $feria->socios;
        $total = $participantes->count();
        $confirmados = $participantes->where('pivot.estado', 'CONFIRMADO')->count();
        $pendientes = $participantes->where('pivot.estado', 'PENDIENTE')->count();
        $rechazados = $participantes->where('pivot.estado', 'RECHAZADO')->count();

        return Pdf::loadView('pdf.resumen_feria', compact('feria', 'participantes', 'total', 'confirmados', 'pendientes', 'rechazados'))
            ->setPaper('a4', 'portrait')
            ->download('resumen-feria-'.$feria->id_feria.'.pdf');
    }
}