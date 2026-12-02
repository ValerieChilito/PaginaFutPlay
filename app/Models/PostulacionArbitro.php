<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PostulacionArbitro extends Model
{
    protected $table = 'postulacion_arbitro';
    protected $primaryKey = 'id_postulacion';
    public $timestamps = false;

    protected $fillable = ['id_convocatoria', 'id_arbitro', 'nota', 'estado'];

    public function convocatoria(): BelongsTo
    {
        return $this->belongsTo(ConvocatoriaArbitro::class, 'id_convocatoria', 'id_convocatoria');
    }

    public function arbitro(): BelongsTo
    {
        return $this->belongsTo(UsuarioBD::class, 'id_arbitro', 'id_persona');
    }
}
