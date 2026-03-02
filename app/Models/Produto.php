<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    protected $table = 'produtos';

    protected $fillable = [
        'nome',
        'preco',
        'categoria',
        'ativo',
    ];

    protected $casts = [
        'preco' => 'float',
        'ativo' => 'boolean',
    ];

    // Relacionamentos
    public function itensComanda()
    {
        return $this->hasMany(ItemComanda::class, 'produto_id');
    }
}
