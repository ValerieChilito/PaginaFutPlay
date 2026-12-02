<?php

namespace App\Http\Controllers;

use App\Models\IntentoLogin;
use App\Models\Telefono;
use App\Models\UsuarioBD;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

class ControladorUsuario extends Controller
{
    private array $roles = [
        'jugador' => 'Jugador',
        'organizador' => 'Organizador de Torneos',
        'arbitro' => 'Árbitro',
        'entrenador' => 'Entrenador',
        'administrador' => 'Administrador',
    ];

    private array $dominios = [
        'gmail.com', 'hotmail.com', 'hotmail.es', 'outlook.com', 'outlook.es',
        'live.com', 'msn.com', 'yahoo.com', 'yahoo.es', 'yahoo.com.co',
        'icloud.com', 'proton.me', 'protonmail.com', 'misena.edu.co', 'sena.edu.co',
    ];

    public function inicio()
    {
        $posiciones = DB::table('clasificacion')
            ->join('equipo', 'equipo.id_equipo', '=', 'clasificacion.id_equipo')
            ->orderByDesc('clasificacion.puntos')
            ->orderByDesc('clasificacion.goles_diferencia')
            ->limit(5)
            ->get(['equipo.nombre', 'clasificacion.partidos_jugados as pj', 'clasificacion.partidos_ganados as pg', 'clasificacion.puntos as pts']);

        $partidos = DB::table('partido')
            ->join('equipo as local', 'local.id_equipo', '=', 'partido.id_equipo_local')
            ->join('equipo as visitante', 'visitante.id_equipo', '=', 'partido.id_equipo_visitante')
            ->join('torneo', 'torneo.id_torneo', '=', 'partido.id_torneo')
            ->where('partido.estado', 'Programado')
            ->whereDate('partido.fecha', '>=', now()->toDateString())
            ->orderBy('partido.fecha')
            ->orderBy('partido.hora')
            ->limit(5)
            ->get([
                'local.nombre as local',
                'visitante.nombre as visitante',
                'partido.fecha',
                'partido.hora',
                'torneo.cancha',
            ]);

        return view('inicio', [
            'datosInicio' => ['posiciones' => $posiciones, 'partidos' => $partidos],
        ]);
    }

    public function mostrarLogin()
    {
        if (session()->has('usuario')) {
            return redirect()->route('panel');
        }

        return view('login');
    }

    public function login(Request $request)
    {
        $correo = strtolower(trim((string) $request->input('correo', '')));
        $contrasena = (string) $request->input('contrasena', '');
        $maxIntentos = config('limites.bloqueo.intentos');
        $minutosBloqueo = config('limites.bloqueo.minutos');

        if ($correo === '' || $contrasena === '') {
            return back()->withInput(['correo' => $correo])
                ->withErrors(['login' => 'Escribe tu correo y tu contraseña.']);
        }

        $registro = IntentoLogin::firstOrNew(['correo' => $correo]);

        if ($registro->bloqueado_hasta) {
            $restante = $registro->bloqueado_hasta->timestamp - now()->timestamp;

            if ($restante > 0) {
                return back()->withInput(['correo' => $correo])
                    ->withErrors(['login' => 'Acceso bloqueado temporalmente por superar los ' . $maxIntentos . ' intentos. Intenta de nuevo en ' . intdiv($restante, 60) . ' min ' . ($restante % 60) . ' s.']);
            }

            $registro->intentos = 0;
            $registro->bloqueado_hasta = null;
        }

        $usuario = UsuarioBD::with('telefonoRegistro')->where('correo', $correo)->first();

        if ($usuario && Hash::check($contrasena, $usuario->password)) {
            if ($usuario->estado !== 'Activo') {
                return back()->withInput(['correo' => $correo])
                    ->withErrors(['login' => 'Tu cuenta está suspendida. Contacta al administrador.']);
            }

            IntentoLogin::where('correo', $correo)->delete();
            $this->abrirSesion($request, $usuario);

            return redirect()->route('panel');
        }

        $registro->intentos = ((int) $registro->intentos) + 1;

        if ($registro->intentos >= $maxIntentos) {
            $registro->intentos = 0;
            $registro->bloqueado_hasta = now()->addMinutes($minutosBloqueo);
            $registro->save();

            return back()->withInput(['correo' => $correo])
                ->withErrors(['login' => 'Superaste los ' . $maxIntentos . ' intentos permitidos. Tu acceso queda bloqueado durante ' . $minutosBloqueo . ' minutos.']);
        }

        $registro->save();
        $restantes = $maxIntentos - $registro->intentos;

        return back()->withInput(['correo' => $correo])
            ->withErrors(['login' => 'Datos incorrectos. Te quedan ' . $restantes . ' intento(s).']);
    }

    public function mostrarRegistro()
    {
        if (session()->has('usuario')) {
            return redirect()->route('panel');
        }

        return view('registro');
    }

    public function registro(Request $request)
    {
        $soloLetras = '/^[\pL]+(?:\s[\pL]+)*$/u';

        $datos = $request->validate([
            'tipo_documento' => ['required', 'in:CC,TI,CE,Pasaporte'],
            'num_documento' => ['required', 'regex:/^[0-9]+$/', 'digits_between:10,20', 'unique:personas,num_documento'],
            'primer_nombre' => ['required', 'string', 'max:25', 'regex:' . $soloLetras],
            'segundo_nombre' => ['nullable', 'string', 'max:25', 'regex:' . $soloLetras],
            'primer_apellido' => ['required', 'string', 'max:25', 'regex:' . $soloLetras],
            'segundo_apellido' => ['nullable', 'string', 'max:25', 'regex:' . $soloLetras],
            'correo' => ['required', 'email', 'max:100', 'unique:personas,correo', function ($atributo, $valor, $fail) {
                $dominio = strtolower(substr(strrchr($valor, '@') ?: '', 1));

                if (!in_array($dominio, $this->dominios, true)) {
                    $fail('Usa un correo de Gmail, Hotmail, Outlook, Yahoo, Live, MSN, iCloud, Proton o SENA.');
                }
            }],
            'telefono' => ['required', 'regex:/^[0-9]+$/', 'digits_between:10,15'],
            'password' => ['required', 'string', 'min:8', 'regex:/[A-Z]/', 'regex:/[a-z]/', 'regex:/[0-9]/', 'regex:/[^a-zA-Z0-9]/'],
            'confirmar' => ['required', 'same:password'],
            'rol' => ['required', 'in:' . implode(',', array_keys($this->roles))],
            'codigo_admin' => ['nullable', 'string', 'max:100'],
        ], [
            'tipo_documento.in' => 'Selecciona un tipo de documento válido.',
            'num_documento.regex' => 'El número de documento solo puede contener dígitos.',
            'num_documento.digits_between' => 'El número de documento debe tener mínimo 10 dígitos.',
            'num_documento.unique' => 'Ya existe una persona registrada con ese documento.',
            'primer_nombre.regex' => 'El primer nombre solo puede contener letras.',
            'segundo_nombre.regex' => 'El segundo nombre solo puede contener letras.',
            'primer_apellido.regex' => 'El primer apellido solo puede contener letras.',
            'segundo_apellido.regex' => 'El segundo apellido solo puede contener letras.',
            'correo.unique' => 'Ya existe una cuenta con ese correo. Inicia sesión.',
            'telefono.regex' => 'El teléfono solo puede contener dígitos.',
            'telefono.digits_between' => 'El teléfono debe tener mínimo 10 dígitos.',
            'password.min' => 'La contraseña debe tener mínimo 8 caracteres.',
            'password.regex' => 'La contraseña debe incluir mayúscula, minúscula, número y símbolo.',
            'confirmar.same' => 'Las contraseñas no coinciden.',
            'rol.in' => 'Selecciona un rol válido.',
        ]);

        if ($datos['rol'] === 'administrador') {
            $claveLimite = 'codigo-admin|' . $request->ip();
            $esperado = (string) config('limites.codigo_administrador');
            $ingresado = (string) ($datos['codigo_admin'] ?? '');

            if (RateLimiter::tooManyAttempts($claveLimite, 5)) {
                return back()->withInput($request->except(['password', 'confirmar', 'codigo_admin']))
                    ->withErrors(['codigo_admin' => 'Demasiados intentos con el código de administrador. Intenta de nuevo en ' . ceil(RateLimiter::availableIn($claveLimite) / 60) . ' minuto(s).']);
            }

            if ($esperado === '' || !hash_equals($esperado, $ingresado)) {
                RateLimiter::hit($claveLimite, 900);

                return back()->withInput($request->except(['password', 'confirmar', 'codigo_admin']))
                    ->withErrors(['codigo_admin' => 'El código de autorización de administrador es incorrecto.']);
            }

            RateLimiter::clear($claveLimite);
        }

        $usuario = DB::transaction(function () use ($datos) {
            $persona = UsuarioBD::create([
                'tipo_documento' => $datos['tipo_documento'],
                'num_documento' => $datos['num_documento'],
                'primer_nombre' => $datos['primer_nombre'],
                'segundo_nombre' => $datos['segundo_nombre'] ?? null,
                'primer_apellido' => $datos['primer_apellido'],
                'segundo_apellido' => $datos['segundo_apellido'] ?? null,
                'correo' => strtolower($datos['correo']),
                'password' => Hash::make($datos['password']),
                'rol' => $datos['rol'],
                'estado' => 'Activo',
            ]);

            Telefono::create([
                'id_persona' => $persona->id_persona,
                'tipo_telefono' => 'Celular',
                'num_telefono' => $datos['telefono'],
            ]);

            return $persona->load('telefonoRegistro');
        });

        $this->abrirSesion($request, $usuario);

        return redirect()->route('panel');
    }

    public function mostrarRecuperar()
    {
        return view('recuperar');
    }

    public function recuperar(Request $request)
    {
        $correo = trim((string) $request->input('correo', ''));

        if ($correo === '') {
            return back()->withInput(['correo' => $correo])
                ->withErrors(['recuperar' => 'Escribe tu correo de registro para enviar el enlace.']);
        }

        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            return back()->withInput(['correo' => $correo])
                ->withErrors(['recuperar' => 'El correo no es válido. Revisa los puntos y el @.']);
        }

        return redirect()->route('login')
            ->with('mensaje', 'Si el correo está registrado, recibirás las instrucciones para restablecer tu contraseña.');
    }

    public function panel(Request $request)
    {
        $sesion = $request->session()->get('usuario');

        if (!$sesion) {
            return redirect()->route('login');
        }

        $rol = $sesion['rolCodigo'] ?? null;

        if (!$rol || !isset($this->roles[$rol])) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('inicio');
        }

        return redirect()->route('panel.' . $rol);
    }

    public function salir(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('inicio');
    }

    private function abrirSesion(Request $request, UsuarioBD $usuario): void
    {
        $request->session()->regenerate();
        $request->session()->put('usuario', [
            'id_persona' => $usuario->id_persona,
            'nombre' => $usuario->nombre,
            'correo' => $usuario->correo,
            'telefono' => $usuario->telefono,
            'rol' => $this->roles[$usuario->rol] ?? $usuario->rol,
            'rolCodigo' => $usuario->rol,
        ]);
    }
}
