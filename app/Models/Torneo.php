<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Torneo extends Model
{
    protected $table = 'torneo';
    protected $primaryKey = 'id_torneo';
    public $timestamps = false;

    protected $fillable = [
        'id_localidad',
        'id_categoria',
        'id_organizador',
        'nombre',
        'cancha',
        'premio',
        'fecha_inicio',
        'fecha_fin',
        'estado',
        'cupos_maximos',
    ];

    protected function casts(): array
    {
        return [
            'fecha_inicio' => 'date:Y-m-d',
            'fecha_fin' => 'date:Y-m-d',
            'premio' => 'integer',
        ];
    }

    public function localidad(): BelongsTo
    {
        return $this->belongsTo(Localidad::class, 'id_localidad', 'id_localidad');
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'id_categoria', 'id_categoria');
    }

    public function organizador(): BelongsTo
    {
        return $this->belongsTo(UsuarioBD::class, 'id_organizador', 'id_persona');
    }

    public function inscripciones(): HasMany
    {
        return $this->hasMany(Inscripcion::class, 'id_torneo', 'id_torneo');
    }

    public function convocatorias(): HasMany
    {
        return $this->hasMany(ConvocatoriaArbitro::class, 'id_torneo', 'id_torneo');
    }

    public function respuestasEntrenador(): HasMany
    {
        return $this->hasMany(RespuestaEntrenador::class, 'id_torneo', 'id_torneo');
    }
}
