<?php

namespace App\Http\Controllers;

use App\Models\UsuarioBD;
use Barryvdh\DomPDF\Facade\Pdf;

class ReporteController extends Controller
{
    public function usuarios()
    {
        $usuarios = UsuarioBD::with('telefonoRegistro')->orderBy('id_persona')->get();
        $pdf = Pdf::loadView('reportes.usuarios', compact('usuarios'));
        return $pdf->download('reporte_personas_futplay.pdf');
    }
}
