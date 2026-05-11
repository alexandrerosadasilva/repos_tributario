<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SimplesNacionalReparticao extends Model
{
    protected $table = 'simples_nacional_reparticoes';

    protected $fillable = [
        'faixa_id',
        'tributo',
        'percentual',
    ];

    protected $casts = [
        'percentual' => 'decimal:2',
    ];

    const TRIBUTOS = [
        'IRPJ' => 'Imposto de Renda Pessoa Jurídica',
        'CSLL' => 'Contribuição Social sobre Lucro Líquido',
        'Cofins' => 'Contribuição para o Financiamento da Seguridade Social',
        'PIS' => 'Programa de Integração Social',
        'CPP' => 'Contribuição Patronal Previdenciária',
        'ISS' => 'Imposto Sobre Serviços',
    ];

    public function faixa(): BelongsTo
    {
        return $this->belongsTo(SimplesNacionalFaixa::class, 'faixa_id');
    }

    public function getNomeTributo()
    {
        return self::TRIBUTOS[$this->tributo] ?? $this->tributo;
    }
}
