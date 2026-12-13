<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Protocolos\ProtocolosUsuario;
use App\Models\Protocolos\ProtocolosUsuarioAcesso;
use Illuminate\Support\Facades\Auth;

class VerificaPermissaoProtocoloNivel
{
    /**
     * Handle an incoming request.
     *
     * Verifica se o usuário possui permissão específica
     * para determinado protocolo e nível de acesso.
     *
     * Exemplo:
     *
     * middleware('protocolos.permissao:prostata,regulacao')
     * middleware('protocolos.permissao:prostata,acompanhamento')
     * middleware('protocolos.permissao:prostata,relatorios')
     */
    public function handle(
        Request $request,
        Closure $next,
        string $protocolo,
        string $acesso
    ): Response {
        /*
         * Usuário precisa estar autenticado.
         */
        if (!Auth::check()) {
            return response()->view(
                'protocolos.usuarios.403',
                [
                    'mensagem' => 'Usuário não autenticado.',
                ],
                403
            );
        }

        $usuario = Auth::user();

        /*
         * Primeiro verifica se o usuário possui uma permissão
         * geral e ativa para a Central de Protocolos.
         *
         * Mantemos a mesma regra já utilizada pelo middleware
         * VerificaPermissaoProtocolos.
         */
        $protocolosUsuario = ProtocolosUsuario::where(
                'usuarios_id',
                $usuario->id
            )
            ->where(
                'ativo',
                true
            )
            ->first();

        if (!$protocolosUsuario) {
            return response()->view(
                'protocolos.usuarios.403',
                [
                    'mensagem' => 'Você não possui permissão para acessar a Central de Protocolos.',
                ],
                403
            );
        }

        /*
         * Agora verifica o acesso específico:
         *
         * protocolo = prostata
         * acesso    = regulacao / acompanhamento / relatorios
         *
         * O acesso precisa existir na tabela
         * protocolos_usuarios_acessos.
         */
        $possuiAcesso = ProtocolosUsuarioAcesso::where(
                'protocolos_usuario_id',
                $protocolosUsuario->id
            )
            ->where(
                'protocolo',
                $protocolo
            )
            ->where(
                'acesso',
                $acesso
            )
            ->exists();

        if (!$possuiAcesso) {
            return response()->view(
                'protocolos.usuarios.403',
                [
                    'mensagem' => 'Você não possui permissão para acessar esta área do protocolo.',
                ],
                403
            );
        }

        /*
         * Usuário possui a permissão específica.
         */
        return $next($request);
    }
}