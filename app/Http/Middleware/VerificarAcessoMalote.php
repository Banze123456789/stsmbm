<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class VerificarAcessoMalote
{
    public function handle(Request $request, Closure $next): Response
    {
        $usuario = $request->user();

        if (! $usuario) {
            return redirect()->guest(route('login'));
        }

        $temAcesso = DB::table('malote_usuarios_acessos')
            ->where('usuario_id', $usuario->getAuthIdentifier())
            ->where('ativo', true)
            ->exists();

        if (! $temAcesso) {
            abort(403, 'Você não possui acesso ao módulo Malote / Protocolos de Envio.');
        }

        return $next($request);
    }
}
