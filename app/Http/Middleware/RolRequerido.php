<?php

namespace App\Http\Middleware;

use App\Models\UsuarioBD;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RolRequerido
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $sesion = $request->session()->get('usuario');

        if (!$sesion) {
            return redirect()->route('login');
        }

        $persona = UsuarioBD::find($sesion['id_persona']);

        if (!$persona || $persona->estado !== 'Activo') {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')->withErrors(['login' => 'Tu cuenta no está activa. Contacta al administrador.']);
        }

        if (!in_array($persona->rol, $roles, true)) {
            $request->session()->put('usuario.rolCodigo', $persona->rol);
            return redirect()->route('panel');
        }

        $respuesta = $next($request);
        $respuesta->headers->set('Cache-Control', 'no-store, private');

        return $respuesta;
    }
}
