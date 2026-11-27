<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Curso;
use App\Models\Usuario;
use App\Models\HorarioCurso;
use App\Models\Inscripcion;
use App\Models\Pago;
use App\Models\Parametro;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class CursoController extends Controller
{
    public function index(Request $request) {
        /** @var \App\Models\Usuario $user */
        $user = Auth::user();

        $buscar = $request->input('buscar');
        $estado = $request->input('estado', 'ACTIVO');

        $query = Curso::with(['instructor', 'horarios']);

        $esGestion = $user->hasRole('Directiva');
        $soloMios = $request->boolean('mis') && $user->hasRole('Socio/Instructor');
        if (($user->hasRole('Socio/Instructor') && ! $esGestion) || $soloMios) {
            $query->where('id_usuario_instructor', $user->id_usuario);
        }

        if ($buscar) {
            \App\Support\InsensitiveSearch::whereContains($query, 'nombre', $buscar);
        }

        if ($estado === 'ACTIVO') {
            $query->where('estado', 'ABIERTO');
        } elseif ($estado === 'CERRADO') {
            $query->where('estado', 'CERRADO');
        }

        $orden = $request->input('orden', 'recientes');
        if ($orden === 'antiguos') {
            $query->orderBy('created_at', 'asc');
        } elseif ($orden === 'nombre_asc') {
            $query->orderBy('nombre', 'asc');
        } else {
            $query->orderByDesc('created_at');
        }

        $cursos = $query->paginate(15)->withQueryString();

        return view('admin.cursos.index', compact('cursos', 'estado', 'buscar', 'orden'));
    }

    public function create() {
        $instructores = Usuario::whereHas('roles', fn($q) => $q->where('nombre', 'Socio/Instructor'))->get();
        $cupoMin = (int) (Parametro::where('clave', 'cupo_minimo')->value('valor') ?? 6);
        $cupoMax = (int) (Parametro::where('clave', 'cupo_maximo')->value('valor') ?? 15);
        $horariosFormulario = old('horarios', [[]]);

        return view('admin.cursos.create', compact('instructores', 'cupoMin', 'cupoMax', 'horariosFormulario'));
    }

    public function store(Request $request) {
        $cupoMin = (int) (Parametro::where('clave', 'cupo_minimo')->value('valor') ?? 6);
        $cupoMax = (int) (Parametro::where('clave', 'cupo_maximo')->value('valor') ?? 15);

        $validated = $request->validate([
            'id_usuario_instructor' => 'required|uuid|exists:usuarios,id_usuario',
            'nombre' => ['required', 'string', 'max:150', 'regex:/^[\pL\s\-]+$/u'],
            'descripcion' => 'nullable|string',
            'costo' => 'required|numeric|min:0.01',
            'imagen_url' => 'nullable|image|max:2048',
            'horarios' => 'required|array|min:1',
            'horarios.*.dia_semana' => 'required|string|max:100',
            'horarios.*.hora_inicio' => 'required|date_format:H:i',
            'horarios.*.hora_fin' => 'required|date_format:H:i',
            'horarios.*.fecha_inicio' => 'required|date_format:Y-m-d',
            'horarios.*.fecha_fin' => 'required|date_format:Y-m-d|after_or_equal:horarios.*.fecha_inicio',
            'horarios.*.fecha_limite_inscripcion' => 'nullable|date_format:Y-m-d',
            'horarios.*.cupo_maximo' => "required|integer|min:{$cupoMin}|max:{$cupoMax}",
        ]);

        $imagenPath = $request->file('imagen_url')?->store('cursos', 'public');
        if ($request->hasFile('imagen_url') && ! $imagenPath) {
            throw new \RuntimeException('No se pudo guardar la imagen del curso.');
        }

        try {
            return DB::transaction(function () use ($validated, $imagenPath) {
                $curso = Curso::create([
                    'id_usuario_instructor' => $validated['id_usuario_instructor'],
                    'nombre' => $validated['nombre'],
                    'descripcion' => $validated['descripcion'] ?? null,
                    'costo' => $validated['costo'],
                    'imagen_url' => $imagenPath,
                    'estado' => 'ABIERTO',
                ]);

                foreach ($validated['horarios'] as $horario) {
                    $curso->horarios()->create($horario);
                }

                return redirect('/admin/cursos')->with('success', 'Curso registrado exitosamente.');
            });
        } catch (Throwable $exception) {
            if ($imagenPath) {
                Storage::disk('public')->delete($imagenPath);
            }

            throw $exception;
        }
    }

    public function edit($id) {
        $curso = Curso::with(['horarios' => fn ($query) => $query
            ->orderBy('created_at')
            ->orderBy('id_horario_curso')])->findOrFail($id);
        $instructores = Usuario::whereHas('roles', fn($q) => $q->where('nombre', 'Socio/Instructor'))->get();
        $cupoMin = (int) (Parametro::where('clave', 'cupo_minimo')->value('valor') ?? 6);
        $cupoMax = (int) (Parametro::where('clave', 'cupo_maximo')->value('valor') ?? 15);
        $horariosGuardados = $curso->horarios->map(fn ($horario) => [
            'id_horario_curso' => $horario->id_horario_curso,
            'dia_semana' => $horario->dia_semana,
            'hora_inicio' => $horario->hora_inicio,
            'hora_fin' => $horario->hora_fin,
            'fecha_inicio' => $horario->fecha_inicio,
            'fecha_fin' => $horario->fecha_fin,
            'cupo_maximo' => $horario->cupo_maximo,
        ])->all();
        $horariosFormulario = old('horarios', $horariosGuardados ?: [[]]);

        return view('admin.cursos.edit', compact('curso', 'instructores', 'cupoMin', 'cupoMax', 'horariosFormulario'));
    }

    public function update(Request $request, $id) {
        $curso = Curso::findOrFail($id);
        $cupoMin = (int) (Parametro::where('clave', 'cupo_minimo')->value('valor') ?? 6);
        $cupoMax = (int) (Parametro::where('clave', 'cupo_maximo')->value('valor') ?? 15);

        $validated = $request->validate([
            'id_usuario_instructor' => 'required|exists:usuarios,id_usuario',
            'nombre' => ['required', 'string', 'max:150', 'regex:/^[\pL\s\-]+$/u'],
            'descripcion' => 'nullable|string',
            'costo' => 'required|numeric|min:0.01',
            'imagen_url' => 'nullable|image|max:2048',
            'horarios' => 'required|array|min:1',
            'horarios.*.id_horario_curso' => [
                'nullable',
                'uuid',
                Rule::exists('horario_cursos', 'id_horario_curso')
                    ->where('id_curso', $curso->id_curso),
            ],
            'horarios.*.dia_semana' => 'required|string|max:100',
            'horarios.*.hora_inicio' => 'required|date_format:H:i',
            'horarios.*.hora_fin' => 'required|date_format:H:i',
            'horarios.*.fecha_inicio' => 'required|date_format:Y-m-d',
            'horarios.*.fecha_fin' => 'required|date_format:Y-m-d|after_or_equal:horarios.*.fecha_inicio',
            'horarios.*.fecha_limite_inscripcion' => 'nullable|date_format:Y-m-d',
            'horarios.*.cupo_maximo' => "required|integer|min:{$cupoMin}|max:{$cupoMax}",
        ]);

        $imagenAnterior = $curso->imagen_url;
        $imagenPath = $request->file('imagen_url')?->store('cursos', 'public') ?? $imagenAnterior;
        if ($request->hasFile('imagen_url') && ! $imagenPath) {
            throw new \RuntimeException('No se pudo guardar la imagen del curso.');
        }

        try {
            $result = DB::transaction(function () use ($curso, $validated, $imagenPath) {
                $curso->update([
                    'id_usuario_instructor' => $validated['id_usuario_instructor'],
                    'nombre' => $validated['nombre'],
                    'descripcion' => $validated['descripcion'] ?? null,
                    'costo' => $validated['costo'],
                    'imagen_url' => $imagenPath,
                ]);

                foreach ($validated['horarios'] as $horarioData) {
                    $idHorario = $horarioData['id_horario_curso'] ?? null;
                    unset($horarioData['id_horario_curso']);

                    if ($idHorario) {
                        $horario = $curso->horarios()
                            ->whereKey($idHorario)
                            ->lockForUpdate()
                            ->firstOrFail();
                        $cantidadInscritos = $horario->inscripciones()->count();

                        if ($cantidadInscritos > $horarioData['cupo_maximo']) {
                            throw ValidationException::withMessages([
                                'horarios' => 'El cupo de un grupo no puede ser menor que la cantidad de alumnos ya inscritos.',
                            ]);
                        }

                        $horario->update($horarioData);
                    } else {
                        $curso->horarios()->create($horarioData);
                    }
                }

                return redirect('/admin/cursos')->with('success', 'Curso actualizado correctamente.');
            });
        } catch (Throwable $exception) {
            if ($imagenPath !== $imagenAnterior) {
                Storage::disk('public')->delete($imagenPath);
            }

            throw $exception;
        }

        if ($imagenPath !== $imagenAnterior && $imagenAnterior) {
            Storage::disk('public')->delete($imagenAnterior);
        }

        return $result;
    }

    private function resumenData($id): array
    {
        $curso = Curso::with(['instructor', 'horarios.inscripciones.alumno', 'horarios.inscripciones.pagos'])->findOrFail($id);
        $idHorarios = $curso->horarios->pluck('id_horario_curso');

        $inscripciones = Inscripcion::with(['alumno', 'pagos', 'horarioCurso'])
            ->whereIn('id_horario_curso', $idHorarios)
            ->get();

        $totalInscritos = $inscripciones->unique('id_alumno')->count();
        $totalRecaudado = (float) Pago::where('estado', 'CONFIRMADO')
            ->whereHas('inscripcion', fn ($query) => $query->whereIn('id_horario_curso', $idHorarios))
            ->sum('monto');
        $comisionCursoPorc = (float) (Parametro::where('clave', 'comision_curso')->value('valor')
            ?? Parametro::where('clave', 'comision_inscripcion')->value('valor')
            ?? 20);
        $comisionCappias = round($totalRecaudado * $comisionCursoPorc / 100, 2);
        $netoInstructor = round($totalRecaudado - $comisionCappias, 2);
        $netoInstructorPorc = round(100 - $comisionCursoPorc, 2);
        $inscritosPorHorario = $inscripciones->groupBy('id_horario_curso')->map(fn ($items) => $items->count());
        $inscripcionesPorHorario = $inscripciones->groupBy('id_horario_curso');

        return compact('curso', 'totalInscritos', 'totalRecaudado', 'comisionCappias', 'comisionCursoPorc', 'netoInstructorPorc', 'netoInstructor', 'inscritosPorHorario', 'inscripciones', 'inscripcionesPorHorario');
    }

    public function resumen($id) {
        return view('admin.cursos.resumen', $this->resumenData($id));
    }

    public function resumenPdf($id)
    {
        $data = $this->resumenData($id);
        return Pdf::loadView('pdf.resumen_curso', $data)
            ->setPaper('a4', 'portrait')
            ->download('resumen-curso-'.$data['curso']->id_curso.'.pdf');
    }

    public function cerrar($id) {
        $curso = Curso::findOrFail($id);
        $curso->update(['estado' => 'CERRADO']);

        return redirect('/admin/cursos')->with('success', 'Curso cerrado. Ya no estará disponible para nuevas inscripciones.');
    }

    public function reabrir($id) {
        $curso = Curso::with('horarios')->findOrFail($id);
        if ($curso->estado !== 'CERRADO') {
            return back()->with('error', 'Solo se pueden reabrir cursos cerrados.');
        }

        $fechaFin = $curso->horarios->max('fecha_fin');
        if (!$fechaFin || $fechaFin < now()->toDateString()) {
            return back()->with('error', 'No se puede reabrir: la fecha de finalización del curso ya pasó.');
        }

        $curso->update(['estado' => 'ABIERTO']);
        return back()->with('success', 'Curso reabierto correctamente.');
    }

    public function destroy($id) {
        $curso = Curso::findOrFail($id);
        $curso->update(['estado' => 'CERRADO']);
        return redirect('/admin/cursos')->with('success', 'Curso desactivado. Ya no estará disponible para inscripciones.');
    }

    // 🔥 MÉTODO QUE FALTABA: Mostrar alumnos inscritos
    // Mostrar los alumnos inscritos en un curso específico
    public function showAlumnos($id_curso) {
        $curso = Curso::with(['horarios.inscripciones.alumno', 'horarios.inscripciones.pagos'])
            ->findOrFail($id_curso);

        $user = Auth::user();
        $esGestion = $user->hasRole('Directiva');
        if ($user->hasRole('Socio/Instructor') && ! $esGestion && $curso->id_usuario_instructor !== $user->id_usuario) {
            abort(403);
        }

        return view('admin.cursos.alumnos', compact('curso'));
    }
}