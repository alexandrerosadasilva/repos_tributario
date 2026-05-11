<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SimplesNacionalAnexo extends Model
{
    protected $table = 'simples_nacional_anexos';

    protected $fillable = [
        'numero',
        'descricao',
        'observacoes',
        'ativo',
    ];

    protected $casts = [
        'ativo' => 'boolean',
    ];

    public function faixas(): HasMany
    {
        return $this->hasMany(SimplesNacionalFaixa::class, 'anexo_id');
    }

    public function clientes(): HasMany
    {
        return $this->hasMany(ClienteSimpleNacional::class, 'anexo_id');
    }

    public function scopeAtivos($query)
    {
        return $query->where('ativo', true);
    }
}
