<?php

namespace App\Http\Controllers;

use App\Models\PerfilProfesional;
use App\Models\Torneo;
use App\Models\UsuarioBD;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class ControladorAdministrador extends Controller
{
    public function panel(Request $request)
    {
        $usuarios = UsuarioBD::with('telefonoRegistro')->orderBy('id_persona')->get();

        return view('dashboards.administrador', [
            'sesion' => $request->session()->get('usuario'),
            'usuarios' => $usuarios,
            'torneos' => Torneo::with(['organizador', 'localidad', 'categoria'])->withCount('inscripciones')->orderByDesc('id_torneo')->get(),
            'perfiles' => PerfilProfesional::join('personas', 'personas.id_persona', '=', 'perfil_profesional.id_persona')
                ->orderBy('perfil_profesional.rol')
                ->get(['perfil_profesional.*', 'personas.primer_nombre', 'personas.primer_apellido', 'personas.correo']),
            'resumen' => [
                'usuarios' => $usuarios->count(),
                'activos' => $usuarios->where('estado', 'Activo')->count(),
                'suspendidos' => $usuarios->where('estado', 'Suspendido')->count(),
                'torneos' => Torneo::count(),
                'torneosActivos' => Torneo::where('estado', 'Activo')->count(),
            ],
            'porRol' => $usuarios->groupBy('rol')->map->count(),
        ]);
    }

    public function actualizarUsuario(Request $request, UsuarioBD $persona)
    {
        session()->flash('seccion', 'usuarios');

        if ((int) $persona->id_persona === (int) $request->session()->get('usuario')['id_persona']) {
            return redirect()->route('panel.administrador')->withErrors(['usuario' => 'No puedes cambiar el rol ni el estado de tu propia cuenta.']);
        }

        $datos = $request->validate([
            'rol' => ['required', 'in:jugador,organizador,arbitro,entrenador,administrador'],
            'estado' => ['required', 'in:Activo,Suspendido'],
        ], [
            'rol.in' => 'Selecciona un rol válido.',
            'estado.in' => 'Selecciona un estado válido.',
        ]);

        $persona->update($datos);

        if (!in_array($datos['rol'], ['arbitro', 'entrenador'], true)) {
            PerfilProfesional::where('id_persona', $persona->id_persona)->delete();
        } else {
            PerfilProfesional::where('id_persona', $persona->id_persona)->where('rol', '!=', $datos['rol'])->delete();
        }

        return redirect()->route('panel.administrador')->with('mensaje', 'La cuenta de ' . $persona->nombre . ' fue actualizada.');
    }

    public function eliminarUsuario(Request $request, UsuarioBD $persona)
    {
        session()->flash('seccion', 'usuarios');

        if ((int) $persona->id_persona === (int) $request->session()->get('usuario')['id_persona']) {
            return redirect()->route('panel.administrador')->withErrors(['usuario' => 'No puedes eliminar tu propia cuenta.']);
        }

        try {
            $persona->delete();
        } catch (QueryException $excepcion) {
            return redirect()->route('panel.administrador')
                ->withErrors(['usuario' => 'No se puede eliminar a ' . $persona->nombre . ' porque tiene registros asociados. Suspende su cuenta en su lugar.']);
        }

        return redirect()->route('panel.administrador')->with('mensaje', 'La cuenta fue eliminada.');
    }

    public function actualizarTorneo(Request $request, Torneo $torneo)
    {
        session()->flash('seccion', 'torneos');

        $datos = $request->validate([
            'estado' => ['required', 'in:Activo,Cerrado,Cancelado'],
        ], [
            'estado.in' => 'Selecciona un estado válido.',
        ]);

        $torneo->update($datos);

        return redirect()->route('panel.administrador')->with('mensaje', 'El torneo ' . $torneo->nombre . ' ahora está ' . strtolower($datos['estado']) . '.');
    }

    public function eliminarTorneo(Request $request, Torneo $torneo)
    {
        session()->flash('seccion', 'torneos');

        if ($torneo->inscripciones()->exists()) {
            return redirect()->route('panel.administrador')->withErrors(['torneo' => 'No puedes eliminar un torneo con equipos inscritos. Cámbialo a Cancelado.']);
        }

        try {
            $torneo->delete();
        } catch (QueryException $excepcion) {
            return redirect()->route('panel.administrador')->withErrors(['torneo' => 'No se puede eliminar el torneo porque tiene registros asociados.']);
        }

        return redirect()->route('panel.administrador')->with('mensaje', 'El torneo fue eliminado.');
    }
}
