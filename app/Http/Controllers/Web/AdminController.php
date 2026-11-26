<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Support\InsensitiveSearch;
use App\Models\Usuario;
use App\Models\Socio;
use App\Models\Rol;
use App\Models\Parametro;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class AdminController extends Controller
{
    private const ROLES_FORMULARIO = ['Administrador'];

    public function usuarios(Request $request) {
        $request->validate([
            'buscar' => 'nullable|string|max:150',
        ]);

        $buscar = trim((string) $request->input('buscar', ''));

        $usuarios = Usuario::with('roles')
            ->when($buscar !== '', function ($query) use ($buscar) {
                $query->where(function ($query) use ($buscar) {
                    $query->where(function ($query) use ($buscar) {
                        InsensitiveSearch::whereContains($query, 'nombre', $buscar);
                    })->orWhere(function ($query) use ($buscar) {
                        InsensitiveSearch::whereContains($query, 'correo', $buscar);
                    });
                });
            })
            ->orderBy('nombre')
            ->paginate(15)
            ->withQueryString();

        return view('admin.usuarios', compact('usuarios', 'buscar'));
    }

    public function createUsuario() {
        $roles = Rol::whereIn('nombre', self::ROLES_FORMULARIO)->get();
        return view('admin.crear_usuario', compact('roles'));
    }

    public function storeUsuario(Request $request) {
        $request->validate([
            'nombre' => ['required', 'string', 'max:150', 'regex:/^[\pL\s\-]+$/u'],
            'correo' => 'required|email|unique:usuarios,correo|ends_with:@gmail.com',
            'contrasena' => 'required|min:6',
            'roles' => 'nullable|array',
            'roles.*' => 'exists:roles,id_rol'
        ]);

        $rolesEnviados = array_unique($request->input('roles', []));
        $roles = $this->filterEditableRoles($rolesEnviados);
        if (count($roles) !== count($rolesEnviados)) {
            return back()->withErrors(['roles' => 'Los roles seleccionados no son válidos.'])->withInput();
        }

        if ($roles === []) {
            $rolAdministrador = Rol::where('nombre', self::ROLES_FORMULARIO[0])->firstOrFail();
            $roles[] = $rolAdministrador->id_rol;
        }

        $usuario = Usuario::create([
            'nombre' => $request->nombre,
            'correo' => $request->correo,
            'contrasena_hash' => Hash::make($request->contrasena),
            'activo' => true
        ]);

        $usuario->roles()->attach($roles);

        return redirect('/admin/usuarios')->with('success', 'Usuario creado exitosamente.');
    }

    public function promoverSocios() {
        $socios = Socio::with(['usuario.roles'])->get();
        $rolDirectiva = Rol::where('nombre', 'Directiva')->first();
        return view('admin.promover_socio', compact('socios', 'rolDirectiva'));
    }

    public function asignarDirectiva($id_socio) {
        $socio = Socio::with('usuario')->findOrFail($id_socio);
        $rolDirectiva = Rol::where('nombre', 'Directiva')->first();
        if ($socio->usuario->hasRole('Directiva')) {
            return back()->with('error', 'El socio ya es Directiva.');
        }

        $socio->usuario->roles()->syncWithoutDetaching([$rolDirectiva->id_rol]);

        \App\Models\Auditoria::create([
            'id_usuario' => Auth::user()->id_usuario,
            'nombre_usuario' => Auth::user()->nombre ?? 'Sistema',
            'accion' => 'PROMOVER',
            'entidad' => 'Usuario',
            'descripcion' => "Designó cargo Directiva al socio '{$socio->usuario->nombre}' (ID: {$socio->id_socio})",
            'datos_anteriores' => ['directiva' => false],
            'datos_nuevos' => ['directiva' => true, 'id_socio' => $socio->id_socio],
        ]);

        return back()->with('success', 'El socio ' . $socio->usuario->nombre . ' ahora también es Directiva.');
    }

    public function retirarDirectiva($id_socio) {
        $socio = Socio::with('usuario')->findOrFail($id_socio);
        $rolDirectiva = Rol::where('nombre', 'Directiva')->first();
        if (! $socio->usuario->hasRole('Directiva')) {
            return back()->with('error', 'El socio no es Directiva.');
        }

        $socio->usuario->roles()->detach($rolDirectiva->id_rol);

        \App\Models\Auditoria::create([
            'id_usuario' => Auth::user()->id_usuario,
            'nombre_usuario' => Auth::user()->nombre ?? 'Sistema',
            'accion' => 'RETIRAR',
            'entidad' => 'Usuario',
            'descripcion' => "Retiró cargo Directiva al socio '{$socio->usuario->nombre}' (ID: {$socio->id_socio})",
            'datos_anteriores' => ['directiva' => true, 'id_socio' => $socio->id_socio],
            'datos_nuevos' => ['directiva' => false],
        ]);

        return back()->with('success', 'El cargo de Directiva ha sido retirado. ' . $socio->usuario->nombre . ' sigue siendo Socio.');
    }

    public function parametros() {
        $parametros = Parametro::all();
        return view('admin.parametros', compact('parametros'));
    }

    public function updateParametros(Request $request) {
        $request->validate([
            'parametros' => ['required', 'array', 'min:1'],
        ]);

        $qrIds = Parametro::whereIn('clave', ['qr_oficial', 'qr_image_url'])
            ->pluck('id_parametro')
            ->all();
        $valores = array_diff_key($request->input('parametros', []), array_flip($qrIds));

        if ($valores === []) {
            throw ValidationException::withMessages([
                'parametros' => 'No hay valores globales para actualizar.',
            ]);
        }

        $parametros = Parametro::whereIn('id_parametro', array_keys($valores))
            ->get()
            ->keyBy('id_parametro');

        if ($parametros->count() !== count($valores)) {
            throw ValidationException::withMessages([
                'parametros' => 'Uno o más parámetros enviados no son válidos.',
            ]);
        }

        $reglas = [];
        foreach ($parametros as $id => $parametro) {
            $campo = "parametros.$id";

            if (in_array($parametro->clave, ['comision_venta', 'comision_curso', 'comision_excepcion'], true)) {
                $reglas[$campo] = ['required', 'numeric', 'min:0', 'max:100'];
            } elseif (in_array($parametro->clave, ['monto_inscripcion', 'monto_mensualidad'], true)) {
                $reglas[$campo] = ['required', 'numeric', 'min:0.01'];
            } elseif (in_array($parametro->clave, ['stock_minimo', 'cupo_minimo', 'cupo_maximo'], true)) {
                $reglas[$campo] = ['required', 'integer', 'min:0'];
            }
        }

        if ($reglas === []) {
            throw ValidationException::withMessages([
                'parametros' => 'No hay valores globales para actualizar.',
            ]);
        }

        $validados = $request->validate($reglas);

        DB::transaction(function () use ($parametros, $reglas, $validados) {
            foreach ($parametros as $id => $parametro) {
                $campo = "parametros.$id";

                if (array_key_exists($campo, $reglas)) {
                    $parametro->update(['valor' => $validados['parametros'][$id]]);
                }
            }
        });

        return redirect('/admin/parametros')->with('success', 'Parámetros actualizados correctamente.');
    }

    public function uploadQr(Request $request) {
        $request->validate([
            'qr_image' => 'required|image|max:2048',
        ]);

        if ($request->hasFile('qr_image')) {
            $qrAnterior = Parametro::where('clave', 'qr_image_url')->value('valor');
            $path = $request->file('qr_image')->store('qr', 'public');
            Parametro::updateOrCreate(
                ['clave' => 'qr_image_url'],
                ['valor' => $path, 'descripcion' => 'Ruta de la imagen del QR de pagos']
            );

            if ($qrAnterior && Storage::disk('public')->exists($qrAnterior)) {
                Storage::disk('public')->delete($qrAnterior);
            }
        }
        return back()->with('success', 'Imagen del QR oficial actualizada correctamente.');
    }

    public function marcarNotificacionesLeidas() {
        $user = Auth::user();
        if ($user?->hasRole('Administrador')) {
            return back();
        }
        $user->unreadNotifications->markAsRead();
        return back()->with('success', 'Notificaciones marcadas como leídas.');
    }

    public function auditoria(Request $request) {
        $filtros = $this->filtrosAuditoria($request);

        $registros = \App\Models\Auditoria::whereBetween('created_at', [$filtros['inicio'], $filtros['fin']])
            ->orderBy('created_at', 'desc')
            ->paginate(50)
            ->withQueryString();

        return view('admin.auditoria', [
            'registros' => $registros,
            'gestion' => $filtros['gestion'],
            'fechaInicio' => $filtros['fecha_inicio'],
            'fechaFin' => $filtros['fecha_fin'],
        ]);
    }

    public function auditoriaPdf(Request $request)
    {
        $filtros = $this->filtrosAuditoria($request);
        $registros = \App\Models\Auditoria::whereBetween('created_at', [$filtros['inicio'], $filtros['fin']])
            ->orderBy('created_at', 'desc')
            ->get();

        $periodo = $filtros['gestion']
            ? 'Gestión '.$filtros['gestion']
            : Carbon::parse($filtros['inicio'])->format('d/m/Y').' - '.Carbon::parse($filtros['fin'])->format('d/m/Y');

        $nombreArchivo = $filtros['gestion']
            ? 'auditoria-'.$filtros['gestion'].'.pdf'
            : 'auditoria-'.Carbon::parse($filtros['inicio'])->format('Y-m-d').'-a-'.Carbon::parse($filtros['fin'])->format('Y-m-d').'.pdf';

        return Pdf::loadView('pdf.auditoria', [
            'registros' => $registros,
            'periodo' => $periodo,
            'fechaEmision' => now()->timezone('America/La_Paz'),
        ])->setPaper('a4', 'landscape')->download($nombreArchivo);
    }

    private function filtrosAuditoria(Request $request): array
    {
        $validated = $request->validate([
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
            'gestion' => 'nullable|integer|min:2000|max:2100',
        ]);

        $gestion = $validated['gestion'] ?? null;
        $fechaInicio = $validated['fecha_inicio'] ?? null;
        $fechaFin = $validated['fecha_fin'] ?? null;

        if ($gestion) {
            $inicio = Carbon::create($gestion, 1, 1)->startOfDay()->toDateTimeString();
            $fin = Carbon::create($gestion, 12, 31)->endOfDay()->toDateTimeString();
            $fechaInicio = Carbon::create($gestion, 1, 1)->toDateString();
            $fechaFin = Carbon::create($gestion, 12, 31)->toDateString();
        } else {
            $inicio = $fechaInicio ? Carbon::parse($fechaInicio)->startOfDay()->toDateTimeString() : '1900-01-01 00:00:00';
            $fin = $fechaFin ? Carbon::parse($fechaFin)->endOfDay()->toDateTimeString() : now()->endOfDay()->toDateTimeString();
        }

        return [
            'inicio' => $inicio,
            'fin' => $fin,
            'gestion' => $gestion ? (int) $gestion : null,
            'fecha_inicio' => $fechaInicio,
            'fecha_fin' => $fechaFin,
        ];
    }

    public function editUsuario(string $id) {
        if ((string) $id === (string) auth()->id()) {
            return redirect('/admin/mi-perfil')->with('success', 'Para editar tus propios datos o contraseña, utiliza tu perfil.');
        }

        $usuario = Usuario::with('roles')->findOrFail($id);
        return view('admin.editar_usuario', compact('usuario'));
    }

    public function updateUsuario(Request $request, string $id) {
        $usuario = Usuario::findOrFail($id);
        $esPropio = Auth::user()->id_usuario === $usuario->id_usuario;

        $rules = [
            'nombre' => ['required', 'string', 'max:150', 'regex:/^[\pL\s\-]+$/u'],
            'correo' => 'required|email|unique:usuarios,correo,' . $id . ',id_usuario|ends_with:@gmail.com',
        ];
        if (! $esPropio) {
            $rules['contrasena'] = ['nullable', 'string', 'min:6'];
        }
        $request->validate($rules);

        $usuario->update([
            'nombre' => $request->nombre,
            'correo' => $request->correo,
        ]);

        if (! $esPropio && $request->filled('contrasena')) {
            $usuario->update(['contrasena_hash' => Hash::make($request->contrasena)]);
        }

        return redirect('/admin/usuarios')->with('success', 'Usuario actualizado correctamente.');
    }

    public function destroyUsuario(string $id) {
        if (Auth::user()->id_usuario == $id) {
            return back()->with('error', 'Seguridad: No puedes desactivar tu propia cuenta.');
        }
        $usuario = Usuario::findOrFail($id);
        $usuario->update(['activo' => false]);
        return redirect('/admin/usuarios')->with('success', 'Usuario desactivado.');
    }

    private function filterEditableRoles(array $roleIds): array
    {
        return Rol::whereIn('nombre', self::ROLES_FORMULARIO)
            ->whereIn('id_rol', $roleIds)
            ->pluck('id_rol')
            ->all();
    }
}
