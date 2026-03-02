<?php

namespace App\Http\Controllers;

use App\Models\Comanda;
use App\Models\ItemComanda;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    // GET /api/dashboard
    public function index(Request $request): JsonResponse
    {
        $inicio = $request->filled('data_inicio')
            ? \Carbon\Carbon::parse($request->data_inicio)->startOfDay()
            : now()->startOfDay();

        $fim = $request->filled('data_fim')
            ? \Carbon\Carbon::parse($request->data_fim)->endOfDay()
            : now()->endOfDay();

        // Total vendido no período
        $totalVendido = Comanda::where('status', 'fechada')
            ->whereBetween('fechada_em', [$inicio, $fim])
            ->sum('total');

        // Quantidade de comandas fechadas
        $comandasFechadas = Comanda::where('status', 'fechada')
            ->whereBetween('fechada_em', [$inicio, $fim])
            ->count();

        // Comandas abertas no momento
        $comandasAbertas = Comanda::where('status', 'aberta')->count();

        // Valor médio por comanda
        $valorMedio = $comandasFechadas > 0 ? $totalVendido / $comandasFechadas : 0;

        // Itens mais vendidos (top 10)
        $itensMaisVendidos = ItemComanda::select(
            'produto_nome',
            DB::raw('SUM(quantidade) as total_vendido'),
            DB::raw('SUM(subtotal) as total_faturado')
        )
            ->whereHas('comanda', fn ($q) => $q
                ->where('status', 'fechada')
                ->whereBetween('fechada_em', [$inicio, $fim])
            )
            ->groupBy('produto_nome')
            ->orderByDesc('total_vendido')
            ->limit(10)
            ->get()
            ->map(fn ($item) => [
                'produto'           => $item->produto_nome,
                'quantidade_vendida' => (int) $item->total_vendido,
                'total_faturado'    => number_format($item->total_faturado, 2, '.', ''),
            ]);

        return response()->json([
            'periodo' => [
                'inicio' => $inicio->toIso8601String(),
                'fim'    => $fim->toIso8601String(),
            ],
            'total_vendido'        => number_format($totalVendido, 2, '.', ''),
            'comandas_fechadas'    => $comandasFechadas,
            'comandas_abertas'     => $comandasAbertas,
            'valor_medio_comanda'  => number_format($valorMedio, 2, '.', ''),
            'itens_mais_vendidos'  => $itensMaisVendidos,
        ]);
    }

    // GET /api/dashboard/vendas-por-dia
    public function vendasPorDia(Request $request): JsonResponse
    {
        $dias = (int) ($request->query('dias', 7));

        $vendas = Comanda::select(
            DB::raw('DATE(fechada_em) as data'),
            DB::raw('COUNT(id) as quantidade_comandas'),
            DB::raw('SUM(total) as total_vendido')
        )
            ->where('status', 'fechada')
            ->where('fechada_em', '>=', now()->subDays($dias))
            ->groupBy('data')
            ->orderBy('data')
            ->get()
            ->map(fn ($v) => [
                'data'               => $v->data,
                'quantidade_comandas' => (int) $v->quantidade_comandas,
                'total_vendido'      => number_format($v->total_vendido, 2, '.', ''),
            ]);

        return response()->json($vendas);
    }
}
