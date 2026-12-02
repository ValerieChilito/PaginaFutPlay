<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\ConvocatoriaArbitro;
use App\Models\Inscripcion;
use App\Models\Localidad;
use App\Models\PostulacionArbitro;
use App\Models\RespuestaEntrenador;
use App\Models\Torneo;
use Illuminate\Http\Request;

class ControladorOrganizador extends Controller
{
    public function panel(Request $request)
    {
        $sesion = $request->session()->get('usuario');
        $idOrganizador = $sesion['id_persona'];

        $torneos = Torneo::with(['localidad', 'categoria'])
            ->where('id_organizador', $idOrganizador)
            ->orderByDesc('id_torneo')
            ->get();

        $idsTorneos = $torneos->pluck('id_torneo');

        return view('dashboards.organizador', [
            'sesion' => $sesion,
            'torneos' => $torneos,
            'localidades' => Localidad::orderBy('nombre')->get(),
            'categorias' => Categoria::orderBy('id_categoria')->get(),
            'convocatorias' => ConvocatoriaArbitro::with(['torneo', 'postulaciones.arbitro'])
                ->whereIn('id_torneo', $idsTorneos)
                ->orderByDesc('id_convocatoria')
                ->get(),
            'inscripciones' => Inscripcion::with(['equipo', 'torneo'])
                ->whereIn('id_torneo', $idsTorneos)
                ->orderByDesc('id_inscripcion')
                ->get(),
            'entrenadores' => RespuestaEntrenador::with(['torneo', 'entrenador'])
                ->whereIn('id_torneo', $idsTorneos)
                ->where('estado', 'Aceptada')
                ->orderByDesc('id_respuesta')
                ->get(),
        ]);
    }

    public function guardarTorneo(Request $request)
    {
        session()->flash('seccion', 'crear-torneo');

        $limites = config('limites');

        $datos = $request->validate([
            'nombre' => ['required', 'string', 'min:3', 'max:20'],
            'cancha' => ['required', 'string', 'min:3', 'max:60'],
            'id_localidad' => ['required', 'integer', 'exists:localidad,id_localidad'],
            'id_categoria' => ['required', 'integer', 'exists:categoria,id_categoria'],
            'cupos_maximos' => ['required', 'integer', 'between:' . $limites['cupos']['min'] . ',' . $limites['cupos']['max'], function ($atributo, $valor, $fail) {
                if ((int) $valor % 2 !== 0) {
                    $fail('El cupo debe ser un número par.');
                }
            }],
            'fecha_inicio' => ['required', 'date', 'after_or_equal:' . $limites['fechas']['min'], 'before_or_equal:' . $limites['fechas']['max']],
            'fecha_fin' => ['nullable', 'date', 'after_or_equal:fecha_inicio', 'before_or_equal:' . $limites['fechas']['max']],
            'premio' => ['bail', 'required', 'integer', function ($atributo, $valor, $fail) use ($limites) {
                if ((int) $valor < 0) {
                    $fail('El premio no puede ser negativo.');
                } elseif ((int) $valor < $limites['premio']['min']) {
                    $fail('El premio no puede ser menor a $' . number_format($limites['premio']['min'], 0, ',', '.') . '.');
                } elseif ((int) $valor > $limites['premio']['max']) {
                    $fail('El premio no puede ser mayor a $' . number_format($limites['premio']['max'], 0, ',', '.') . '.');
                }
            }],
        ], [
            'nombre.required' => 'Escribe el nombre del torneo.',
            'nombre.min' => 'El nombre del torneo debe tener mínimo 3 caracteres.',
            'nombre.max' => 'El nombre del torneo no puede superar los 20 caracteres.',
            'cancha.required' => 'Escribe el nombre de la cancha.',
            'cancha.max' => 'El nombre de la cancha no puede superar los 60 caracteres.',
            'id_localidad.required' => 'Selecciona una localidad.',
            'id_localidad.exists' => 'La localidad seleccionada no es válida.',
            'id_categoria.required' => 'Selecciona una categoría.',
            'id_categoria.exists' => 'La categoría seleccionada no es válida.',
            'cupos_maximos.between' => 'Los cupos deben estar entre ' . $limites['cupos']['min'] . ' y ' . $limites['cupos']['max'] . '.',
            'fecha_inicio.required' => 'Selecciona la fecha de inicio.',
            'fecha_inicio.after_or_equal' => 'La fecha de inicio no puede ser anterior al año 2026.',
            'fecha_inicio.before_or_equal' => 'La fecha de inicio no puede ser posterior al año 2027.',
            'fecha_fin.after_or_equal' => 'La fecha de fin no puede ser anterior a la fecha de inicio.',
            'fecha_fin.before_or_equal' => 'La fecha de fin no puede ser posterior al año 2027.',
            'premio.required' => 'Escribe el precio del premio.',
            'premio.integer' => 'El premio debe ser un número entero en pesos, sin puntos ni símbolos.',
        ]);

        Torneo::create([
            'id_localidad' => $datos['id_localidad'],
            'id_categoria' => $datos['id_categoria'],
            'id_organizador' => $request->session()->get('usuario')['id_persona'],
            'nombre' => trim($datos['nombre']),
            'cancha' => trim($datos['cancha']),
            'premio' => $datos['premio'],
            'fecha_inicio' => $datos['fecha_inicio'],
            'fecha_fin' => $datos['fecha_fin'] ?? null,
            'estado' => 'Activo',
            'cupos_maximos' => $datos['cupos_maximos'],
        ]);

        return redirect()->route('panel.organizador')
            ->with('mensaje', '¡Torneo publicado con éxito!')
            ->with('seccion', 'mis-torneos');
    }

    public function eliminarTorneo(Request $request, Torneo $torneo)
    {
        session()->flash('seccion', 'mis-torneos');
        $this->verificarPropietario($request, $torneo);

        if ($torneo->inscripciones()->exists()) {
            return redirect()->route('panel.organizador')
                ->withErrors(['torneo' => 'No puedes eliminar un torneo que ya tiene equipos inscritos.']);
        }

        $torneo->delete();

        return redirect()->route('panel.organizador')->with('mensaje', 'El torneo fue eliminado.');
    }

    public function crearConvocatoria(Request $request)
    {
        session()->flash('seccion', 'solicitar-arbitros');

        $limites = config('limites');
        $idsPropios = Torneo::where('id_organizador', $request->session()->get('usuario')['id_persona'])->pluck('id_torneo')->all();

        $datos = $request->validate([
            'id_torneo' => ['required', 'integer', 'in:' . implode(',', $idsPropios ?: [0])],
            'fecha_partido' => ['required', 'date', 'after_or_equal:' . $limites['fechas']['min'], 'before_or_equal:' . $limites['fechas']['max']],
            'pago' => ['bail', 'required', 'integer', function ($atributo, $valor, $fail) use ($limites) {
                if ((int) $valor < 0) {
                    $fail('El pago al árbitro no puede ser negativo.');
                } elseif ((int) $valor < $limites['arbitro']['min'] || (int) $valor > $limites['arbitro']['max']) {
                    $fail('El pago al árbitro debe estar entre $' . number_format($limites['arbitro']['min'], 0, ',', '.') . ' y $' . number_format($limites['arbitro']['max'], 0, ',', '.') . '.');
                }
            }],
        ], [
            'id_torneo.required' => 'Selecciona uno de tus torneos.',
            'id_torneo.in' => 'Selecciona uno de tus torneos.',
            'fecha_partido.required' => 'Selecciona la fecha del partido.',
            'fecha_partido.after_or_equal' => 'La fecha del partido no puede ser anterior al año 2026.',
            'fecha_partido.before_or_equal' => 'La fecha del partido no puede ser posterior al año 2027.',
            'pago.required' => 'Escribe el pago ofrecido al árbitro.',
            'pago.integer' => 'El pago debe ser un número entero en pesos, sin puntos ni símbolos.',
        ]);

        ConvocatoriaArbitro::create([
            'id_torneo' => $datos['id_torneo'],
            'fecha_partido' => $datos['fecha_partido'],
            'pago' => $datos['pago'],
            'estado' => 'Abierta',
        ]);

        return redirect()->route('panel.organizador')->with('mensaje', 'Convocatoria publicada. Los árbitros ya pueden postularse.');
    }

    public function responderPostulacion(Request $request, PostulacionArbitro $postulacion)
    {
        session()->flash('seccion', 'solicitar-arbitros');

        $postulacion->load('convocatoria.torneo');
        $this->verificarPropietario($request, $postulacion->convocatoria->torneo);

        $datos = $request->validate([
            'estado' => ['required', 'in:Aceptada,Rechazada'],
        ]);

        $postulacion->update(['estado' => $datos['estado']]);

        return redirect()->route('panel.organizador')->with('mensaje', 'La postulación fue marcada como ' . strtolower($datos['estado']) . '.');
    }

    private function verificarPropietario(Request $request, Torneo $torneo): void
    {
        if ((int) $torneo->id_organizador !== (int) $request->session()->get('usuario')['id_persona']) {
            abort(403);
        }
    }
}
