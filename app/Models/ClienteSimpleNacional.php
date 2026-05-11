<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClienteSimpleNacional extends Model
{
    protected $table = 'cliente_simples_nacional';

    protected $fillable = [
        'cliente_id',
        'anexo_id',
        'receita_anual',
        'data_vencimento',
        'ativo',
    ];

    protected $casts = [
        'receita_anual'    => 'decimal:2',
        'data_vencimento'  => 'datetime',
        'ativo'            => 'boolean',
    ];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function anexo(): BelongsTo
    {
        return $this->belongsTo(SimplesNacionalAnexo::class, 'anexo_id');
    }

    public function calcularImpostos()
    {
        if (!$this->receita_anual || !$this->anexo) {
            return null;
        }

        $receita = $this->receita_anual;
        $faixa = SimplesNacionalFaixa::where('anexo_id', $this->anexo_id)
                                     ->porReceita($receita);

        if (!$faixa) {
            return null;
        }

        $impostoTotal = ($receita * $faixa->aliquota / 100) - $faixa->valor_deducao;

        $reparticoes = $faixa->reparticoes;
        $resultado = [
            'receita'           => $receita,
            'faixa'             => $faixa->numero_faixa,
            'aliquota'          => $faixa->aliquota,
            'imposto_total'     => max(0, $impostoTotal),
            'valor_deducao'     => $faixa->valor_deducao,
            'tributos'          => [],
        ];

        foreach ($reparticoes as $rep) {
            $valor = ($impostoTotal * $rep->percentual / 100);
            $resultado['tributos'][$rep->tributo] = [
                'percentual' => $rep->percentual,
                'valor'      => max(0, $valor),
                'descricao'  => $rep->getNomeTributo(),
            ];
        }

        return $resultado;
    }
}
