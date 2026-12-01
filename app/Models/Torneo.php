<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Torneo extends Model
{
    /**
     * Nombre real de la tabla en MySQL.
     */
    protected $table = 'torneo';

    /**
     * Clave primaria de la tabla.
     */
    protected $primaryKey = 'id_torneo';

    /**
     * La tabla no utiliza created_at ni updated_at.
     */
    public $timestamps = false;

    /**
     * Campos permitidos para insertar y actualizar.
     */
    protected $fillable = [
        'id_localidad',
        'id_categoria',
        'id_organizador',
        'nombre',
        'fecha_inicio',
        'fecha_fin',
        'estado',
        'cupos_maximos',
    ];
}