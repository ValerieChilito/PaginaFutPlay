<?php

namespace App\Http\Controllers;

use App\Models\ConvocatoriaArbitro;
use App\Models\Partido;
use App\Models\PerfilProfesional;
use App\Models\PostulacionArbitro;
use Illuminate\Http\Request;

class ControladorArbitro extends Controller
{
    public function panel(Request $request)
    {
        $sesion = $request->session()->get('usuario');
        $idArbitro = $sesion['id_persona'];

        $misPostulaciones = PostulacionArbitro::where('id_arbitro', $idArbitro)->pluck('estado', 'id_convocatoria');

        return view('dashboards.arbitro', [
            'sesion' => $sesion,
            'perfil' => PerfilProfesional::firstOrNew(['id_persona' => $idArbitro]),
            'convocatorias' => ConvocatoriaArbitro::with(['torneo.localidad'])
                ->where('estado', 'Abierta')
                ->orderBy('fecha_partido')
                ->get(),
            'misPostulaciones' => $misPostulaciones,
            'partidos' => Partido::with(['local', 'visitante', 'torneo'])
                ->where('id_arbitro', $idArbitro)
                ->orderBy('fecha')
                ->orderBy('hora')
                ->get(),
        ]);
    }

    public function postular(Request $request, ConvocatoriaArbitro $convocatoria)
    {
        session()->flash('seccion', 'convocatorias');

        $sesion = $request->session()->get('usuario');
        $perfil = PerfilProfesional::find($sesion['id_persona']);

        if (!$perfil || $perfil->sueldo === null) {
            return redirect()->route('panel.arbitro')
                ->withErrors(['postulacion' => 'Antes de postularte guarda tu perfil arbitral con tu sueldo.'])
                ->with('seccion', 'perfil-arbitral');
        }

        if ($convocatoria->estado !== 'Abierta') {
            return redirect()->route('panel.arbitro')->withErrors(['postulacion' => 'Esta convocatoria ya no está abierta.']);
        }

        $datos = $request->validate([
            'nota' => ['nullable', 'string', 'max:255'],
        ], [
            'nota.max' => 'Las observaciones no pueden superar los 255 caracteres.',
        ]);

        PostulacionArbitro::firstOrCreate(
            ['id_convocatoria' => $convocatoria->id_convocatoria, 'id_arbitro' => $sesion['id_persona']],
            ['nota' => $datos['nota'] ?? null, 'estado' => 'Pendiente']
        );

        return redirect()->route('panel.arbitro')->with('mensaje', '¡Postulación enviada! El organizador evaluará tu solicitud.');
    }

    public function planilla(Request $request, Partido $partido)
    {
        session()->flash('seccion', 'partidos-asignados');

        if ((int) $partido->id_arbitro !== (int) $request->session()->get('usuario')['id_persona']) {
            abort(403);
        }

        $datos = $request->validate([
            'marcador_local' => ['required', 'integer', 'between:0,99'],
            'marcador_visitante' => ['required', 'integer', 'between:0,99'],
        ], [
            'marcador_local.required' => 'Escribe los goles del equipo local.',
            'marcador_visitante.required' => 'Escribe los goles del equipo visitante.',
            'marcador_local.between' => 'Los goles deben estar entre 0 y 99.',
            'marcador_visitante.between' => 'Los goles deben estar entre 0 y 99.',
        ]);

        $partido->update([
            'marcador_local' => $datos['marcador_local'],
            'marcador_visitante' => $datos['marcador_visitante'],
            'estado' => 'Finalizado',
        ]);

        return redirect()->route('panel.arbitro')->with('mensaje', 'Planilla guardada. El partido quedó finalizado.');
    }
}
