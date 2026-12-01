<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// Protege cada panel: sin sesión -> login; con otro rol -> su propio panel (igual que protegerPagina() del MVC)
class RolRequerido
{
    public function handle(Request $request, Closure $next, string $rol): Response
    {
        $sesion = $request->session()->get('usuario');

        if (!$sesion) {
            return redirect()->route('login');
        }

        if (($sesion['rolCodigo'] ?? null) !== $rol) {
            return redirect()->route('panel');
        }

        $respuesta = $next($request);

        // Evita que al volver atrás con el navegador se vea un panel ya cerrado
        $respuesta->headers->set('Cache-Control', 'no-store, private');

        return $respuesta;
    }
}
