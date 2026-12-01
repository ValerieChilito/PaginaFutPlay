<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class UsuarioBD extends Model
{
    /**
     * Nombre real de la tabla en MySQL.
     */
    protected $table = 'personas';

    /**
     * Clave primaria de la tabla.
     */
    protected $primaryKey = 'id_persona';

    /**
     * Indica que la clave primaria es autoincremental.
     */
    public $incrementing = true;

    /**
     * Tipo de datos de la clave primaria.
     */
    protected $keyType = 'int';

    /**
     * La tabla no utiliza created_at ni updated_at.
     */
    public $timestamps = false;

    /**
     * Campos permitidos para insertar y actualizar.
     */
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
    ];

    /**
     * Evita mostrar la contraseña al convertir
     * el modelo en un arreglo o JSON.
     */
    protected $hidden = [
        'password',
    ];

    /**
     * Relación entre personas y telefono.
     * Una persona puede tener un teléfono registrado.
     */
    public function telefonoRegistro(): HasOne
    {
        return $this->hasOne(
            Telefono::class,
            'id_persona',
            'id_persona'
        );
    }

    /**
     * Obtiene el nombre completo de la persona.
     */
    public function getNombreAttribute(): string
    {
        return trim(
            $this->primer_nombre . ' ' .
            ($this->segundo_nombre ?? '') . ' ' .
            $this->primer_apellido . ' ' .
            ($this->segundo_apellido ?? '')
        );
    }
}