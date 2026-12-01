<?php

namespace App\Http\Controllers;

use App\Models\UsuarioBD;
use App\Models\Telefono;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UsuarioCRUDController extends Controller
{
    public function index()
    {
        $usuarios = UsuarioBD::with('telefonoRegistro')->orderBy('id_persona')->get();
        return view('usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        return view('usuarios.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'tipo_documento' => ['required', 'string', 'max:20'],
            'num_documento' => ['required', 'string', 'max:20', 'unique:personas,num_documento'],
            'primer_nombre' => ['required', 'string', 'max:25'],
            'segundo_nombre' => ['nullable', 'string', 'max:25'],
            'primer_apellido' => ['required', 'string', 'max:25'],
            'segundo_apellido' => ['nullable', 'string', 'max:25'],
            'correo' => ['required', 'email', 'max:100', 'unique:personas,correo'],
            'telefono' => ['required', 'digits_between:10,15'],
            'rol' => ['required', 'in:jugador,organizador,arbitro,entrenador,administrador'],
            'password' => ['required', 'min:8'],
        ]);

        DB::transaction(function () use ($datos) {
            $persona = UsuarioBD::create([
                'tipo_documento' => $datos['tipo_documento'],
                'num_documento' => $datos['num_documento'],
                'primer_nombre' => $datos['primer_nombre'],
                'segundo_nombre' => $datos['segundo_nombre'] ?? null,
                'primer_apellido' => $datos['primer_apellido'],
                'segundo_apellido' => $datos['segundo_apellido'] ?? null,
                'correo' => $datos['correo'],
                'rol' => $datos['rol'],
                'password' => Hash::make($datos['password']),
            ]);
            Telefono::create(['id_persona' => $persona->id_persona, 'tipo_telefono' => 'Celular', 'num_telefono' => $datos['telefono']]);
        });

        return redirect()->route('usuarios.index')->with('mensaje', 'Persona registrada correctamente.');
    }

    public function edit($id)
    {
        $usuario = UsuarioBD::with('telefonoRegistro')->findOrFail($id);
        return view('usuarios.edit', compact('usuario'));
    }

    public function update(Request $request, $id)
    {
        $usuario = UsuarioBD::with('telefonoRegistro')->findOrFail($id);
        $datos = $request->validate([
            'tipo_documento' => ['required', 'string', 'max:20'],
            'num_documento' => ['required', 'string', 'max:20', Rule::unique('personas', 'num_documento')->ignore($usuario->id_persona, 'id_persona')],
            'primer_nombre' => ['required', 'string', 'max:25'],
            'segundo_nombre' => ['nullable', 'string', 'max:25'],
            'primer_apellido' => ['required', 'string', 'max:25'],
            'segundo_apellido' => ['nullable', 'string', 'max:25'],
            'correo' => ['required', 'email', 'max:100', Rule::unique('personas', 'correo')->ignore($usuario->id_persona, 'id_persona')],
            'telefono' => ['required', 'digits_between:10,15'],
            'rol' => ['required', 'in:jugador,organizador,arbitro,entrenador,administrador'],
            'password' => ['nullable', 'min:8'],
        ]);

        DB::transaction(function () use ($usuario, $datos) {
            $cambios = collect($datos)->except(['telefono', 'password'])->all();
            if (!empty($datos['password'])) $cambios['password'] = Hash::make($datos['password']);
            $usuario->update($cambios);
            Telefono::updateOrCreate(
                ['id_persona' => $usuario->id_persona],
                ['tipo_telefono' => 'Celular', 'num_telefono' => $datos['telefono']]
            );
        });

        return redirect()->route('usuarios.index')->with('mensaje', 'Persona actualizada correctamente.');
    }

    public function destroy($id)
    {
        $usuario = UsuarioBD::findOrFail($id);
        DB::transaction(function () use ($usuario) {
            Telefono::where('id_persona', $usuario->id_persona)->delete();
            $usuario->delete();
        });
        return redirect()->route('usuarios.index')->with('mensaje', 'Persona eliminada correctamente.');
    }
}
