<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ApiToken;
use App\Models\IntentoLogin;
use App\Models\UsuarioBD;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ControladorApiAuth extends Controller
{
    public function login(Request $request)
    {
        $datos = $request->validate([
            'correo' => ['required', 'string'],
            'contrasena' => ['required', 'string'],
        ], [
            'correo.required' => 'Escribe tu correo.',
            'contrasena.required' => 'Escribe tu contraseña.',
        ]);

        $correo = strtolower(trim($datos['correo']));
        $maxIntentos = config('limites.bloqueo.intentos');
        $minutos = config('limites.bloqueo.minutos');
        $registro = IntentoLogin::firstOrNew(['correo' => $correo]);

        if ($registro->bloqueado_hasta) {
            $restante = $registro->bloqueado_hasta->timestamp - now()->timestamp;

            if ($restante > 0) {
                return response()->json(['mensaje' => 'Acceso bloqueado temporalmente. Intenta de nuevo en ' . intdiv($restante, 60) . ' min ' . ($restante % 60) . ' s.'], 423);
            }

            $registro->intentos = 0;
            $registro->bloqueado_hasta = null;
        }

        $usuario = UsuarioBD::where('correo', $correo)->first();

        if ($usuario && Hash::check($datos['contrasena'], $usuario->password)) {
            if ($usuario->estado !== 'Activo') {
                return response()->json(['mensaje' => 'Tu cuenta está suspendida.'], 403);
            }

            IntentoLogin::where('correo', $correo)->delete();
            ApiToken::where('id_persona', $usuario->id_persona)->where('expira_en', '<', now())->delete();

            $plano = Str::random(60);
            $expira = now()->addHours(config('limites.api.horas'));

            ApiToken::create([
                'id_persona' => $usuario->id_persona,
                'token_hash' => hash('sha256', $plano),
                'expira_en' => $expira,
            ]);

            return response()->json([
                'token' => $plano,
                'tipo' => 'Bearer',
                'expira_en' => $expira->toIso8601String(),
                'usuario' => $this->usuario($usuario),
            ]);
        }

        $registro->intentos = ((int) $registro->intentos) + 1;

        if ($registro->intentos >= $maxIntentos) {
            $registro->intentos = 0;
            $registro->bloqueado_hasta = now()->addMinutes($minutos);
            $registro->save();

            return response()->json(['mensaje' => 'Superaste los ' . $maxIntentos . ' intentos. Acceso bloqueado ' . $minutos . ' minutos.'], 423);
        }

        $registro->save();

        return response()->json(['mensaje' => 'Datos incorrectos. Te quedan ' . ($maxIntentos - $registro->intentos) . ' intento(s).'], 401);
    }

    public function logout(Request $request)
    {
        $request->attributes->get('token')->delete();

        return response()->json(['mensaje' => 'Sesión cerrada.']);
    }

    public function yo(Request $request)
    {
        return response()->json($this->usuario($request->attributes->get('persona')));
    }

    private function usuario(UsuarioBD $persona): array
    {
        return [
            'id' => $persona->id_persona,
            'nombre' => $persona->nombre,
            'correo' => $persona->correo,
            'rol' => $persona->rol,
        ];
    }
}
