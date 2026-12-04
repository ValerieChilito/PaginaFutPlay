<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Localidad;
use App\Models\PerfilProfesional;
use App\Models\Torneo;
use App\Models\UsuarioBD;
use Illuminate\Support\Facades\DB;

class ControladorApiCatalogo extends Controller
{
    public function localidades()
    {
        return response()->json(Localidad::orderBy('nombre')->get()->map(fn ($l) => ['id' => $l->id_localidad, 'nombre' => $l->nombre]));
    }

    public function categorias()
    {
        return response()->json(Categoria::orderBy('id_categoria')->get()->map(fn ($c) => ['id' => $c->id_categoria, 'nombre' => $c->nombre_categoria]));
    }

    public function posiciones()
    {
        $filas = DB::table('clasificacion')
            ->join('equipo', 'equipo.id_equipo', '=', 'clasificacion.id_equipo')
            ->join('torneo', 'torneo.id_torneo', '=', 'clasificacion.id_torneo')
            ->orderByDesc('clasificacion.puntos')
            ->orderByDesc('clasificacion.goles_diferencia')
            ->limit(20)
            ->get([
                'equipo.nombre as equipo',
                'torneo.nombre as torneo',
                'clasificacion.partidos_jugados as pj',
                'clasificacion.partidos_ganados as pg',
                'clasificacion.puntos as pts',
            ]);

        return response()->json(['total' => $filas->count(), 'data' => $filas]);
    }

    public function resumen()
    {
        return response()->json([
            'usuarios_por_rol' => UsuarioBD::select('rol', DB::raw('count(*) as total'))->groupBy('rol')->pluck('total', 'rol'),
            'torneos_por_estado' => Torneo::select('estado', DB::raw('count(*) as total'))->groupBy('estado')->pluck('total', 'estado'),
            'sueldo_promedio_por_rol' => PerfilProfesional::select('rol', DB::raw('round(avg(sueldo)) as promedio'))->groupBy('rol')->pluck('promedio', 'rol'),
        ]);
    }
}
