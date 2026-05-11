<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SimplesNacionalFaixa extends Model
{
    protected $table = 'simples_nacional_faixas';

    protected $fillable = [
        'anexo_id',
        'numero_faixa',
        'receita_minima',
        'receita_maxima',
        'aliquota',
        'valor_deducao',
    ];

    protected $casts = [
        'receita_minima'   => 'decimal:2',
        'receita_maxima'   => 'decimal:2',
        'aliquota'         => 'decimal:2',
        'valor_deducao'    => 'decimal:2',
    ];

    public function anexo(): BelongsTo
    {
        return $this->belongsTo(SimplesNacionalAnexo::class, 'anexo_id');
    }

    public function reparticoes(): HasMany
    {
        return $this->hasMany(SimplesNacionalReparticao::class, 'faixa_id');
    }

    public function scopePorReceita($query, $receita)
    {
        return $query->where('receita_minima', '<=', $receita)
                     ->where(function ($q) use ($receita) {
                         $q->whereNull('receita_maxima')
                           ->orWhere('receita_maxima', '>=', $receita);
                     })
                     ->first();
    }
}
