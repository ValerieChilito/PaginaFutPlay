<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Telefono extends Model
{
    protected $table = 'telefono';
    protected $primaryKey = 'id_telefono';
    public $timestamps = false;

    protected $fillable = ['id_persona', 'tipo_telefono', 'num_telefono'];
}
