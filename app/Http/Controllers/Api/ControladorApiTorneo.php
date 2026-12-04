<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Torneo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ControladorApiTorneo extends Controller
{
    private array $campos = ['nombre', 'cancha', 'id_localidad', 'id_categoria', 'cupos_maximos', 'fecha_inicio', 'fecha_fin', 'premio', 'estado'];

    public function index(Request $request)
    {
        $consulta = Torneo::with(['localidad', 'categoria'])
            ->withCount('inscripciones')
            ->where('estado', 'Activo')
            ->orderBy('fecha_inicio');

        if ($request->filled('localidad')) {
            $consulta->where('id_localidad', (int) $request->query('localidad'));
        }

        if ($request->filled('categoria')) {
            $consulta->where('id_categoria', (int) $request->query('categoria'));
        }

        if ($request->filled('buscar')) {
            $consulta->where('nombre', 'like', '%' . $request->query('buscar') . '%');
        }

        $torneos = $consulta->get();

        return response()->json([
            'total' => $torneos->count(),
            'data' => $torneos->map(fn (Torneo $torneo) => $this->formatear($torneo))->values(),
        ]);
    }

    public function show(Torneo $torneo)
    {
        $torneo->load(['localidad', 'categoria'])->loadCount('inscripciones');

        return response()->json($this->formatear($torneo));
    }

    public function mis(Request $request)
    {
        $torneos = Torneo::with(['localidad', 'categoria'])
            ->withCount('inscripciones')
            ->where('id_organizador', $request->attributes->get('persona')->id_persona)
            ->orderByDesc('id_torneo')
            ->get();

        return response()->json([
            'total' => $torneos->count(),
            'data' => $torneos->map(fn (Torneo $torneo) => $this->formatear($torneo))->values(),
        ]);
    }

    public function store(Request $request)
    {
        $datos = $this->validar(array_merge(['estado' => 'Activo'], $request->only($this->campos)));

        $torneo = Torneo::create(array_merge($datos, [
            'id_organizador' => $request->attributes->get('persona')->id_persona,
        ]));

        $torneo->load(['localidad', 'categoria'])->loadCount('inscripciones');

        return response()->json($this->formatear($torneo), 201);
    }

    public function update(Request $request, Torneo $torneo)
    {
        if (!$this->puedeModificar($request, $torneo)) {
            return response()->json(['mensaje' => 'Solo el organizador del torneo o un administrador pueden modificarlo.'], 403);
        }

        $actual = [
            'nombre' => $torneo->nombre,
            'cancha' => $torneo->cancha,
            'id_localidad' => $torneo->id_localidad,
            'id_categoria' => $torneo->id_categoria,
            'cupos_maximos' => $torneo->cupos_maximos,
            'fecha_inicio' => $torneo->fecha_inicio->format('Y-m-d'),
            'fecha_fin' => $torneo->fecha_fin ? $torneo->fecha_fin->format('Y-m-d') : null,
            'premio' => $torneo->premio,
            'estado' => $torneo->estado,
        ];

        $datos = $this->validar(array_merge($actual, $request->only($this->campos)));

        $torneo->update($datos);
        $torneo->load(['localidad', 'categoria'])->loadCount('inscripciones');

        return response()->json($this->formatear($torneo));
    }

    public function destroy(Request $request, Torneo $torneo)
    {
        if (!$this->puedeModificar($request, $torneo)) {
            return response()->json(['mensaje' => 'Solo el organizador del torneo o un administrador pueden eliminarlo.'], 403);
        }

        if ($torneo->inscripciones()->exists()) {
            return response()->json(['mensaje' => 'No se puede eliminar un torneo con equipos inscritos. Cámbialo a Cancelado.'], 409);
        }

        $torneo->delete();

        return response()->noContent();
    }

    private function puedeModificar(Request $request, Torneo $torneo): bool
    {
        $persona = $request->attributes->get('persona');

        return $persona->rol === 'administrador' || (int) $torneo->id_organizador === (int) $persona->id_persona;
    }

    private function validar(array $datos): array
    {
        $limites = config('limites');

        return Validator::make($datos, [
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
            'estado' => ['required', 'in:Activo,Cerrado,Cancelado'],
        ], [
            'nombre.required' => 'Escribe el nombre del torneo.',
            'nombre.min' => 'El nombre del torneo debe tener mínimo 3 caracteres.',
            'nombre.max' => 'El nombre del torneo no puede superar los 20 caracteres.',
            'cancha.required' => 'Escribe el nombre de la cancha.',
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
            'premio.integer' => 'El premio debe ser un número entero en pesos.',
            'estado.in' => 'El estado debe ser Activo, Cerrado o Cancelado.',
        ])->validate();
    }

    private function formatear(Torneo $torneo): array
    {
        return [
            'id' => $torneo->id_torneo,
            'nombre' => $torneo->nombre,
            'cancha' => $torneo->cancha,
            'premio' => $torneo->premio,
            'fecha_inicio' => $torneo->fecha_inicio->format('Y-m-d'),
            'fecha_fin' => $torneo->fecha_fin ? $torneo->fecha_fin->format('Y-m-d') : null,
            'cupos_maximos' => $torneo->cupos_maximos,
            'inscritos' => $torneo->inscripciones_count ?? 0,
            'estado' => $torneo->estado,
            'localidad' => ['id' => $torneo->localidad->id_localidad, 'nombre' => $torneo->localidad->nombre],
            'categoria' => ['id' => $torneo->categoria->id_categoria, 'nombre' => $torneo->categoria->nombre_categoria],
        ];
    }
}
