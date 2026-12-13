<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request; 
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class DiagnosticoCookieSessao
{
    public function handle(Request $request, Closure $next): Response
    {
        $cookiesRecebidos = array_keys($request->cookies->all());

        $recebeuCookieSessao = $request->cookies->has(
            config('session.cookie')
        );

        $response = $next($request);
        $arquivoSaida = null;
$linhaSaida = null;

$cabecalhosJaEnviados = headers_sent($arquivoSaida, $linhaSaida);

if ($request->is('login')) {
    Log::info('DIAGNOSTICO ENVIO HTTP', [
        'headers_sent' => $cabecalhosJaEnviados,
        'arquivo' => $arquivoSaida,
        'linha' => $linhaSaida,
        'headers_list' => headers_list(),
    ]);
}

        if ($request->is('login')) {
            $cookiesResposta = [];

            foreach ($response->headers->getCookies() as $cookie) {
                $cookiesResposta[] = [
                    'name' => $cookie->getName(),
                    'secure' => $cookie->isSecure(),
                    'same_site' => $cookie->getSameSite(),
                ];
            }

            $tokenEnviado = (string) $request->input('_token', '');
            $tokenSessao = '';

            if ($request->hasSession()) {
                $tokenSessao = (string) $request->session()->token();
            }

            Log::info('DIAGNOSTICO COOKIE SESSAO', [
                'method' => $request->method(),
                'status' => $response->getStatusCode(),
                'cookies_recebidos' => $cookiesRecebidos,
                'recebeu_cookie_sessao' => $recebeuCookieSessao,
                'sessao_iniciada' => $request->hasSession(),
                'token_enviado_existe' => $tokenEnviado !== '',
                'token_sessao_existe' => $tokenSessao !== '',
                'token_corresponde' => $tokenEnviado !== ''
                    && $tokenSessao !== ''
                    && hash_equals($tokenSessao, $tokenEnviado),
                'cookies_resposta' => $cookiesResposta,
            ]);
        }

        return $response;
    }
}
