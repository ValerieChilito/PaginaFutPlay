<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Partido extends Model
{
    protected $table = 'partido';
    protected $primaryKey = 'id_partido';
    public $timestamps = false;

    protected $fillable = [
        'id_torneo',
        'id_equipo_local',
        'id_equipo_visitante',
        'id_arbitro',
        'fecha',
        'hora',
        'marcador_local',
        'marcador_visitante',
        'estado',
    ];

    protected function casts(): array
    {
        return ['fecha' => 'date:Y-m-d'];
    }

    public function torneo(): BelongsTo
    {
        return $this->belongsTo(Torneo::class, 'id_torneo', 'id_torneo');
    }

    public function local(): BelongsTo
    {
        return $this->belongsTo(Equipo::class, 'id_equipo_local', 'id_equipo');
    }

    public function visitante(): BelongsTo
    {
        return $this->belongsTo(Equipo::class, 'id_equipo_visitante', 'id_equipo');
    }
}
