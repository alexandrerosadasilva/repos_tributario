<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DreCliente extends Model
{
    protected $table = 'dre_clientes';
    protected $primaryKey = 'Id_Dre';

    protected $fillable = ['id_cliente'];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'id_cliente');
    }
}
