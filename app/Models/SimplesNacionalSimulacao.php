<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SimplesNacionalSimulacao extends Model
{
    protected $table = 'simples_nacional_simulacoes';
    protected $guarded = [];

    protected $casts = [
        'receita_simulada' => 'decimal:2',
        'aliquota_utilizada' => 'decimal:2',
        'imposto_total' => 'decimal:2',
        'valor_deducao' => 'decimal:2',
        'reparticoes' => 'array',
    ];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    public function anexo(): BelongsTo
    {
        return $this->belongsTo(SimplesNacionalAnexo::class);
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeDoCliente($query, $clienteId)
    {
        return $query->where('cliente_id', $clienteId);
    }

    public function scopeUltima($query)
    {
        return $query->latest('created_at')->first();
    }
}
