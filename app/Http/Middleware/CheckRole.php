<?php

// 1. Asegúrate que el namespace sea EXACTAMENTE este
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth; // <-- Importante: Asegúrate de importar Auth

// 2. Asegúrate que el nombre de la clase sea EXACTAMENTE este
class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string $rol  // Este es el parámetro que recibimos (ej: 'ADMIN')
     */
    public function handle(Request $request, Closure $next, $rol): Response
    {
        // 1. Verifica si el usuario está logueado
        if (!Auth::check()) {
            return redirect('/login');
        }

        // 2. Verifica si el usuario tiene la relación 'rol' y si el 'nombre' de ese rol
        //    coincide con el rol que pasamos en la ruta (ej: 'ADMIN')
        //    (Esta es la misma lógica que usamos en navigation.blade.php)
        if ($request->user()->rol && $request->user()->rol->nombre == $rol) {
            // 3. Si coincide, deja que la solicitud continúe
            return $next($request);
        }

        // 4. Si no coincide, muestra un error 403 (Acceso Prohibido)
        abort(403, 'ACCESO NO AUTORIZADO.');
    }
}