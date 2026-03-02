<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Contracts\JWTSubject;

class Usuario extends Authenticatable implements JWTSubject
{
    protected $table = 'usuarios';

    protected $fillable = [
        'nome',
        'login',
        'senha',
        'perfil',
        'ativo',
    ];

    protected $hidden = [
        'senha',
    ];

    protected $casts = [
        'ativo' => 'boolean',
    ];

    // JWT: Subject identifier
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    // JWT: Custom claims
    public function getJWTCustomClaims(): array
    {
        return [
            'perfil' => $this->perfil,
        ];
    }

    // Override password field para bcrypt
    public function getAuthPassword(): string
    {
        return $this->senha;
    }

    // Mutator: hash automático da senha
    public function setSenhaAttribute(string $value): void
    {
        $this->attributes['senha'] = Hash::make($value);
    }

    // Relacionamentos
    public function comandas()
    {
        return $this->hasMany(Comanda::class, 'usuario_id');
    }
}
