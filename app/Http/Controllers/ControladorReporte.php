<?php

namespace App\Http\Controllers;

use App\Models\Inscripcion;
use App\Models\PerfilProfesional;
use App\Models\Torneo;
use App\Models\UsuarioBD;
use Illuminate\Support\Facades\DB;

class ControladorReporte extends Controller
{
    public function resumen()
    {
        return view('reportes.resumen', [
            'generado' => now()->format('d/m/Y H:i'),
            'porRol' => UsuarioBD::select('rol', DB::raw('count(*) as total'))->groupBy('rol')->orderBy('rol')->get(),
            'porEstado' => Torneo::select('estado', DB::raw('count(*) as total'), DB::raw('sum(premio) as premios'))->groupBy('estado')->get(),
            'torneos' => Torneo::with(['localidad', 'categoria'])->withCount('inscripciones')->orderByDesc('id_torneo')->get(),
            'sueldos' => PerfilProfesional::select(
                'rol',
                DB::raw('count(*) as total'),
                DB::raw('avg(sueldo) as promedio'),
                DB::raw('min(sueldo) as minimo'),
                DB::raw('max(sueldo) as maximo')
            )->groupBy('rol')->get(),
        ]);
    }

    public function csv(string $tipo)
    {
        [$encabezados, $filas] = match ($tipo) {
            'usuarios' => $this->usuarios(),
            'torneos' => $this->torneos(),
            'inscripciones' => $this->inscripciones(),
            'sueldos' => $this->sueldos(),
        };

        return response()->streamDownload(function () use ($encabezados, $filas) {
            $salida = fopen('php://output', 'w');
            fwrite($salida, "\xEF\xBB\xBF");
            fputcsv($salida, $encabezados, ';', '"', '\\');

            foreach ($filas as $fila) {
                fputcsv($salida, array_map([$this, 'limpiar'], $fila), ';', '"', '\\');
            }

            fclose($salida);
        }, 'futplay_' . $tipo . '_' . now()->format('Ymd_His') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function usuarios(): array
    {
        $filas = UsuarioBD::with('telefonoRegistro')->orderBy('id_persona')->get()->map(fn ($u) => [
            $u->nombre,
            $u->tipo_documento . ' ' . $u->num_documento,
            $u->correo,
            $u->telefono ?? '',
            $u->rol,
            $u->estado,
        ])->all();

        return [['Nombre', 'Documento', 'Correo', 'Teléfono', 'Rol', 'Estado'], $filas];
    }

    private function torneos(): array
    {
        $filas = Torneo::with(['organizador', 'localidad', 'categoria'])->withCount('inscripciones')->orderBy('id_torneo')->get()->map(fn ($t) => [
            $t->nombre,
            $t->organizador->nombre,
            $t->localidad->nombre,
            $t->categoria->nombre_categoria,
            $t->cancha,
            $t->premio,
            $t->fecha_inicio->format('Y-m-d'),
            $t->fecha_fin ? $t->fecha_fin->format('Y-m-d') : '',
            $t->cupos_maximos,
            $t->inscripciones_count,
            $t->estado,
        ])->all();

        return [['Torneo', 'Organizador', 'Localidad', 'Categoría', 'Cancha', 'Premio', 'Inicio', 'Fin', 'Cupos', 'Inscritos', 'Estado'], $filas];
    }

    private function inscripciones(): array
    {
        $filas = Inscripcion::with(['equipo', 'torneo'])->orderBy('id_inscripcion')->get()->map(fn ($i) => [
            $i->equipo->nombre,
            $i->torneo->nombre,
            $i->fecha->format('Y-m-d'),
            $i->estado,
        ])->all();

        return [['Equipo', 'Torneo', 'Fecha', 'Estado'], $filas];
    }

    private function sueldos(): array
    {
        $filas = PerfilProfesional::join('personas', 'personas.id_persona', '=', 'perfil_profesional.id_persona')
            ->orderBy('perfil_profesional.rol')
            ->get(['personas.primer_nombre', 'personas.primer_apellido', 'perfil_profesional.rol', 'perfil_profesional.sueldo', 'perfil_profesional.disponibilidad'])
            ->map(fn ($p) => [$p->primer_nombre . ' ' . $p->primer_apellido, $p->rol, $p->sueldo, $p->disponibilidad])
            ->all();

        return [['Nombre', 'Rol', 'Sueldo', 'Disponibilidad'], $filas];
    }

    private function limpiar($valor)
    {
        if (is_string($valor) && $valor !== '' && in_array($valor[0], ['=', '+', '-', '@'], true)) {
            return "'" . $valor;
        }

        return $valor;
    }
}
