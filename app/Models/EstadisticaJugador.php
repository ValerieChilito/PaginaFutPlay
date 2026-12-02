<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EstadisticaJugador extends Model
{
    protected $table = 'estadistica_jugador';
    protected $primaryKey = 'id_jugador';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = ['id_jugador', 'partidos', 'goles', 'asistencias', 'minutos', 'amarillas', 'rojas'];
}
