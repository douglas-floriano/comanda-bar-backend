<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ComandaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rotas Públicas — Autenticação
|--------------------------------------------------------------------------
*/
Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
});

/*
|--------------------------------------------------------------------------
| Rotas Protegidas (JWT obrigatório)
|--------------------------------------------------------------------------
*/
Route::middleware('jwt.auth')->group(function () {

    // Auth
    Route::prefix('auth')->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);
        Route::post('refresh', [AuthController::class, 'refresh']);
    });

    // Produtos — leitura para todos, escrita apenas gerentes
    Route::get('produtos', [ProdutoController::class, 'index']);
    Route::get('produtos/categorias', [ProdutoController::class, 'categorias']);
    Route::get('produtos/{id}', [ProdutoController::class, 'show']);

    Route::middleware('is.gerente')->group(function () {
        Route::post('produtos', [ProdutoController::class, 'store']);
        Route::put('produtos/{id}', [ProdutoController::class, 'update']);
        Route::delete('produtos/{id}', [ProdutoController::class, 'destroy']);
    });

    // Comandas
    Route::get('comandas', [ComandaController::class, 'index']);
    Route::get('comandas/abertas', [ComandaController::class, 'abertas']);
    Route::post('comandas', [ComandaController::class, 'store']);
    Route::get('comandas/{id}', [ComandaController::class, 'show']);
    Route::post('comandas/{id}/itens', [ComandaController::class, 'adicionarItem']);
    Route::delete('comandas/{comandaId}/itens/{itemId}', [ComandaController::class, 'removerItem']);
    Route::post('comandas/{id}/fechar', [ComandaController::class, 'fechar']);

    // Cancelar e excluir — apenas gerentes
    Route::middleware('is.gerente')->group(function () {
        Route::post('comandas/{id}/cancelar', [ComandaController::class, 'cancelar']);
    });

    // Usuários — apenas gerentes
    Route::middleware('is.gerente')->group(function () {
        Route::get('usuarios', [UsuarioController::class, 'index']);
        Route::get('usuarios/{id}', [UsuarioController::class, 'show']);
        Route::post('usuarios', [UsuarioController::class, 'store']);
        Route::put('usuarios/{id}', [UsuarioController::class, 'update']);
        Route::delete('usuarios/{id}', [UsuarioController::class, 'destroy']);
    });

    // Dashboard — apenas gerentes
    Route::middleware('is.gerente')->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index']);
        Route::get('dashboard/vendas-por-dia', [DashboardController::class, 'vendasPorDia']);
    });
});
