<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Protocolos\ProtocolosUsuario;
use Illuminate\Support\Facades\Auth;

class VerificaPermissaoProtocolos
{
    /**
     * Handle an incoming request.
     */
    public function handle(
        Request $request,
        Closure $next
    ): Response {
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

        $possuiPermissao = ProtocolosUsuario::where(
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
                'protocolos.usuarios.403',
                [
                    'mensagem' => 'Você não possui permissão para acessar a Central de Protocolos.',
                ],
                403
            );
        }

        return $next($request);
    }
}