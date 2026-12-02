<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IntentoLogin extends Model
{
    protected $table = 'intento_login';
    protected $primaryKey = 'correo';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = ['correo', 'intentos', 'bloqueado_hasta'];

    protected function casts(): array
    {
        return ['bloqueado_hasta' => 'datetime'];
    }
}
