<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cliente extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'nome',
        'email',
        'cpf_cnpj',
        'telefone',
        'endereco',
        'cidade',
        'uf',
        'cep',
        'tipo',
        'ativo',
    ];

    protected $casts = [
        'ativo' => 'boolean',
    ];

    public function scopeAtivos($query)
    {
        return $query->where('ativo', true);
    }

    public function simplesNacional(): HasOne
    {
        return $this->hasOne(ClienteSimpleNacional::class, 'cliente_id')->where('ativo', true);
    }
}
