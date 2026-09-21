<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Transportes\TransportesUsuario;
use Illuminate\Support\Facades\Auth;

class VerificaPermissaoTransportes
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {

            abort(
                403,
                'Usuário não autenticado.'
            );

        }

        $usuario = Auth::user();

        $possuiPermissao = TransportesUsuario::where(
                'usuarios_id',
                $usuario->id
            )
            ->where(
                'ativo',
                true
            )
            ->exists();

        if (!$possuiPermissao) {

            abort(
                403,
                'Você não possui permissão para acessar o Administrador de Transportes.'
            );

        }

        return $next($request);
    }
}