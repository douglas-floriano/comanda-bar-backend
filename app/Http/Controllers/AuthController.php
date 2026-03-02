<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    // POST /api/auth/login
    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'login' => 'required|string',
            'senha' => 'required|string',
        ]);

        $credentials = [
            'login' => $request->login,
            'password' => $request->senha,
        ];

        $token = auth('api')->attempt($credentials);

        if (! $token) {
            return response()->json(['error' => 'Usuário ou senha inválidos'], 401);
        }

        $usuario = auth('api')->user();

        if (! $usuario->ativo) {
            auth('api')->logout();
            return response()->json(['error' => 'Usuário inativo'], 401);
        }

        return response()->json([
            'usuario' => $this->formatarUsuario($usuario),
            'token'   => $token,
        ]);
    }

    // GET /api/auth/me
    public function me(): JsonResponse
    {
        return response()->json($this->formatarUsuario(auth('api')->user()));
    }

    // POST /api/auth/logout
    public function logout(): JsonResponse
    {
        auth('api')->logout();
        return response()->json(['message' => 'Logout efetuado com sucesso']);
    }

    // POST /api/auth/refresh
    public function refresh(): JsonResponse
    {
        $token = auth('api')->refresh();
        return response()->json(['token' => $token]);
    }

    private function formatarUsuario($usuario): array
    {
        return [
            'id'     => $usuario->id,
            'nome'   => $usuario->nome,
            'login'  => $usuario->login,
            'perfil' => $usuario->perfil,
            'ativo'  => $usuario->ativo,
        ];
    }
}
