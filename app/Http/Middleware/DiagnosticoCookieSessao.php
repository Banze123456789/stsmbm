
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class DiagnosticoCookieSessao
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->is('login')) {
            return $next($request);
        }

        $cookiesRecebidos = array_keys($request->cookies->all());

        $recebeuCookieSessao = $request->cookies->has(
            config('session.cookie')
        );

        $tokenEnviado = (string) $request->input('_token', '');
        $tokenSessao = '';

        if ($request->hasSession()) {
            $tokenSessao = (string) $request->session()->token();
        }

        Log::info('DIAGNOSTICO ANTES DO PROCESSAMENTO', [
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'cookies_recebidos' => $cookiesRecebidos,
            'recebeu_cookie_sessao' => $recebeuCookieSessao,
            'sessao_disponivel' => $request->hasSession(),
            'token_enviado_existe' => $tokenEnviado !== '',
            'token_sessao_existe' => $tokenSessao !== '',
            'token_corresponde' => $tokenEnviado !== ''
                && $tokenSessao !== ''
                && hash_equals($tokenSessao, $tokenEnviado),
        ]);

        try {
            $response = $next($request);

            $cookiesResposta = [];

            foreach ($response->headers->getCookies() as $cookie) {
                $cookiesResposta[] = [
                    'name' => $cookie->getName(),
                    'secure' => $cookie->isSecure(),
                    'same_site' => $cookie->getSameSite(),
                ];
            }

            Log::info('DIAGNOSTICO DEPOIS DO PROCESSAMENTO', [
                'method' => $request->method(),
                'status' => $response->getStatusCode(),
                'cookies_resposta' => $cookiesResposta,
            ]);

            return $response;

        } catch (Throwable $e) {

            Log::error('DIAGNOSTICO EXCECAO LOGIN', [
                'method' => $request->method(),
                'exception' => get_class($e),
                'mensagem' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}
