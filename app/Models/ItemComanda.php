<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemComanda extends Model
{
    protected $table = 'itens_comanda';

    protected $fillable = [
        'comanda_id',
        'produto_id',
        'produto_nome',
        'quantidade',
        'preco_unitario',
        'subtotal',
    ];

    protected $casts = [
        'quantidade'    => 'integer',
        'preco_unitario' => 'float',
        'subtotal'      => 'float',
    ];

    // Relacionamentos
    public function comanda()
    {
        return $this->belongsTo(Comanda::class, 'comanda_id');
    }

    public function produto()
    {
        return $this->belongsTo(Produto::class, 'produto_id');
    }
}
