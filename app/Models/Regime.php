<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Regime extends Model
{
    protected $table = 'regimes';
    protected $primaryKey = 'Id_Regime';
    public $timestamps = false;

    protected $fillable = ['descricao', 'Ativo', 'data_create'];

    protected $casts = ['Ativo' => 'boolean', 'data_create' => 'datetime'];

    public function scopeAtivos($query)
    {
        return $query->where('Ativo', 1);
    }
}
