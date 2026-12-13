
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
        // Monitora somente a página inicial e as rotas de login.
        if (!$request->is('/', 'login')) {
            return $next($request);
        }

        $nomeCookie = config('session.cookie');

        $cookiesRecebidos = array_keys($request->cookies->all());

        $recebeuCookieSessao = $request->cookies->has($nomeCookie);

        Log::info('DIAGNOSTICO LOGIN - ENTRADA', [
            'method' => $request->method(),
            'path' => $request->path(),
            'host' => $request->getHost(),
            'https' => $request->isSecure(),
            'session_driver' => config('session.driver'),
            'session_cookie' => $nomeCookie,
            'cookies_recebidos' => $cookiesRecebidos,
            'recebeu_cookie_sessao' => $recebeuCookieSessao,
            'sessao_disponivel_entrada' => $request->hasSession(),
        ]);

        try {
            $response = $next($request);

            $cookiesResposta = [];

            foreach ($response->headers->getCookies() as $cookie) {
                $cookiesResposta[] = [
                    'name' => $cookie->getName(),
                    'secure' => $cookie->isSecure(),
                    'http_only' => $cookie->isHttpOnly(),
                    'same_site' => $cookie->getSameSite(),
                    'path' => $cookie->getPath(),
                    'domain' => $cookie->getDomain(),
                    'expires' => $cookie->getExpires()?->format('Y-m-d H:i:s'),
                ];
            }

            $tokenSessao = '';

            if ($request->hasSession()) {
                $tokenSessao = (string) $request->session()->token();
            }

            $tokenEnviado = (string) $request->input('_token', '');

            Log::info('DIAGNOSTICO LOGIN - RESPOSTA', [
                'method' => $request->method(),
                'path' => $request->path(),
                'status' => $response->getStatusCode(),
                'sessao_disponivel_resposta' => $request->hasSession(),
                'token_enviado_existe' => $tokenEnviado !== '',
                'token_sessao_existe' => $tokenSessao !== '',
                'token_corresponde' => $tokenEnviado !== ''
                    && $tokenSessao !== ''
                    && hash_equals($tokenSessao, $tokenEnviado),
                'cookies_resposta' => $cookiesResposta,
            ]);

            return $response;

        } catch (Throwable $e) {

            $tokenSessao = '';

            if ($request->hasSession()) {
                $tokenSessao = (string) $request->session()->token();
            }

            $tokenEnviado = (string) $request->input('_token', '');

            Log::error('DIAGNOSTICO LOGIN - EXCECAO', [
                'method' => $request->method(),
                'path' => $request->path(),
                'exception' => get_class($e),
                'mensagem' => $e->getMessage(),
                'cookies_recebidos' => $cookiesRecebidos,
                'recebeu_cookie_sessao' => $recebeuCookieSessao,
                'sessao_disponivel' => $request->hasSession(),
                'token_enviado_existe' => $tokenEnviado !== '',
                'token_sessao_existe' => $tokenSessao !== '',
                'token_corresponde' => $tokenEnviado !== ''
                    && $tokenSessao !== ''
                    && hash_equals($tokenSessao, $tokenEnviado),
            ]);

            throw $e;
        }
    }
}
