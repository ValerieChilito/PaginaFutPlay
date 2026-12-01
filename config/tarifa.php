<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ControladorTarifa extends Controller
{
    public function guardar(Request $request)
    {
        $sesion = $request->session()->get('usuario');

        // Solo el árbitro puede fijar su tarifa
        if (!$sesion || ($sesion['rolCodigo'] ?? null) !== 'arbitro') {
            return redirect()->route('login');
        }

        $tarifas = config('tarifas');
        $niveles = array_keys($tarifas);

        $validador = Validator::make($request->all(), [
            'nivel'     => ['required', 'in:' . implode(',', $niveles)],
            'categoria' => ['required', 'string'],
            'tarifa'    => ['required', 'integer', 'min:1'],
        ], [
            'nivel.in'        => 'Selecciona un nivel válido.',
            'tarifa.required' => 'Escribe la tarifa.',
            'tarifa.integer'  => 'La tarifa debe ser un número entero, sin puntos ni símbolos.',
        ]);

        if ($validador->fails()) {
            return back()->withInput()->withErrors($validador);
        }

        $nivel     = $request->input('nivel');
        $categoria = $request->input('categoria');
        $tarifa    = (int) $request->input('tarifa');

        // La categoría debe existir dentro del nivel elegido
        if ($categoria === 'etiqueta' || !isset($tarifas[$nivel][$categoria])) {
            return back()->withInput()->withErrors(['tarifa' => 'Selecciona una categoría válida.']);
        }

        [$min, $max] = $tarifas[$nivel][$categoria];

        if ($tarifa < $min || $tarifa > $max) {
            $rango = $min === $max
                ? '$' . number_format($min, 0, ',', '.')
                : '$' . number_format($min, 0, ',', '.') . ' y $' . number_format($max, 0, ',', '.');

            return back()->withInput()->withErrors([
                'tarifa' => 'La tarifa para esta categoría debe estar entre ' . $rango . ' COP por partido.',
            ]);
        }

        // Aquí guardas la tarifa (en tu repositorio / base de datos)
        // $this->repositorio->guardarTarifa($sesion['correo'], $nivel, $categoria, $tarifa);

        return back()->with('mensaje', 'Tarifa guardada correctamente.');
    }
}


// Límites de tarifa por partido (COP): [mínimo, máximo]
return [
    'aficionado' => [
        'etiqueta'     => 'Aficionado / Local',
        'arbitro_unico' => [50000, 90000],
        'terna'         => [130000, 260000],
    ],
    'departamental' => [
        'etiqueta'        => 'Departamental / Liga',
        'juez_central'    => [90000, 180000],
        'juez_linea'      => [50000, 100000],
        'terna'           => [200000, 400000],
        'deporte_salon'   => [70000, 150000],
    ],
    'nacional' => [
        'etiqueta'            => 'Nacional / Profesional',
        'central_profesional' => [3075000, 3075000],
        'asistente_var'       => [2152000, 2152000],
        'avar'                => [1541000, 1541000],
        'cuarto_arbitro'      => [311000, 311000],
        'central_segunda'     => [400000, 1200000],
        'otros_deportes'      => [150000, 450000],
    ],
];