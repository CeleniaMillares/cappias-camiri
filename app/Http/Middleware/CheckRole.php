<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $usuario = $request->user();

        if (!$usuario) {
            return redirect('/login');
        }

        $usuario->loadMissing('roles');
        $tienePermiso = $usuario->hasAnyRole($roles);

        if (!$tienePermiso) {
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'No tienes permisos para acceder a este recurso.',
                    'roles_requeridos' => $roles,
                ], 403);
            }

            abort(403, 'No tienes permisos para acceder a esta secci?n.');
        }

        return $next($request);
    }
}