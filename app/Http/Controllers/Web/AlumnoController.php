<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Events\InscripcionConfirmada;
use App\Models\Alumno;
use App\Models\Curso;
use App\Models\HorarioCurso;
use App\Models\Inscripcion;
use App\Models\Pago;
use App\Models\Parametro;
use App\Support\InsensitiveSearch;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class AlumnoController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $buscar = trim((string) $request->input('buscar'));

        $alumnosQuery = Alumno::query()
            ->with(['inscripciones.horarioCurso.curso'])
            ->when($buscar !== '', function ($query) use ($buscar) {
                $query->where(function ($query) use ($buscar) {
                    $query->where(function ($query) use ($buscar) {
                        InsensitiveSearch::whereContains($query, 'nombres', $buscar);
                    })->orWhere(function ($query) use ($buscar) {
                        InsensitiveSearch::whereContains($query, 'ci', $buscar);
                    });
                });
            });

        $pendientesQuery = Inscripcion::with(['alumno', 'horarioCurso.curso', 'pagos'])
            ->where('estado', 'PENDIENTE_PAGO')
            ->when($buscar !== '', function ($query) use ($buscar) {
                $query->whereHas('alumno', function ($query) use ($buscar) {
                    $query->where(function ($query) use ($buscar) {
                        $query->where(function ($query) use ($buscar) {
                            InsensitiveSearch::whereContains($query, 'nombres', $buscar);
                        })->orWhere(function ($query) use ($buscar) {
                            InsensitiveSearch::whereContains($query, 'ci', $buscar);
                        });
                    });
                });
            });

        $esGestion = $user->hasRole('Directiva');
        $soloMios = $request->boolean('mis') && $user->hasRole('Socio/Instructor');
        if (($user->hasRole('Socio/Instructor') && ! $esGestion) || $soloMios) {
            $cursoDelInstructor = fn ($query) => $query->where(
                'id_usuario_instructor',
                $user->id_usuario
            );
            $alumnosQuery->whereHas('inscripciones.horarioCurso.curso', $cursoDelInstructor);
            $alumnosQuery->with([
                'inscripciones' => fn ($query) => $query->whereHas(
                    'horarioCurso.curso',
                    $cursoDelInstructor
                ),
            ]);
            $pendientesQuery->whereHas('horarioCurso.curso', $cursoDelInstructor);
        }

        $alumnos = $alumnosQuery->orderBy('nombres')->paginate(15, ['*'], 'alumnos_page')->withQueryString();
        $inscripcionesPendientes = $pendientesQuery->orderByDesc('created_at')->paginate(15, ['*'], 'pendientes_page')->withQueryString();

        return view('admin.alumnos.index', compact('alumnos', 'inscripcionesPendientes', 'buscar'));
    }

    public function create(Request $request)
    {
        abort_unless(Auth::user()->hasRole('Directiva') || Auth::user()->hasRole('Administrador'), 403);

        $cursos = Curso::with('horarios')
            ->where('estado', 'ABIERTO')
            ->orderBy('nombre')
            ->get();
        $seleccionCurso = old('id_curso', $request->query('id_curso'));
        $idCursoSeleccionado = $cursos->contains('id_curso', $seleccionCurso)
            ? $seleccionCurso
            : '';
        $idAlumno = $request->query('id_alumno');
        $alumnoSeleccionado = $idAlumno ? Alumno::findOrFail($idAlumno) : null;

        $qr_oficial = Parametro::where('clave', 'qr_oficial')->value('valor')
            ?: Parametro::where('clave', 'qr_image_url')->value('valor');
        $qrImage = $qr_oficial;
        $costo = 0.0;
        if ($idCursoSeleccionado !== '') {
            $cursoSel = $cursos->firstWhere('id_curso', $idCursoSeleccionado);
            $costo = (float) ($cursoSel->costo ?? 0);
        }

        return view('admin.alumnos.inscribir', compact('cursos', 'qrImage', 'qr_oficial', 'idCursoSeleccionado', 'alumnoSeleccionado', 'costo'));
    }



    public function store(Request $request)
    {
        abort_unless(Auth::user()->hasRole('Directiva') || Auth::user()->hasRole('Administrador'), 403);

        $validated = $request->validate([
            'id_alumno' => 'sometimes|nullable|uuid|exists:alumnos,id_alumno',
            'id_curso' => 'required|uuid|exists:cursos,id_curso',
            'id_horario_curso' => [
                'required',
                'uuid',
                Rule::exists('horario_cursos', 'id_horario_curso')
                    ->where('id_curso', $request->input('id_curso')),
            ],
            'nombres' => ['required', 'string', 'max:150', 'regex:/^[\pL\s\-]+$/u'],
            'correo' => 'sometimes|nullable|email|ends_with:@gmail.com',
            'ci' => ['required', 'string', 'regex:/^[0-9]{7,8}$/'],
            'telefono' => ['required', 'string', 'regex:/^[0-9]{7,8}$/'],
            'edad' => 'required|integer|min:1',
            'metodo_pago' => 'required|in:EFECTIVO,QR,MIXTO',
            'monto_efectivo' => 'required_if:metodo_pago,MIXTO|nullable|numeric|min:0',
            'qr_alternativo' => 'nullable|image|max:2048',
        ]);

        try {
            DB::transaction(function () use ($request, $validated) {
                $horario = HorarioCurso::with('curso')
                    ->lockForUpdate()
                    ->where('id_curso', $validated['id_curso'])
                    ->findOrFail($request->id_horario_curso);

                if ($horario->curso->estado !== 'ABIERTO') {
                    throw new \RuntimeException('Este curso ya no está disponible.');
                }

                                $alumnoExistentePorCi = Alumno::where('ci', $request->ci)->first();
                if (! $request->filled('id_alumno') && $alumnoExistentePorCi) {
                    $yaInscritoEnGrupo = Inscripcion::where('id_alumno', $alumnoExistentePorCi->id_alumno)
                        ->where('id_horario_curso', $horario->id_horario_curso)
                        ->exists();

                    throw ValidationException::withMessages([
                        'ci' => $yaInscritoEnGrupo
                            ? 'Este alumno ya está inscrito en este curso/grupo. No se puede registrar nuevamente.'
                            : 'Este alumno ya existe. Presiona el botón "Buscar" para cargar sus datos y luego registra la inscripción.',
                    ]);
                }

                $alumno = $request->filled('id_alumno')
                    ? Alumno::findOrFail($request->id_alumno)
                    : Alumno::create([
                        'ci' => $request->ci,
                        'nombres' => $request->nombres,
                        'telefono' => $request->telefono,
                        'edad' => $request->edad,
                    ]);
                if (Inscripcion::where('id_alumno', $alumno->id_alumno)
                    ->where('id_horario_curso', $horario->id_horario_curso)
                    ->exists()) {
                    throw ValidationException::withMessages([
                        'ci' => 'Este alumno ya está inscrito en este curso/grupo.',
                    ]);
                }

                $inscritos = Inscripcion::where('id_horario_curso', $horario->id_horario_curso)->count();
                if ($inscritos >= $horario->cupo_maximo) {
                    throw new \RuntimeException('El cupo máximo para este horario está lleno.');
                }

                $costoCurso = (float) $horario->curso->costo;
                $montoEfectivo = $request->metodo_pago === 'MIXTO'
                    ? (float) $request->monto_efectivo
                    : 0;

                if ($request->metodo_pago === 'MIXTO' && $montoEfectivo > $costoCurso) {
                    throw new \RuntimeException('El monto en efectivo no puede superar el costo del curso.');
                }

                $pagoConfirmado = $request->metodo_pago === 'EFECTIVO'
                    || (
                        in_array($request->metodo_pago, ['QR', 'MIXTO'], true)
                        && $request->boolean('confirmar_qr')
                    );
                $estadoInscripcion = $pagoConfirmado ? 'CONFIRMADA' : 'PENDIENTE_PAGO';
                $estadoPago = $pagoConfirmado ? 'CONFIRMADO' : 'PENDIENTE';
                $qrTemporalPath = $request->file('qr_alternativo')?->store('qr_temporales', 'public');

                $inscripcion = Inscripcion::create([
                    'id_alumno' => $alumno->id_alumno,
                    'id_horario_curso' => $horario->id_horario_curso,
                    'estado' => $estadoInscripcion,
                ]);

                if ($request->metodo_pago === 'MIXTO') {
                    if ($montoEfectivo > 0) {
                        Pago::create([
                            'id_inscripcion' => $inscripcion->id_inscripcion,
                            'monto' => $montoEfectivo,
                            'metodo' => 'EFECTIVO',
                            'estado' => $estadoPago,
                        ]);
                    }

                    $montoQr = round($costoCurso - $montoEfectivo, 2);
                    if ($montoQr > 0) {
                        Pago::create([
                            'id_inscripcion' => $inscripcion->id_inscripcion,
                            'monto' => $montoQr,
                            'metodo' => 'QR',
                            'comprobante_url' => $qrTemporalPath,
                            'estado' => $estadoPago,
                        ]);
                    }
                } else {
                    Pago::create([
                        'id_inscripcion' => $inscripcion->id_inscripcion,
                        'monto' => $costoCurso,
                        'metodo' => $request->metodo_pago,
                        'comprobante_url' => $request->metodo_pago === 'QR' ? $qrTemporalPath : null,
                        'estado' => $estadoPago,
                    ]);
                }

                if ($pagoConfirmado) {
                    event(new InscripcionConfirmada($inscripcion));
                }
            });

            return redirect('/admin/alumnos')->with('success', 'Inscripción registrada correctamente.');
        } catch (HttpExceptionInterface $exception) {
            throw $exception;
        } catch (QueryException $exception) {
            $sqlState = $exception->errorInfo[0] ?? (string) $exception->getCode();
            $message = $exception->errorInfo[2] ?? $exception->getMessage();

            if (
                in_array($sqlState, ['23505', '23000', '19'], true)
                && str_contains($message, 'inscripciones')
            ) {
                return back()->withErrors([
                    'ci' => 'Este alumno ya está inscrito en este curso/grupo.',
                ])->withInput();
            }

            throw $exception;
        } catch (\RuntimeException $exception) {
            return back()->withErrors(['error' => $exception->getMessage()])->withInput();
        }
    }

    public function edit($id)
    {
        abort_unless(Auth::user()->hasRole('Directiva') || Auth::user()->hasRole('Administrador'), 403);

        $alumno = Alumno::findOrFail($id);
        $this->authorizeAlumno($alumno);

        return view('admin.alumnos.edit', compact('alumno'));
    }

    public function update(Request $request, $id)
    {
        abort_unless(Auth::user()->hasRole('Directiva') || Auth::user()->hasRole('Administrador'), 403);

        $alumno = Alumno::findOrFail($id);
        $this->authorizeAlumno($alumno);

        $request->validate([
            'nombres' => ['required', 'string', 'max:150', 'regex:/^[\pL\s\-]+$/u'],
            'correo' => 'sometimes|nullable|email|ends_with:@gmail.com',
            'ci' => [
                'required',
                'string',
                'regex:/^[0-9]{6,10}(-[A-Za-z0-9]{1,2})?$/',
                Rule::unique('alumnos', 'ci')->ignore($alumno->id_alumno, 'id_alumno'),
            ],
            'telefono' => ['required', 'string', 'regex:/^[0-9]{7,8}$/'],
            'edad' => 'required|integer|min:1',
        ]);

        $alumno->update($request->only(['nombres', 'ci', 'telefono', 'edad']));

        return redirect("/admin/alumnos/{$alumno->id_alumno}/editar")
            ->with('success', 'Datos del alumno actualizados correctamente.');
    }

    public function historial($id)
    {
        $alumno = Alumno::with([
            'inscripciones.horarioCurso.curso',
            'inscripciones.pagos',
        ])->findOrFail($id);
        $this->authorizeAlumno($alumno);

        $inscripciones = $alumno->inscripciones
            ->when(Auth::user()->hasRole('Socio/Instructor'), function ($inscripciones) {
                return $inscripciones->filter(
                    fn ($inscripcion) => $inscripcion->horarioCurso->curso->id_usuario_instructor
                        === Auth::user()->id_usuario
                );
            })
            ->sortByDesc('created_at');

        return view('admin.alumnos.historial', compact('alumno', 'inscripciones'));
    }

    public function recibo(Request $request, $id)
    {
        $alumno = Alumno::with([
            'inscripciones.horarioCurso.curso',
            'inscripciones.pagos',
        ])->findOrFail($id);
        $this->authorizeAlumno($alumno);

        $inscripciones = $alumno->inscripciones
            ->when(Auth::user()->hasRole('Socio/Instructor'), function ($inscripciones) {
                return $inscripciones->filter(
                    fn ($inscripcion) => $inscripcion->horarioCurso->curso->id_usuario_instructor
                        === Auth::user()->id_usuario
                );
            });

        $seleccionadas = collect($request->query('inscripciones', []))->filter()->values();
        if ($seleccionadas->isNotEmpty()) {
            $permitidas = $inscripciones->pluck('id_inscripcion')->map(fn ($v) => (string) $v)->all();
            $invalidas = $seleccionadas->reject(fn ($idIns) => in_array((string) $idIns, $permitidas, true));
            abort_if($invalidas->isNotEmpty(), 403, 'No puedes descargar recibos de inscripciones no autorizadas.');
            $inscripciones = $inscripciones->whereIn('id_inscripcion', $seleccionadas->all());
        }

        $inscripciones = $inscripciones->sortByDesc('created_at')->values();
        abort_if($inscripciones->isEmpty(), 404, 'No hay inscripciones para generar el recibo.');

        $items = $inscripciones->map(function ($inscripcion) {
            $curso = $inscripcion->horarioCurso->curso ?? null;
            $horario = $inscripcion->horarioCurso;
            $pagado = (float) $inscripcion->pagos->where('estado', 'CONFIRMADO')->sum('monto');
            $costo = (float) ($curso->costo ?? 0);
            $saldo = max(0, round($costo - $pagado, 2));
            $grupo = $horario ? ($horario->dia_semana.' '.\Carbon\Carbon::parse($horario->hora_inicio)->format('H:i').'-'.\Carbon\Carbon::parse($horario->hora_fin)->format('H:i')) : 'N/A';
            $metodos = $inscripcion->pagos->pluck('metodo')->filter()->unique()->implode(' + ');
            return [
                'curso' => $curso->nombre ?? 'N/A',
                'grupo' => $grupo,
                'fecha_inscripcion' => $inscripcion->created_at,
                'costo' => $costo,
                'pagado' => $pagado,
                'saldo' => $saldo,
                'metodos' => $metodos !== '' ? $metodos : 'N/A',
                'estado' => $inscripcion->estado,
            ];
        });

        $totalPagado = round((float) $items->sum('pagado'), 2);
        $totalSaldo = round((float) $items->sum('saldo'), 2);

        $data = [
            'alumno' => $alumno,
            'items' => $items,
            'totalPagado' => $totalPagado,
            'totalSaldo' => $totalSaldo,
            'fechaEmision' => now()->timezone('America/La_Paz'),
        ];

        return Pdf::loadView('pdf.recibo_alumno', $data)
            ->setPaper('a4', 'portrait')
            ->download('recibo-alumno-'.$alumno->id_alumno.'.pdf');
    }

    public function buscarPorCi(Request $request, string $ci)
    {
        $ci = trim($ci);
        $alumno = Alumno::whereRaw('TRIM(ci) = ?', [$ci])->first();

        if (! $alumno) {
            return response()->json(['encontrado' => false], 404);
        }

        $yaInscritoEnGrupo = false;
        $idHorarioCurso = $request->query('id_horario_curso');
        if ($idHorarioCurso) {
            $yaInscritoEnGrupo = Inscripcion::where('id_alumno', $alumno->id_alumno)
                ->where('id_horario_curso', $idHorarioCurso)
                ->exists();
        }

        return response()->json([
            'encontrado' => true,
            'id_alumno' => $alumno->id_alumno,
            'nombres' => $alumno->nombres,
            'telefono' => $alumno->telefono,
            'edad' => $alumno->edad,
            'ya_inscrito_en_grupo' => $yaInscritoEnGrupo,
        ]);
    }

    private function authorizeAlumno(Alumno $alumno): void
    {
        $user = Auth::user();
        if (
            $user->hasRole('Socio/Instructor')
            && ! $alumno->inscripciones()
                ->whereHas('horarioCurso.curso', fn ($query) => $query->where(
                    'id_usuario_instructor',
                    $user->id_usuario
                ))
                ->exists()
        ) {
            abort(403, 'No puedes consultar alumnos de cursos que no dictas.');
        }
    }
}
