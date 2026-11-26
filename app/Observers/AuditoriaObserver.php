<?php

namespace App\Observers;

use App\Models\Auditoria;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AuditoriaObserver
{
    private const CAMPOS_IGNORADOS = ['updated_at', 'created_at', 'deleted_at', 'contrasena_hash', 'password', 'remember_token'];

    private function registrar(string $accion, Model $modelo, ?array $antes = null, ?array $despues = null): void
    {
        $antes = $this->filtrar($antes ?? []);
        $despues = $this->filtrar($despues ?? []);
        $descripcion = $this->descripcion($accion, $modelo, $antes, $despues);

        Auditoria::create([
            'id_usuario' => Auth::id(),
            'nombre_usuario' => Auth::user()->nombre ?? 'Sistema',
            'accion' => $accion,
            'entidad' => class_basename($modelo),
            'descripcion' => $descripcion,
            'datos_anteriores' => $antes ?: null,
            'datos_nuevos' => $despues ?: null,
        ]);
    }

    public function created(Model $model): void
    {
        $datos = $this->filtrar($model->getAttributes());
        $this->registrar('CREAR', $model, null, $datos);
    }

    public function updated(Model $model): void
    {
        $cambios = array_keys($model->getChanges());
        $cambios = array_values(array_diff($cambios, self::CAMPOS_IGNORADOS));
        if ($cambios === []) {
            return;
        }

        $antes = [];
        $despues = [];
        foreach ($cambios as $campo) {
            $antes[$campo] = $model->getOriginal($campo);
            $despues[$campo] = $model->getAttribute($campo);
        }

        $accion = 'EDITAR';
        if ($model->wasChanged('activo') && ! (bool) $model->getAttribute('activo')) {
            $accion = 'ELIMINAR';
        } elseif ($model->wasChanged('deleted_at') && $model->getAttribute('deleted_at') !== null) {
            $accion = 'ELIMINAR';
        }

        $this->registrar($accion, $model, $antes, $despues);
    }

    public function deleted(Model $model): void
    {
        $accion = method_exists($model, 'isForceDeleting') && $model->isForceDeleting() ? 'ELIMINAR' : 'ELIMINAR';
        $datos = $this->filtrar($model->getOriginal());
        $this->registrar($accion, $model, $datos, null);
    }

    public function restored(Model $model): void
    {
        $datos = $this->filtrar($model->getAttributes());
        $this->registrar('RESTAURAR', $model, null, $datos);
    }

    private function filtrar(array $datos): array
    {
        foreach (self::CAMPOS_IGNORADOS as $campo) {
            unset($datos[$campo]);
        }
        foreach ($datos as $k => $v) {
            if (is_string($v) && Str::length($v) > 300) {
                $datos[$k] = Str::limit($v, 300);
            }
        }
        return $datos;
    }

    private function descripcion(string $accion, Model $modelo, array $antes, array $despues): string
    {
        $entidad = class_basename($modelo);
        $nombre = $this->nombreRegistro($modelo, $despues ?: $antes);
        $idCorto = $this->idCorto($modelo->getKey());
        $ref = $nombre ? "'{$nombre}' (ID: {$idCorto})" : "ID: {$idCorto}";

        if ($accion === 'CREAR') {
            $extra = $this->resumenCreacion($entidad, $despues);
            return trim("Creó {$entidad} {$ref}{$extra}");
        }
        if ($accion === 'ELIMINAR') {
            $extra = $this->resumenEliminacion($entidad, $antes ?: $despues);
            return trim("Eliminó {$entidad} {$ref}{$extra}");
        }
        if ($accion === 'RESTAURAR') {
            return "Restauró {$entidad} {$ref}";
        }

        $cambios = [];
        foreach ($despues as $campo => $nuevo) {
            $viejo = $antes[$campo] ?? null;
            if ($viejo === $nuevo) continue;
            $cambios[] = $this->etiquetaCampo($campo) . ': ' . $this->formatoValor($campo, $viejo) . ' -> ' . $this->formatoValor($campo, $nuevo);
        }
        $detalle = $cambios ? ' - Cambió ' . implode(', ', array_slice($cambios, 0, 6)) : '';
        return "Editó {$entidad} {$ref}{$detalle}";
    }

    private function nombreRegistro(Model $modelo, array $datos): ?string
    {
        foreach (['nombre', 'nombres', 'titulo', 'ci', 'periodo'] as $campo) {
            $v = $datos[$campo] ?? $modelo->getAttribute($campo);
            if (is_string($v) && trim($v) !== '') return trim($v);
        }
        if (method_exists($modelo, 'usuario') && $modelo->relationLoaded('usuario') && $modelo->usuario) {
            return $modelo->usuario->nombre ?? null;
        }
        if (isset($datos['id_usuario_socio']) || $modelo->getAttribute('id_usuario_socio')) {
            return null;
        }
        return null;
    }

    private function resumenCreacion(string $entidad, array $datos): string
    {
        if ($entidad === 'Socio') {
            $ci = $datos['ci'] ?? null;
            return $ci ? " con CI {$ci}" : '';
        }
        if ($entidad === 'Producto') {
            $precio = $datos['precio'] ?? null;
            return $precio !== null ? ' con Precio Bs. ' . $this->numero($precio) : '';
        }
        if ($entidad === 'Venta') {
            $total = $datos['total'] ?? null;
            return $total !== null ? ' (Total: Bs. ' . $this->numero($total) . ')' : '';
        }
        return '';
    }

    private function resumenEliminacion(string $entidad, array $datos): string
    {
        if ($entidad === 'Venta') {
            $total = $datos['total'] ?? null;
            return $total !== null ? ' (Total: Bs. ' . $this->numero($total) . ')' : '';
        }
        return '';
    }

    private function etiquetaCampo(string $campo): string
    {
        return Str::of($campo)->replace('_', ' ')->ucfirst()->toString();
    }

    private function formatoValor(string $campo, mixed $valor): string
    {
        if ($valor === null || $valor === '') return 'vacío';
        if (is_bool($valor)) return $valor ? 'sí' : 'no';
        if (in_array($campo, ['precio', 'total', 'monto', 'costo', 'subtotal'], true) && is_numeric($valor)) {
            return 'Bs. ' . $this->numero($valor);
        }
        if (is_array($valor)) return json_encode($valor, JSON_UNESCAPED_UNICODE);
        return (string) $valor;
    }

    private function numero(mixed $v): string
    {
        return number_format((float) $v, 2, '.', '');
    }

    private function idCorto(mixed $id): string
    {
        $id = (string) $id;
        return strlen($id) > 12 ? substr($id, 0, 8) . '...' : $id;
    }
}