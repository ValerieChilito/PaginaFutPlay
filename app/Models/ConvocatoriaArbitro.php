<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ConvocatoriaArbitro extends Model
{
    protected $table = 'convocatoria_arbitro';
    protected $primaryKey = 'id_convocatoria';
    public $timestamps = false;

    protected $fillable = ['id_torneo', 'fecha_partido', 'pago', 'estado'];

    protected function casts(): array
    {
        return [
            'fecha_partido' => 'date:Y-m-d',
            'pago' => 'integer',
        ];
    }

    public function torneo(): BelongsTo
    {
        return $this->belongsTo(Torneo::class, 'id_torneo', 'id_torneo');
    }

    public function postulaciones(): HasMany
    {
        return $this->hasMany(PostulacionArbitro::class, 'id_convocatoria', 'id_convocatoria');
    }
}
