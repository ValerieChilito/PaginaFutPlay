<?php

namespace App\Http\Middleware;

use App\Models\ApiToken;
use App\Models\UsuarioBD;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiTokenRequerido
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $plano = $request->bearerToken();

        if (!$plano) {
            return response()->json(['mensaje' => 'Falta el token de acceso.'], 401);
        }

        $token = ApiToken::where('token_hash', hash('sha256', $plano))
            ->where('expira_en', '>', now())
            ->first();

        $persona = $token ? UsuarioBD::find($token->id_persona) : null;

        if (!$persona || $persona->estado !== 'Activo') {
            return response()->json(['mensaje' => 'Token inválido o vencido.'], 401);
        }

        if ($roles && !in_array($persona->rol, $roles, true)) {
            return response()->json(['mensaje' => 'Tu rol no tiene permiso para esta acción.'], 403);
        }

        $request->attributes->set('persona', $persona);
        $request->attributes->set('token', $token);

        return $next($request);
    }
}
