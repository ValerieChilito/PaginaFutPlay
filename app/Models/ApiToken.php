<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApiToken extends Model
{
    protected $table = 'api_token';
    protected $primaryKey = 'id_token';
    public $timestamps = false;

    protected $fillable = ['id_persona', 'token_hash', 'expira_en'];

    protected function casts(): array
    {
        return ['expira_en' => 'datetime'];
    }
}
