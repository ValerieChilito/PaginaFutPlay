<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;
use App\Models\UsuarioBD;
use App\Models\Telefono;
use Illuminate\Support\Facades\DB;
use App\Models\Torneo;

// Controlador: recibe los datos por POST, los valida (backend), usa el modelo y decide qué vista mostrar.
// Mantiene la lógica y los mensajes del ControladorUsuario del MVC.
class ControladorUsuario extends Controller
{
    private int $maxIntentos = 5;
    private int $segundosBloqueo = 60;

    // código del rol => texto que se muestra
    private array $roles = [
        'jugador'     => 'Jugador',
        'organizador' => 'Organizador de Torneos',
        'arbitro'     => 'Árbitro',
        'entrenador'  => 'Entrenador',
        'administrador'  => 'Administrador',
    ];

    // código del rol => vista del panel
    private array $paneles = [
        'jugador'     => 'dashboard',
        'organizador' => 'dashboard-organizador',
        'arbitro'     => 'dashboard-arbitro',
        'entrenador'  => 'dashboard-entrenador',
        'administrador' => 'dashboard-administrador',
    ];

    // Dominios de correo permitidos al registrarse
    private array $dominios = [
        'gmail.com', 'hotmail.com', 'hotmail.es', 'outlook.com', 'outlook.es',
        'live.com', 'msn.com', 'yahoo.com', 'yahoo.es', 'yahoo.com.co',
        'icloud.com', 'proton.me', 'protonmail.com', 'misena.edu.co', 'sena.edu.co',
    ];

    // ---------- Página de inicio ----------
    public function inicio()
    {
        return view('inicio');
    }

    // ---------- Iniciar sesión ----------
    public function mostrarLogin()
    {
        if (session()->has('usuario')) {
            return redirect()->route('panel');
        }
        return view('login');
    }

    public function login(Request $request)
    {
        $correo = trim((string) $request->input('correo', ''));
        $contrasena = (string) $request->input('contrasena', '');

        if ($correo === '' || $contrasena === '') {
            return back()->withInput(['correo' => $correo])
                ->withErrors(['login' => 'Escribe tu correo y tu contraseña.']);
        }

        // Bloqueo temporal tras intentos fallidos (por correo + IP)
        $clave = 'login|' . strtolower($correo) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($clave, $this->maxIntentos)) {
            $espera = RateLimiter::availableIn($clave);
            return back()->withInput(['correo' => $correo])
                ->withErrors(['login' => 'Demasiados intentos fallidos. Intenta de nuevo en ' . $espera . ' segundos.']);
        }

        // Comprueba las credenciales contra los usuarios registrados (contraseña con hash)
        $usuario = UsuarioBD::with('telefonoRegistro')->where('correo', $correo)->first();

        if ($usuario && $usuario->password && Hash::check($contrasena, $usuario->password)) {
            RateLimiter::clear($clave);
            $request->session()->regenerate();
            $request->session()->put('usuario', [
                'id_persona' => $usuario->id_persona,
                'nombre' => $usuario->nombre,
                'correo' => $usuario->correo,
                'telefono' => $usuario->telefono,
                'rol' => $this->roles[$usuario->rol] ?? $usuario->rol,
                'rolCodigo' => $usuario->rol,
            ]);
            return redirect()->route('panel');
        }

        // Mensaje genérico: no revela si el correo existe o no
        RateLimiter::hit($clave, $this->segundosBloqueo);
        $restantes = RateLimiter::remaining($clave, $this->maxIntentos);

        $mensaje = $restantes > 0
            ? 'Datos incorrectos. Te quedan ' . $restantes . ' intento(s).'
            : 'Datos incorrectos. Cuenta bloqueada temporalmente.';

        return back()->withInput(['correo' => $correo])->withErrors(['login' => $mensaje]);
    }

    // ---------- Registro ----------
    public function mostrarRegistro()
    {
        if (session()->has('usuario')) {
            return redirect()->route('panel');
        }
        return view('registro');
    }

    public function registro(Request $request)
    {
        $datos = $request->validate([
            'tipo_documento' => ['required', 'string', 'max:20'],
            'num_documento' => ['required', 'string', 'max:20', 'unique:personas,num_documento'],
            'primer_nombre' => ['required', 'string', 'max:25', 'regex:/^[\pL\s]+$/u'],
            'segundo_nombre' => ['nullable', 'string', 'max:25', 'regex:/^[\pL\s]+$/u'],
            'primer_apellido' => ['required', 'string', 'max:25', 'regex:/^[\pL\s]+$/u'],
            'segundo_apellido' => ['nullable', 'string', 'max:25', 'regex:/^[\pL\s]+$/u'],
            'correo' => ['required', 'email', 'max:100', 'unique:personas,correo', function ($atributo, $valor, $fail) {
                $dominio = strtolower(substr(strrchr($valor, '@') ?: '', 1));
                if (!in_array($dominio, $this->dominios, true)) $fail('Usa un correo de Gmail, Hotmail, Outlook, Yahoo, Live, MSN, iCloud, Proton o SENA.');
            }],
            'telefono' => ['required', 'regex:/^[0-9]{10,15}$/'],
            'password' => ['required', 'string', 'min:8', 'regex:/[A-Z]/', 'regex:/[a-z]/', 'regex:/[0-9]/', 'regex:/[^a-zA-Z0-9]/'],
            'confirmar' => ['required', 'same:password'],
            'rol' => ['required', 'in:' . implode(',', array_keys($this->roles))],
        ], [
            'num_documento.unique' => 'Ya existe una persona registrada con ese documento.',
            'correo.unique' => 'Ya existe una cuenta con ese correo. Inicia sesión.',
            'telefono.regex' => 'El teléfono debe tener entre 10 y 15 dígitos.',
            'confirmar.same' => 'Las contraseñas no coinciden.',
        ]);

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

    // ---------- Recuperar contraseña ----------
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

        // Mismo mensaje exista o no la cuenta (no se revela qué correos están registrados).
        // Igual que en el MVC, todavía no se envía ningún correo.
        return redirect()->route('login')
            ->with('mensaje', 'Si el correo está registrado, recibirás las instrucciones para restablecer tu contraseña.');
    }

    // ---------- Panel según el rol ----------
    public function panel(Request $request)
    {
        $sesion = $request->session()->get('usuario');

        if (!$sesion) {
            return redirect()->route('login');
        }

        $rol = $sesion['rolCodigo'] ?? null;

        if (!$rol || !isset($this->paneles[$rol])) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('inicio');
        }

        return redirect()->route('panel.' . $rol);
    }

    // ---------- Cerrar sesión ----------
    public function salir(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('inicio');
    }

    // Guarda en la sesión los datos del usuario (sin contraseña)
    private function abrirSesion(Request $request, UsuarioBD $usuario)
    {
        $request->session()->regenerate();
        $request->session()->put('usuario', [
            'id_persona' => $usuario->id_persona,
            'nombre'    => $usuario->nombre,
            'correo'    => $usuario->correo,
            'telefono'  => $usuario->telefono,
            'rol'       => $this->roles[$usuario->rol] ?? $usuario->rol,
            'rolCodigo' => $usuario->rol,
        ]);
    }
    // ---------- Guardar Torneo del Organizador ----------
    public function guardarTorneo(Request $request)
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:20'],
            'id_localidad' => ['required', 'integer'],
            'id_categoria' => ['required', 'integer'],
            'cupos_maximos' => ['required', 'integer'],
            'fecha_inicio' => [
                'required',
                'date',
                'after_or_equal:2026-01-01',
                'before_or_equal:2030-12-31'
            ],
            'fecha_fin' => [
                'nullable',
                'date',
                'after_or_equal:fecha_inicio',
                'before_or_equal:2030-12-31'
            ],
            'estado' => ['required', 'string', 'max:20'],
        ], [
            'nombre.max' => 'El nombre del torneo no puede superar los 20 caracteres.',
            'fecha_inicio.after_or_equal' => 'La fecha de inicio no puede ser menor al año 2026.',
            'fecha_inicio.before_or_equal' => 'La fecha de inicio no puede superar el año 2030.',
            'fecha_fin.after_or_equal' => 'La fecha de fin debe ser posterior o igual a la fecha de inicio.',
            'fecha_fin.before_or_equal' => 'La fecha de fin no puede superar el año 2030.',
        ]);

        Torneo::create([
            'id_localidad' => $datos['id_localidad'],
            'id_categoria' => $datos['id_categoria'],
            'id_organizador' => session('usuario')['id_persona'],
            'nombre' => $datos['nombre'],
            'fecha_inicio' => $datos['fecha_inicio'],
            'fecha_fin' => $datos['fecha_fin'] ?? null,
            'estado' => $datos['estado'],
            'cupos_maximos' => $datos['cupos_maximos'],
        ]);

        return redirect()->back()->with('success', '¡Torneo publicado con éxito!');

    }
    public function mostrarPanel(Request $request, string $rol)
{
    $sesion = $request->session()->get('usuario');
    $datosVista = ['sesion' => $sesion];

    // Si el rol es organizador, consultamos sus torneos en la base de datos
    if ($rol === 'organizador') {
        $datosVista['torneos'] = Torneo::where('id_organizador', $sesion['id_persona'])->get();
    }

    return view($this->paneles[$rol], $datosVista);
}
}