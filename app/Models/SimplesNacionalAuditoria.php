<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SimplesNacionalAuditoria extends Model
{
    protected $table = 'simples_nacional_auditoria';
    protected $guarded = [];
    protected $casts = [
        'dados_antigos' => 'array',
        'dados_novos' => 'array',
    ];

    const UPDATED_AT = null;
    const CREATED_AT = 'data_alteracao';

    public function usuario()
    {
        return $this->belongsTo(User::class);
    }
}
