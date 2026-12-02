<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Equipo;
use App\Models\Localidad;
use App\Models\PerfilProfesional;
use App\Models\RespuestaEntrenador;
use App\Models\Torneo;
use Illuminate\Http\Request;

class ControladorEntrenador extends Controller
{
    public function panel(Request $request)
    {
        $sesion = $request->session()->get('usuario');
        $idEntrenador = $sesion['id_persona'];

        $respuestas = RespuestaEntrenador::with(['torneo.organizador', 'torneo.localidad'])
            ->where('id_entrenador', $idEntrenador)
            ->orderByDesc('id_respuesta')
            ->get();

        return view('dashboards.entrenador', [
            'sesion' => $sesion,
            'perfil' => PerfilProfesional::firstOrNew(['id_persona' => $idEntrenador], ['disponibilidad' => 'Disponible']),
            'ofertas' => Torneo::with(['organizador', 'localidad', 'categoria'])
                ->where('estado', 'Activo')
                ->whereNotIn('id_torneo', $respuestas->pluck('id_torneo'))
                ->orderBy('fecha_inicio')
                ->get(),
            'respuestas' => $respuestas,
            'equipos' => Equipo::with(['localidad', 'categoria'])
                ->where('id_creador', $idEntrenador)
                ->orderByDesc('id_equipo')
                ->get(),
            'localidades' => Localidad::orderBy('nombre')->get(),
            'categorias' => Categoria::orderBy('id_categoria')->get(),
        ]);
    }

    public function disponibilidad(Request $request)
    {
        session()->flash('seccion', 'notificaciones');

        $datos = $request->validate([
            'disponibilidad' => ['required', 'in:Disponible,No disponible,Incapacitado'],
        ], [
            'disponibilidad.in' => 'Selecciona un estado válido.',
        ]);

        PerfilProfesional::updateOrCreate(
            ['id_persona' => $request->session()->get('usuario')['id_persona']],
            ['rol' => 'entrenador', 'disponibilidad' => $datos['disponibilidad']]
        );

        return redirect()->route('panel.entrenador')->with('mensaje', 'Tu estado ahora es: ' . $datos['disponibilidad'] . '.');
    }

    public function crearEquipo(Request $request)
    {
        session()->flash('seccion', 'mis-equipos');

        $datos = $request->validate([
            'nombre' => ['required', 'string', 'min:3', 'max:20', 'regex:/^[\pL\pN\-]+(?:\s[\pL\pN\-]+)*$/u'],
            'id_localidad' => ['required', 'integer', 'exists:localidad,id_localidad'],
            'cancha' => ['required', 'string', 'min:3', 'max:60'],
            'dias_entreno' => ['required', 'string', 'max:60'],
            'hora_entreno' => ['required', 'date_format:H:i'],
            'id_categoria' => ['required', 'integer', 'exists:categoria,id_categoria'],
        ], [
            'nombre.required' => 'Escribe el nombre del equipo.',
            'nombre.min' => 'El nombre del equipo debe tener mínimo 3 caracteres.',
            'nombre.max' => 'El nombre del equipo no puede superar los 20 caracteres.',
            'nombre.regex' => 'El nombre del equipo solo puede contener letras, números, espacios y guiones.',
            'id_localidad.required' => 'Selecciona una localidad.',
            'id_localidad.exists' => 'La localidad seleccionada no es válida.',
            'cancha.required' => 'Escribe la cancha o sede de entrenamiento.',
            'dias_entreno.required' => 'Escribe los días de entrenamiento.',
            'hora_entreno.required' => 'Selecciona la hora de entrenamiento.',
            'hora_entreno.date_format' => 'La hora de entrenamiento no es válida.',
            'id_categoria.required' => 'Selecciona una categoría.',
            'id_categoria.exists' => 'La categoría seleccionada no es válida.',
        ]);

        Equipo::create([
            'id_creador' => $request->session()->get('usuario')['id_persona'],
            'id_localidad' => $datos['id_localidad'],
            'id_categoria' => $datos['id_categoria'],
            'nombre' => trim($datos['nombre']),
            'cancha' => trim($datos['cancha']),
            'dias_entreno' => trim($datos['dias_entreno']),
            'hora_entreno' => $datos['hora_entreno'],
        ]);

        return redirect()->route('panel.entrenador')->with('mensaje', '¡Equipo registrado con su horario y sede!');
    }

    public function eliminarEquipo(Request $request, Equipo $equipo)
    {
        session()->flash('seccion', 'mis-equipos');

        if ((int) $equipo->id_creador !== (int) $request->session()->get('usuario')['id_persona']) {
            abort(403);
        }

        if ($equipo->inscripciones()->exists()) {
            return redirect()->route('panel.entrenador')->withErrors(['equipo' => 'No puedes eliminar un equipo inscrito en un torneo.']);
        }

        $equipo->delete();

        return redirect()->route('panel.entrenador')->with('mensaje', 'El equipo fue eliminado.');
    }

    public function responderOferta(Request $request, Torneo $torneo)
    {
        session()->flash('seccion', 'notificaciones');

        $datos = $request->validate([
            'decision' => ['required', 'in:Aceptada,Rechazada'],
        ]);

        $sesion = $request->session()->get('usuario');
        $limites = config('limites.entrenador');
        $pago = null;

        if ($datos['decision'] === 'Aceptada') {
            $perfil = PerfilProfesional::find($sesion['id_persona']);

            if (!$perfil || $perfil->sueldo === null || $perfil->sueldo < $limites['min'] || $perfil->sueldo > $limites['max']) {
                return redirect()->route('panel.entrenador')
                    ->withErrors(['oferta' => 'Antes de aceptar una oferta registra tu sueldo entre $' . number_format($limites['min'], 0, ',', '.') . ' y $' . number_format($limites['max'], 0, ',', '.') . '.'])
                    ->with('seccion', 'mi-sueldo');
            }

            $pago = $perfil->sueldo;
        }

        if ($torneo->estado !== 'Activo') {
            return redirect()->route('panel.entrenador')->withErrors(['oferta' => 'Este torneo ya no está activo.']);
        }

        RespuestaEntrenador::updateOrCreate(
            ['id_torneo' => $torneo->id_torneo, 'id_entrenador' => $sesion['id_persona']],
            ['estado' => $datos['decision'], 'pago' => $pago]
        );

        return redirect()->route('panel.entrenador')
            ->with('mensaje', $datos['decision'] === 'Aceptada' ? '¡Oferta aceptada! El organizador ya lo ve.' : 'Has declinado la propuesta.')
            ->with('seccion', 'postulaciones');
    }

    public function reconsiderarOferta(Request $request, Torneo $torneo)
    {
        RespuestaEntrenador::where('id_torneo', $torneo->id_torneo)
            ->where('id_entrenador', $request->session()->get('usuario')['id_persona'])
            ->delete();

        return redirect()->route('panel.entrenador')
            ->with('mensaje', 'Tu decisión fue retirada. Puedes responder de nuevo.')
            ->with('seccion', 'notificaciones');
    }
}
