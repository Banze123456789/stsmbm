<?php

namespace App\Http\Middleware;

use App\Models\Malote\MaloteUsuarioAcesso;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MaloteModuloAcessoMiddleware
{
    public function handle(
        Request $request,
        Closure $next,
        string $modulo = 'protocolos'
    ): Response {
        $usuario = $request->user();

        abort_unless($usuario, 403, 'Você precisa estar autenticado para acessar o Malote.');

        // A Central e as funcionalidades operacionais do Malote/Protocolos
        // não devem ser bloqueadas por ativo. As permissões da Central
        // controlam somente a exibição dos respectivos cards.
        if (in_array($modulo, ['central', 'protocolos'], true)) {
            return $next($request);
        }

        // As áreas administrativas e de Transporte Físico continuam
        // protegidas por suas permissões específicas.
        $acesso = MaloteUsuarioAcesso::query()
            ->where('usuario_id', (int) $usuario->getAuthIdentifier())
            ->first();

        $permitido = match ($modulo) {
            'administrativo' => (bool) ($acesso?->acesso_geral ?? false),
            'transporte' => (bool) ($acesso?->acesso_transporte_fisico ?? false),
            default => false,
        };

        abort_unless(
            $permitido,
            403,
            'Você não possui permissão para acessar este módulo do Malote.'
        );

        return $next($request);
    }
}
