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
        $response = $next($request);

        if ($request->is('login')) {
            $cookies = [];

            foreach ($response->headers->getCookies() as $cookie) {
                $cookies[] = [
                    'name' => $cookie->getName(),
                    'secure' => $cookie->isSecure(),
                    'http_only' => $cookie->isHttpOnly(),
                    'same_site' => $cookie->getSameSite(),
                    'path' => $cookie->getPath(),
                ];
            }

            Log::info('DIAGNOSTICO COOKIE SESSAO', [
                'method' => $request->method(),
                'url' => $request->fullUrl(),
                'status' => $response->getStatusCode(),
                'session_started' => $request->hasSession(),
                'session_id_exists' => $request->hasSession()
                    && $request->session()->getId() !== '',
                'session_cookie_config' => config('session.cookie'),
                'response_cookies' => $cookies,
                'set_cookie_header_exists' => count($cookies) > 0,
            ]);
        }

        return $response;
    }
}
