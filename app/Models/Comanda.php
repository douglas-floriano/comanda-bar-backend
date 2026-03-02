<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comanda extends Model
{
    protected $table = 'comandas';

    protected $fillable = [
        'numero_comanda',
        'status',
        'total',
        'usuario_id',
        'fechada_em',
        'criada_em',
    ];

    protected $casts = [
        'total'     => 'float',
        'fechada_em' => 'datetime',
        'criada_em'  => 'datetime',
    ];

    // Relacionamentos
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function itens()
    {
        return $this->hasMany(ItemComanda::class, 'comanda_id');
    }

    // Recalcular o total da comanda com base nos itens
    public function recalcularTotal(): void
    {
        $this->total = $this->itens()->sum('subtotal');
        $this->save();
    }
}
