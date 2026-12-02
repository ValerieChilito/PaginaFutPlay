<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\EstadisticaJugador;
use App\Models\Inscripcion;
use App\Models\Partido;
use App\Models\Sancion;
use App\Models\Torneo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ControladorJugador extends Controller
{
    public function panel(Request $request)
    {
        $sesion = $request->session()->get('usuario');
        $idJugador = $sesion['id_persona'];

        $equipos = Equipo::with(['categoria', 'localidad'])
            ->join('equipojugador', 'equipojugador.id_equipo', '=', 'equipo.id_equipo')
            ->where('equipojugador.id_jugador', $idJugador)
            ->get(['equipo.*', 'equipojugador.numero_camiseta']);

        $idsEquipos = $equipos->pluck('id_equipo');

        $torneos = Torneo::with(['localidad', 'categoria'])
            ->where('estado', 'Activo')
            ->withCount(['inscripciones as ocupados' => fn ($consulta) => $consulta->where('estado', '!=', 'Rechazada')])
            ->orderBy('fecha_inicio')
            ->get();

        $inscritos = Inscripcion::whereIn('id_equipo', $idsEquipos)->pluck('id_torneo')->all();

        $encuentros = Partido::with(['local', 'visitante', 'torneo'])
            ->where(function ($consulta) use ($idsEquipos) {
                $consulta->whereIn('id_equipo_local', $idsEquipos)->orWhereIn('id_equipo_visitante', $idsEquipos);
            })
            ->orderBy('fecha')
            ->orderBy('hora')
            ->get();

        return view('dashboards.jugador', [
            'sesion' => $sesion,
            'estadisticas' => EstadisticaJugador::firstOrNew(['id_jugador' => $idJugador]),
            'equipos' => $equipos,
            'idsEquipos' => $idsEquipos->all(),
            'posiciones' => DB::table('jugadorposicion')
                ->join('posicion', 'posicion.id_posicion', '=', 'jugadorposicion.id_posicion')
                ->where('jugadorposicion.id_jugador', $idJugador)
                ->pluck('posicion.nombre_posicion')
                ->implode(', '),
            'torneos' => $torneos,
            'inscritos' => $inscritos,
            'encuentros' => $encuentros,
            'sanciones' => Sancion::with('torneo')->where('id_jugador', $idJugador)->orderByDesc('fecha')->get(),
        ]);
    }

    public function inscribir(Request $request, Torneo $torneo)
    {
        session()->flash('seccion', 'torneos');

        $datos = $request->validate([
            'nombre_equipo' => ['required', 'string', 'min:3', 'max:20', 'regex:/^[\pL\pN]+(?:\s[\pL\pN]+)*$/u'],
        ], [
            'nombre_equipo.required' => 'Escribe el nombre de tu equipo.',
            'nombre_equipo.min' => 'El nombre del equipo debe tener mínimo 3 caracteres.',
            'nombre_equipo.max' => 'El nombre del equipo no puede superar los 20 caracteres.',
            'nombre_equipo.regex' => 'El nombre del equipo solo puede contener letras, números y espacios.',
        ]);

        $idJugador = $request->session()->get('usuario')['id_persona'];

        $resultado = DB::transaction(function () use ($torneo, $datos, $idJugador) {
            $bloqueado = Torneo::lockForUpdate()->find($torneo->id_torneo);

            if (!$bloqueado || $bloqueado->estado !== 'Activo') {
                return 'Este torneo ya no recibe inscripciones.';
            }

            $ocupados = Inscripcion::where('id_torneo', $bloqueado->id_torneo)->where('estado', '!=', 'Rechazada')->count();

            if ($ocupados >= $bloqueado->cupos_maximos) {
                return 'Los cupos de ' . $bloqueado->nombre . ' ya están llenos.';
            }

            $yaInscrito = Inscripcion::where('id_torneo', $bloqueado->id_torneo)
                ->whereIn('id_equipo', DB::table('equipojugador')->where('id_jugador', $idJugador)->pluck('id_equipo'))
                ->exists();

            if ($yaInscrito) {
                return 'Ya tienes un equipo inscrito en este torneo.';
            }

            $equipo = Equipo::firstOrCreate(
                ['id_creador' => $idJugador, 'nombre' => trim($datos['nombre_equipo'])],
                ['id_localidad' => $bloqueado->id_localidad, 'id_categoria' => $bloqueado->id_categoria]
            );

            DB::table('equipojugador')->insertOrIgnore([
                'id_equipo' => $equipo->id_equipo,
                'id_jugador' => $idJugador,
                'fecha_ingreso' => now()->toDateString(),
            ]);

            Inscripcion::create([
                'id_equipo' => $equipo->id_equipo,
                'id_torneo' => $bloqueado->id_torneo,
                'fecha' => now()->toDateString(),
                'estado' => 'Pendiente',
            ]);

            return null;
        });

        if ($resultado) {
            return redirect()->route('panel.jugador')->withErrors(['inscripcion' => $resultado]);
        }

        return redirect()->route('panel.jugador')->with('mensaje', '¡Inscripción enviada! El organizador ya ve tu equipo.');
    }
}
