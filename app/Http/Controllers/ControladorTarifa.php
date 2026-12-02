<?php

namespace App\Http\Controllers;

use App\Models\PerfilProfesional;
use Illuminate\Http\Request;

class ControladorTarifa extends Controller
{
    public function guardar(Request $request)
    {
        $sesion = $request->session()->get('usuario');
        $rol = $sesion['rolCodigo'];
        $limites = config('limites.' . $rol);

        session()->flash('seccion', $rol === 'arbitro' ? 'perfil-arbitral' : 'mi-sueldo');

        $reglas = [
            'sueldo' => ['bail', 'required', 'integer', function ($atributo, $valor, $fail) use ($limites) {
                if ((int) $valor < 0) {
                    $fail('El sueldo no puede ser negativo.');
                } elseif ((int) $valor < $limites['min'] || (int) $valor > $limites['max']) {
                    $fail('El sueldo debe estar entre $' . number_format($limites['min'], 0, ',', '.') . ' y $' . number_format($limites['max'], 0, ',', '.') . '.');
                }
            }],
        ];

        $mensajes = [
            'sueldo.required' => 'Escribe el sueldo.',
            'sueldo.integer' => 'El sueldo debe ser un número entero en pesos, sin puntos ni símbolos.',
        ];

        $campos = ['sueldo'];

        if ($rol === 'arbitro') {
            $reglas['categoria'] = ['required', 'in:Aficionado / Local,Departamental / Liga,Nacional / Profesional'];
            $reglas['experiencia'] = ['required', 'integer', 'between:0,60'];
            $mensajes['categoria.in'] = 'Selecciona una categoría arbitral válida.';
            $mensajes['experiencia.between'] = 'Los años de experiencia deben estar entre 0 y 60.';
            $mensajes['experiencia.integer'] = 'Los años de experiencia deben ser un número entero.';
            $campos = ['sueldo', 'categoria', 'experiencia'];
        }

        $datos = $request->validate($reglas, $mensajes);

        PerfilProfesional::updateOrCreate(
            ['id_persona' => $sesion['id_persona']],
            array_merge(['rol' => $rol], collect($datos)->only($campos)->all())
        );

        return redirect()->route('panel.' . $rol)->with('mensaje', 'Tus datos se guardaron correctamente.');
    }
}
