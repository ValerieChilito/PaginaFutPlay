<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RespuestaEntrenador extends Model
{
    protected $table = 'respuesta_entrenador';
    protected $primaryKey = 'id_respuesta';
    public $timestamps = false;

    protected $fillable = ['id_torneo', 'id_entrenador', 'estado', 'pago'];

    protected function casts(): array
    {
        return ['pago' => 'integer'];
    }

    public function torneo(): BelongsTo
    {
        return $this->belongsTo(Torneo::class, 'id_torneo', 'id_torneo');
    }

    public function entrenador(): BelongsTo
    {
        return $this->belongsTo(UsuarioBD::class, 'id_entrenador', 'id_persona');
    }
}
