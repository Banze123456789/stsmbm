<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Foundation\Vite;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class MonitoramentoPresencaGlobal
{
    /**
     * Disponibiliza a presença global nas páginas HTML de usuários autenticados
     * que ainda não carregam o bundle principal do SIS20.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (!$request->user()) {
            return $response;
        }

        if ($response instanceof StreamedResponse || $response->isRedirection()) {
            return $response;
        }

        $contentType = (string) $response->headers->get('Content-Type', '');

        if (stripos($contentType, 'text/html') === false) {
            return $response;
        }

        $html = $response->getContent();

        if (!is_string($html) || $html === '') {
            return $response;
        }

        // Evita inserir a presença mais de uma vez na mesma resposta.
        if (str_contains($html, 'SIS20_PRESENCA_GLOBAL')) {
            return $response;
        }

        // As páginas que já carregam app.js já iniciam a presença pelo bootstrap.js.
        if ($this->paginaJaCarregaAppPrincipal($html)) {
            return $response;
        }

        try {
            $tags = app(Vite::class)(['resources/js/sis20-presence.js']);
        } catch (Throwable $exception) {
            report($exception);

            return $response;
        }

        $injection = "\n<!-- SIS20_PRESENCA_GLOBAL -->\n"
            . $tags
            . "\n";

        if (stripos($html, '</body>') !== false) {
            $html = preg_replace(
                '/<\/body>/i',
                $injection . '</body>',
                $html,
                1
            );
        } elseif (stripos($html, '</html>') !== false) {
            $html = preg_replace(
                '/<\/html>/i',
                $injection . '</html>',
                $html,
                1
            );
        } else {
            $html .= $injection;
        }

        $response->setContent($html);

        return $response;
    }

    /**
     * Detecta o app.js tanto no modo de desenvolvimento quanto no build.
     */
    private function paginaJaCarregaAppPrincipal(string $html): bool
    {
        // No modo Vite dev, o caminho da entrada aparece diretamente no HTML.
        if (str_contains($html, 'resources/js/app.js')) {
            return true;
        }

        // Em produção, o nome do arquivo é versionado e vem do manifest.
        $manifestPath = public_path('build/manifest.json');

        if (is_file($manifestPath)) {
            $manifest = json_decode(
                (string) file_get_contents($manifestPath),
                true
            );

            $appFile = $manifest['resources/js/app.js']['file'] ?? null;

            if (is_string($appFile) && $appFile !== '') {
                $appUrl = '/build/' . ltrim($appFile, '/');

                if (
                    str_contains($html, $appFile)
                    || str_contains($html, $appUrl)
                ) {
                    return true;
                }
            }
        }

        return false;
    }
}
