<?php

namespace Database\Seeders;

use App\Models\Produto;
use Illuminate\Database\Seeder;

class ProdutoSeeder extends Seeder
{
    public function run(): void
    {
        $produtos = [
            // Cervejas
            ['nome' => 'Cerveja Lata 350ml',   'preco' => 6.00,  'categoria' => 'Cervejas'],
            ['nome' => 'Cerveja Long Neck',     'preco' => 9.00,  'categoria' => 'Cervejas'],
            ['nome' => 'Cerveja Garrafa 600ml', 'preco' => 14.00, 'categoria' => 'Cervejas'],
            ['nome' => 'Cerveja Artesanal',     'preco' => 18.00, 'categoria' => 'Cervejas'],

            // Drinks
            ['nome' => 'Caipirinha',            'preco' => 16.00, 'categoria' => 'Drinks'],
            ['nome' => 'Caipiroska',            'preco' => 18.00, 'categoria' => 'Drinks'],
            ['nome' => 'Gin Tônica',            'preco' => 22.00, 'categoria' => 'Drinks'],
            ['nome' => 'Whisky (dose)',         'preco' => 20.00, 'categoria' => 'Drinks'],
            ['nome' => 'Vinho Taça',            'preco' => 20.00, 'categoria' => 'Drinks'],

            // Não Alcoólicos
            ['nome' => 'Água Mineral',          'preco' => 4.00,  'categoria' => 'Não Alcoólicos'],
            ['nome' => 'Refrigerante Lata',     'preco' => 6.00,  'categoria' => 'Não Alcoólicos'],
            ['nome' => 'Suco Natural',          'preco' => 10.00, 'categoria' => 'Não Alcoólicos'],
            ['nome' => 'Energético',            'preco' => 12.00, 'categoria' => 'Não Alcoólicos'],

            // Petiscos
            ['nome' => 'Batata Frita',          'preco' => 22.00, 'categoria' => 'Petiscos'],
            ['nome' => 'Tábua de Frios',        'preco' => 45.00, 'categoria' => 'Petiscos'],
            ['nome' => 'Frango à Passarinho',   'preco' => 38.00, 'categoria' => 'Petiscos'],
            ['nome' => 'Calabresa Acebolada',   'preco' => 35.00, 'categoria' => 'Petiscos'],
            ['nome' => 'Porcão de Amendoim',    'preco' => 12.00, 'categoria' => 'Petiscos'],
        ];

        foreach ($produtos as $produto) {
            Produto::firstOrCreate(
                ['nome' => $produto['nome']],
                array_merge($produto, ['ativo' => true])
            );
        }
    }
}
