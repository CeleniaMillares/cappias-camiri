<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Inscripcion;
use App\Models\Alumno;
use App\Models\HorarioCurso;
use App\Models\Pago;
use App\Models\Parametro; // 🔥 IMPORTANTE
use App\Events\InscripcionConfirmada;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InscripcionController extends Controller
{
    public function index(Request $request) {
        /** @var \App\Models\Usuario $user */
        $user = Auth::user();
        $esGestion = $user->hasRole('Directiva');
        if ($esGestion) {
            return redirect('/admin/alumnos');
        }

        $query = Inscripcion::with(['alumno', 'horarioCurso.curso', 'pagos']);

        if ($user->hasRole('Socio/Instructor') && ! $esGestion) {
            $query->whereHas('horarioCurso.curso', fn($q) => $q->where('id_usuario_instructor', $user->id_usuario));
        }

        $orden = $request->input('orden', 'recientes');
        if ($orden === 'antiguos') {
            $query->orderBy('created_at', 'asc');
        } elseif ($orden === 'nombre_asc') {
            $query->join('alumnos', 'inscripciones.id_alumno', '=', 'alumnos.id_alumno')
                ->orderBy('alumnos.nombres', 'asc')
                ->select('inscripciones.*');
        } else {
            $query->orderByDesc('created_at');
        }

        $inscripciones = $query->paginate(15)->withQueryString();
        return view('admin.inscripciones.index', compact('inscripciones', 'orden'));
    }

    public function create($id_horario_curso) {
        abort_unless(Auth::user()->hasRole('Directiva') || Auth::user()->hasRole('Administrador'), 403);

        $horario = HorarioCurso::with('curso')->findOrFail($id_horario_curso);

        // 🔥 Cargamos el QR oficial
        $qrImage = Parametro::where('clave', 'qr_image_url')->value('valor');
        return view('admin.inscripciones.create', compact('horario', 'qrImage'));
    }

    public function store(Request $request) {
        abort_unless(Auth::user()->hasRole('Directiva') || Auth::user()->hasRole('Administrador'), 403);

        $request->validate([
            'id_horario_curso' => 'required|exists:horario_cursos,id_horario_curso',
            'nombres' => ['required', 'string', 'max:150', 'regex:/^[\pL\s\-]+$/u'],
            'ci' => ['required', 'string', 'regex:/^[0-9]{6,10}(-[A-Za-z0-9]{1,2})?$/'],
            'telefono' => ['required', 'string', 'regex:/^[0-9]{7,8}$/'],
            'edad' => 'required|integer|min:1',
            'metodo_pago' => 'required|in:EFECTIVO,QR,MIXTO',
            'monto_efectivo' => 'required_if:metodo_pago,MIXTO|nullable|numeric|min:0',
            'confirmar_qr' => 'nullable|boolean',
            'qr_alternativo' => 'nullable|image|max:2048',
            'forzar_inscripcion' => 'nullable|boolean',
            'forzar_inscripcion_curso_cerrado' => 'nullable|boolean',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $alumnoExistentePorCi = Alumno::where('ci', $request->ci)->first();
                $horario = HorarioCurso::with('curso')
                    ->lockForUpdate()
                    ->findOrFail($request->id_horario_curso);

                if (($horario->curso->estado ?? '') !== 'ABIERTO' && ! $request->boolean('forzar_inscripcion_curso_cerrado')) {
                    throw new \RuntimeException('Este curso ya no está disponible para inscripciones.');
                }

                $fechaLimite = $horario->fecha_limite_inscripcion;
                if ($fechaLimite && \Carbon\Carbon::parse($fechaLimite)->startOfDay()->lt(now()->startOfDay()) && ! $request->boolean('forzar_inscripcion')) {
                    throw new \RuntimeException('La fecha límite de inscripción ha vencido.');
                }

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

                $yaInscrito = Inscripcion::where('id_alumno', $alumno->id_alumno)
                    ->where('id_horario_curso', $horario->id_horario_curso)->exists();
                if ($yaInscrito) {
                    throw ValidationException::withMessages([
                        'ci' => 'Este alumno ya está inscrito en este curso/grupo. No se puede registrar nuevamente.',
                    ]);
                }

                $inscritos = Inscripcion::where('id_horario_curso', $horario->id_horario_curso)->count();
                if ($inscritos >= $horario->cupo_maximo) throw new \Exception('El cupo máximo para este horario está lleno.');

                $inscripcion = Inscripcion::create([
                    'id_alumno' => $alumno->id_alumno,
                    'id_horario_curso' => $horario->id_horario_curso,
                    'estado' => 'PENDIENTE_PAGO',
                ]);

                $costoCurso = $horario->curso->costo;
                $estadoPago = ($request->metodo_pago === 'EFECTIVO' || $request->boolean('confirmar_qr'))
                    ? 'CONFIRMADO'
                    : 'PENDIENTE';
                $qrTemporalPath = $request->file('qr_alternativo')?->store('qr_temporales', 'public');

                if ($request->metodo_pago === 'MIXTO') {
                    $montoEfectivo = (float) $request->monto_efectivo;
                    if ($montoEfectivo > $costoCurso) {
                        throw new \RuntimeException('El monto en efectivo no puede superar el costo del curso.');
                    }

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

                if ($estadoPago === 'CONFIRMADO') {
                    $inscripcion->update(['estado' => 'CONFIRMADA']);
                    event(new InscripcionConfirmada($inscripcion));
                }
            });

            return redirect('/admin/alumnos')->with('success', 'Inscripción registrada correctamente.');
        } catch (\Symfony\Component\HttpKernel\Exception\HttpExceptionInterface $e) {
            throw $e;
        } catch (QueryException $e) {
            if ($this->isDuplicateEnrollmentException($e)) {
                return back()->withErrors([
                    'ci' => 'Este alumno ya se encuentra inscrito en este horario.',
                ])->withInput();
            }

            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    private function isDuplicateEnrollmentException(QueryException $exception): bool
    {
        $sqlState = $exception->errorInfo[0] ?? (string) $exception->getCode();
        $databaseMessage = $exception->errorInfo[2] ?? $exception->getMessage();

        if (!in_array($sqlState, ['23505', '23000', '19'], true)) {
            return false;
        }

        return str_contains($databaseMessage, 'inscripciones_id_alumno_id_horario_curso_unique')
            || (
                str_contains($databaseMessage, 'inscripciones.id_alumno')
                && str_contains($databaseMessage, 'inscripciones.id_horario_curso')
            );
    }

    public function confirmar($id) {
        $resultado = DB::transaction(function () use ($id) {
            $inscripcion = Inscripcion::whereKey($id)->lockForUpdate()->firstOrFail();
            if ($inscripcion->estado === 'CONFIRMADA') {
                return 'ya_confirmada';
            }

            $costoCurso = $inscripcion->horarioCurso->curso->costo;
            $pagos = Pago::where('id_inscripcion', $inscripcion->id_inscripcion)
                ->lockForUpdate()
                ->get();
            $totalRegistrado = round((float) $pagos->sum('monto'), 2);

            if ($totalRegistrado !== round((float) $costoCurso, 2)) {
                return 'monto_invalido';
            }

            $pagosPendientes = $pagos->where('estado', 'PENDIENTE');
            if ($pagosPendientes->isEmpty()) {
                return 'sin_pagos_pendientes';
            }

            Pago::whereIn('id_pago', $pagosPendientes->pluck('id_pago'))
                ->update(['estado' => 'CONFIRMADO']);
            $inscripcion->update(['estado' => 'CONFIRMADA']);
            event(new InscripcionConfirmada($inscripcion));
            return 'confirmada';
        });

        if ($resultado === 'ya_confirmada') {
            return back()->with('error', 'La inscripción ya está confirmada.');
        }

        if ($resultado === 'monto_invalido' || $resultado === 'sin_pagos_pendientes') {
            return back()->with('error', 'No se puede confirmar: revisa los pagos registrados de esta inscripción.');
        }

        return redirect('/admin/alumnos')->with('success', 'Pago confirmado. Comisión calculada.');
    
    }

    public function descargarRecibo($id)
    {
        abort_unless(Auth::user()->hasRole('Directiva') || Auth::user()->hasRole('Administrador'), 403);

        $inscripcion = Inscripcion::with(['alumno', 'horarioCurso.curso', 'pagos'])->findOrFail($id);

        $curso = $inscripcion->horarioCurso->curso ?? null;
        $horario = $inscripcion->horarioCurso;
        $grupo = $horario
            ? ($horario->dia_semana . ' ' . \Carbon\Carbon::parse($horario->hora_inicio)->format('H:i') . '-' . \Carbon\Carbon::parse($horario->hora_fin)->format('H:i'))
            : 'N/A';
        $metodoPago = $inscripcion->pagos->pluck('metodo')->filter()->unique()->implode(' + ');
        $montoPagado = round((float) $inscripcion->pagos->where('estado', 'CONFIRMADO')->sum('monto'), 2);

        $recibo = [
            'titulo' => 'Recibo de Inscripción',
            'numero' => 'INS-' . $inscripcion->id_inscripcion,
            'fecha' => $inscripcion->created_at,
            'nombre' => $inscripcion->alumno->nombres ?? 'N/A',
            'identificador' => 'CI: ' . ($inscripcion->alumno->ci ?? 'N/A') . ' | Curso: ' . ($curso->nombre ?? 'N/A') . ' | Grupo: ' . $grupo,
            'metodo_pago' => $metodoPago !== '' ? $metodoPago : 'N/A',
            'monto' => $montoPagado > 0 ? $montoPagado : (float) ($curso->costo ?? 0),
            'estado' => $inscripcion->estado,
            'detalles' => [[
                'descripcion' => ($curso->nombre ?? 'Curso') . ' - ' . $grupo,
                'cantidad' => 1,
                'subtotal' => (float) ($curso->costo ?? 0),
            ]],
        ];

        return Pdf::loadView('pdf.recibo', compact('recibo'))
            ->setPaper('a4', 'portrait')
            ->download('recibo-inscripcion-' . $inscripcion->id_inscripcion . '.pdf');
    }
}
