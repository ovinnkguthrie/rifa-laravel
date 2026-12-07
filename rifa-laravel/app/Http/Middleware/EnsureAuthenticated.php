<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Equivalente a la comprobación:
 *   if(!isset($_SESSION["autenticado"]) || $_SESSION["autenticado"] != true)
 */
class EnsureAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        $autenticado = $request->session()->get('autenticado');

        if (!isset($autenticado) || $autenticado != true) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'mensaje' => 'Debe iniciar sesion',
                ], 401);
            }

            return redirect('/');
        }

        return $next($request);
    }
}
