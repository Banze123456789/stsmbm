
<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

require __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';

/*
|--------------------------------------------------------------------------
| Diagnóstico temporário dos cabeçalhos HTTP no Render
|--------------------------------------------------------------------------
*/

register_shutdown_function(function () {
    $headersSentFile = null;
    $headersSentLine = null;

    $headers = headers_list();

    $headersRelevantes = [];

    foreach ($headers as $header) {
        if (
            stripos($header, 'Set-Cookie:') === 0 ||
            stripos($header, 'Location:') === 0 ||
            stripos($header, 'HTTP/') === 0 ||
            stripos($header, 'Cache-Control:') === 0
        ) {
            if (stripos($header, 'Set-Cookie:') === 0) {
                $cookieName = trim(explode('=', substr($header, 11), 2)[0]);
                $headersRelevantes[] = 'Set-Cookie: '.$cookieName.'=[OCULTO]';
            } else {
                $headersRelevantes[] = $header;
            }
        }
    }

    $headersSent = headers_sent($headersSentFile, $headersSentLine);

    error_log('[DIAGNOSTICO_HTTP_FINAL] '.json_encode([
        'method' => $_SERVER['REQUEST_METHOD'] ?? null,
        'uri' => $_SERVER['REQUEST_URI'] ?? null,
        'headers_sent' => $headersSent,
        'headers_sent_file' => $headersSentFile,
        'headers_sent_line' => $headersSentLine,
        'headers_relevantes' => $headersRelevantes,
    ], JSON_UNESCAPED_SLASHES));
});

$app->handleRequest(Request::capture());
