<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsGerente
{
    public function handle(Request $request, Closure $next): Response
    {
        $usuario = auth('api')->user();

        if (! $usuario || $usuario->perfil !== 'gerente') {
            return response()->json(['error' => 'Acesso restrito a gerentes'], 403);
        }

        return $next($request);
    }
}
