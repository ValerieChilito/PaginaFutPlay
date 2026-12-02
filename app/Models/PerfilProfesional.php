<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerfilProfesional extends Model
{
    protected $table = 'perfil_profesional';
    protected $primaryKey = 'id_persona';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = ['id_persona', 'rol', 'categoria', 'experiencia', 'sueldo', 'disponibilidad'];

    protected function casts(): array
    {
        return ['sueldo' => 'integer'];
    }
}
