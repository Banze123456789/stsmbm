<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Votacao\VotacaoNucleoUsuario;
use Illuminate\Support\Facades\Auth;

class VerificaPermissaoVotacaoNucleo
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {

            return response()->view(
                'votacao.relatorios.votacao-nucleo-403',
                [
                    'mensagem' => 'Usuário não autenticado.',
                ],
                403
            );
        }

        $usuario = Auth::user();

        $possuiPermissao = VotacaoNucleoUsuario::where(
                'usuarios_id',
                $usuario->id
            )
            ->where(
                'ativo',
                true
            )
            ->exists();

        if (!$possuiPermissao) {

            return response()->view(
                'votacao.relatorios.votacao-nucleo-403',
                [
                    'mensagem' => 'Você não possui permissão para acessar o Relatório do Núcleo de Votação.',
                ],
                403
            );
        }

        return $next($request);
    }
}