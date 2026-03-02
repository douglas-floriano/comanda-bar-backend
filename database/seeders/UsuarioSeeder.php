<?php

namespace Database\Seeders;

use App\Models\Usuario;
use Illuminate\Database\Seeder;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        $usuarios = [
            [
                'nome'   => 'Gerente',
                'login'  => 'gerente',
                'senha'  => 'gerente123',
                'perfil' => 'gerente',
                'ativo'  => true,
            ],
            [
                'nome'   => 'Atendente João',
                'login'  => 'joao',
                'senha'  => 'joao123',
                'perfil' => 'atendente',
                'ativo'  => true,
            ],
            [
                'nome'   => 'Atendente Maria',
                'login'  => 'maria',
                'senha'  => 'maria123',
                'perfil' => 'atendente',
                'ativo'  => true,
            ],
        ];

        foreach ($usuarios as $usuario) {
            Usuario::firstOrCreate(
                ['login' => $usuario['login']],
                $usuario
            );
        }
    }
}
