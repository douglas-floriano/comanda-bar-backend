<?php

namespace App\Http\Controllers;

use App\Models\Comanda;
use App\Models\ItemComanda;
use App\Models\Produto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ComandaController extends Controller
{
    // GET /api/comandas
    public function index(Request $request): JsonResponse
    {
        $query = Comanda::with(['usuario:id,nome']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $comandas = $query->orderByDesc('criada_em')->get();

        return response()->json($comandas);
    }

    // GET /api/comandas/abertas
    public function abertas(): JsonResponse
    {
        $comandas = Comanda::with([
            'usuario:id,nome',
            'itens:id,comanda_id,produto_nome,quantidade,preco_unitario,subtotal',
        ])
            ->where('status', 'aberta')
            ->orderBy('numero_comanda')
            ->get();

        return response()->json($comandas);
    }

    // GET /api/comandas/{id}
    public function show(int $id): JsonResponse
    {
        $comanda = Comanda::with([
            'usuario:id,nome',
            'itens' => fn ($q) => $q->orderBy('created_at'),
        ])->findOrFail($id);

        return response()->json($comanda);
    }

    // POST /api/comandas
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'numero_comanda' => 'required|integer|min:1',
        ]);

        // Verificar se já existe comanda aberta com esse número
        $existente = Comanda::where('numero_comanda', $data['numero_comanda'])
            ->where('status', 'aberta')
            ->first();

        if ($existente) {
            return response()->json([
                'error' => "Já existe uma comanda aberta com o número {$data['numero_comanda']}",
            ], 400);
        }

        $comanda = Comanda::create([
            'numero_comanda' => $data['numero_comanda'],
            'usuario_id'     => auth('api')->id(),
        ]);

        return response()->json($comanda, 201);
    }

    // POST /api/comandas/{id}/itens - Adicionar item
    public function adicionarItem(Request $request, int $id): JsonResponse
    {
        $comanda = Comanda::findOrFail($id);

        if ($comanda->status === 'fechada') {
            return response()->json(['error' => 'Não é possível adicionar itens em uma comanda fechada'], 400);
        }

        if ($comanda->status === 'cancelada') {
            return response()->json(['error' => 'Não é possível adicionar itens em uma comanda cancelada'], 400);
        }

        $data = $request->validate([
            'produto_id' => 'required|integer',
            'quantidade' => 'required|integer|min:1',
        ]);

        $produto = Produto::findOrFail($data['produto_id']);

        if (! $produto->ativo) {
            return response()->json(['error' => 'Produto está inativo'], 400);
        }

        $subtotal = $produto->preco * $data['quantidade'];

        DB::transaction(function () use ($comanda, $produto, $data, $subtotal) {
            ItemComanda::create([
                'comanda_id'     => $comanda->id,
                'produto_id'     => $produto->id,
                'produto_nome'   => $produto->nome,
                'quantidade'     => $data['quantidade'],
                'preco_unitario' => $produto->preco,
                'subtotal'       => $subtotal,
            ]);

            $comanda->recalcularTotal();
        });

        return response()->json($comanda->load('itens'), 201);
    }

    // DELETE /api/comandas/{comandaId}/itens/{itemId} - Remover item
    public function removerItem(int $comandaId, int $itemId): JsonResponse
    {
        $comanda = Comanda::findOrFail($comandaId);

        if ($comanda->status !== 'aberta') {
            return response()->json(['error' => 'Só é possível remover itens de comandas abertas'], 400);
        }

        $item = ItemComanda::where('comanda_id', $comandaId)->findOrFail($itemId);

        DB::transaction(function () use ($item, $comanda) {
            $item->delete();
            $comanda->recalcularTotal();
        });

        return response()->json(['message' => 'Item removido com sucesso']);
    }

    // POST /api/comandas/{id}/fechar - Fechar comanda
    public function fechar(int $id): JsonResponse
    {
        $comanda = Comanda::with('itens')->findOrFail($id);

        if ($comanda->status !== 'aberta') {
            return response()->json(['error' => 'Apenas comandas abertas podem ser fechadas'], 400);
        }

        if ($comanda->itens->isEmpty()) {
            return response()->json(['error' => 'Não é possível fechar uma comanda sem itens'], 400);
        }

        $comanda->update([
            'status'    => 'fechada',
            'fechada_em' => now(),
        ]);

        return response()->json($comanda->fresh());
    }

    // POST /api/comandas/{id}/cancelar - Cancelar comanda
    public function cancelar(int $id): JsonResponse
    {
        $comanda = Comanda::findOrFail($id);

        if ($comanda->status !== 'aberta') {
            return response()->json(['error' => 'Apenas comandas abertas podem ser canceladas'], 400);
        }

        $comanda->update(['status' => 'cancelada']);

        return response()->json($comanda->fresh());
    }
}
