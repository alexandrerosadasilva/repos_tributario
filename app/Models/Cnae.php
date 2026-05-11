<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cnae extends Model
{
    protected $table = 'cnaes';
    protected $primaryKey = 'Id_Cnae';
    public $timestamps = false;

    protected $fillable = ['desc_cnae', 'numero_cnae', 'ativo', 'data_create'];

    protected $casts = ['ativo' => 'boolean', 'data_create' => 'datetime'];

    public function scopeAtivos($query)
    {
        return $query->where('ativo', 1);
    }
}
