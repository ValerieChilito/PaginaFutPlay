<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class UsuarioBD extends Model
{
    protected $table = 'personas';
    protected $primaryKey = 'id_persona';
    public $timestamps = false;

    protected $fillable = [
        'tipo_documento',
        'num_documento',
        'primer_nombre',
        'segundo_nombre',
        'primer_apellido',
        'segundo_apellido',
        'correo',
        'fecha_nacimiento',
        'password',
        'rol',
        'estado',
    ];

    protected $hidden = ['password'];

    public function telefonoRegistro(): HasOne
    {
        return $this->hasOne(Telefono::class, 'id_persona', 'id_persona');
    }

    public function perfil(): HasOne
    {
        return $this->hasOne(PerfilProfesional::class, 'id_persona', 'id_persona');
    }

    public function getNombreAttribute(): string
    {
        return trim(preg_replace('/\s+/', ' ', $this->primer_nombre . ' ' . $this->segundo_nombre . ' ' . $this->primer_apellido . ' ' . $this->segundo_apellido));
    }

    public function getTelefonoAttribute(): ?string
    {
        return $this->telefonoRegistro?->num_telefono;
    }
}
