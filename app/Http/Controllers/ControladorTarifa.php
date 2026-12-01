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