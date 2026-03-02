<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    // GET /api/produtos
    public function index(Request $request): JsonResponse
    {
        $query = Produto::query();

        // Filtrar apenas ativos por padrão
        if ($request->has('ativo')) {
            $query->where('ativo', filter_var($request->ativo, FILTER_VALIDATE_BOOLEAN));
        } else {
            $query->where('ativo', true);
        }

        if ($request->filled('categoria')) {
            $query->where('categoria', $request->categoria);
        }

        if ($request->filled('busca')) {
            $query->where('nome', 'like', "%{$request->busca}%");
        }

        $produtos = $query->orderBy('categoria')->orderBy('nome')->get();

        return response()->json($produtos);
    }

    // GET /api/produtos/categorias
    public function categorias(): JsonResponse
    {
        $categorias = Produto::where('ativo', true)
            ->distinct()
            ->orderBy('categoria')
            ->pluck('categoria');

        return response()->json($categorias);
    }

    // GET /api/produtos/{id}
    public function show(int $id): JsonResponse
    {
        $produto = Produto::findOrFail($id);
        return response()->json($produto);
    }

    // POST /api/produtos
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'nome'      => 'required|string|max:150',
            'preco'     => 'required|numeric|min:0',
            'categoria' => 'required|string|max:80',
        ]);

        $produto = Produto::create($data);

        return response()->json($produto, 201);
    }

    // PUT /api/produtos/{id}
    public function update(Request $request, int $id): JsonResponse
    {
        $produto = Produto::findOrFail($id);

        $data = $request->validate([
            'nome'      => 'sometimes|string|max:150',
            'preco'     => 'sometimes|numeric|min:0',
            'categoria' => 'sometimes|string|max:80',
            'ativo'     => 'sometimes|boolean',
        ]);

        $produto->update($data);

        return response()->json($produto);
    }

    // DELETE /api/produtos/{id} - soft delete (inativa)
    public function destroy(int $id): JsonResponse
    {
        $produto = Produto::findOrFail($id);
        $produto->update(['ativo' => false]);

        return response()->json(['message' => 'Produto inativado com sucesso']);
    }
}
