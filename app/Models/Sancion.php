<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sancion extends Model
{
    protected $table = 'sancion';
    protected $primaryKey = 'id_sancion';
    public $timestamps = false;

    protected $fillable = ['id_jugador', 'id_torneo', 'tipo', 'motivo', 'estado', 'fecha'];

    public function torneo(): BelongsTo
    {
        return $this->belongsTo(Torneo::class, 'id_torneo', 'id_torneo');
    }
}
