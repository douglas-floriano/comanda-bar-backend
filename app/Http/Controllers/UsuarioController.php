<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    // GET /api/usuarios
    public function index(): JsonResponse
    {
        $usuarios = Usuario::orderBy('nome')->get()->map(fn ($u) => $this->formatarUsuario($u));
        return response()->json($usuarios);
    }

    // GET /api/usuarios/{id}
    public function show(int $id): JsonResponse
    {
        $usuario = Usuario::findOrFail($id);
        return response()->json($this->formatarUsuario($usuario));
    }

    // POST /api/usuarios
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'nome'   => 'required|string|max:100',
            'login'  => 'required|string|max:50|unique:usuarios,login',
            'senha'  => 'required|string|min:4',
            'perfil' => 'sometimes|in:atendente,gerente',
        ]);

        $usuario = Usuario::create($data);

        return response()->json($this->formatarUsuario($usuario), 201);
    }

    // PUT /api/usuarios/{id}
    public function update(Request $request, int $id): JsonResponse
    {
        $usuario = Usuario::findOrFail($id);

        $data = $request->validate([
            'nome'   => 'sometimes|string|max:100',
            'login'  => "sometimes|string|max:50|unique:usuarios,login,{$id}",
            'senha'  => 'sometimes|string|min:4',
            'perfil' => 'sometimes|in:atendente,gerente',
            'ativo'  => 'sometimes|boolean',
        ]);

        $usuario->update($data);

        return response()->json($this->formatarUsuario($usuario->fresh()));
    }

    // DELETE /api/usuarios/{id} - soft delete (inativa)
    public function destroy(int $id): JsonResponse
    {
        $usuario = Usuario::findOrFail($id);

        // Não permite inativar a si mesmo
        if ($usuario->id === auth('api')->id()) {
            return response()->json(['error' => 'Não é possível inativar o próprio usuário'], 400);
        }

        $usuario->update(['ativo' => false]);

        return response()->json(['message' => 'Usuário inativado com sucesso']);
    }

    private function formatarUsuario(Usuario $usuario): array
    {
        return [
            'id'         => $usuario->id,
            'nome'       => $usuario->nome,
            'login'      => $usuario->login,
            'perfil'     => $usuario->perfil,
            'ativo'      => $usuario->ativo,
            'created_at' => $usuario->created_at,
            'updated_at' => $usuario->updated_at,
        ];
    }
}
