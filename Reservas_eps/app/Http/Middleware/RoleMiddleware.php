<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    /**
     * Maneja una petición entrante verificando el rol del usuario.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $role  Rol requerido (ej: admin, recepcionista, medico, paciente)
     */
    public function handle(Request $request, Closure $next, string $roles)
    {
        $user = $request->user();

        $allowedRoles = array_map('strtolower', explode('|', $roles));
        $userRole = strtolower($user->role);

        if (!$user || !in_array($userRole, $allowedRoles)) {
            return response()->json([
                'success' => false,
                'message' => 'Acceso denegado, no tienes permisos suficientes.',
            ], 403);
        }

        return $next($request);
    }
}
