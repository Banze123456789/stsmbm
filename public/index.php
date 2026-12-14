
<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

require __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';

$request = Request::capture();

$kernel = $app->make(Kernel::class);

$response = $kernel->handle($request);

$headersSentFile = null;
$headersSentLine = null;

$headersSent = headers_sent($headersSentFile, $headersSentLine);

$cookieHeaders = [];

foreach ($response->headers->getCookies() as $cookie) {
    $cookieHeaders[] = [
        'name' => $cookie->getName(),
        'secure' => $cookie->isSecure(),
        'http_only' => $cookie->isHttpOnly(),
        'same_site' => $cookie->getSameSite(),
    ];
}

error_log('[DIAGNOSTICO_ANTES_ENVIO] '.json_encode([
    'method' => $request->method(),
    'path' => $request->path(),
    'status' => $response->getStatusCode(),
    'headers_sent' => $headersSent,
    'headers_sent_file' => $headersSentFile,
    'headers_sent_line' => $headersSentLine,
    'php_headers' => headers_list(),
    'response_cookies' => $cookieHeaders,
    'output_buffer_level' => ob_get_level(),
], JSON_UNESCAPED_SLASHES));

$response->send();

$kernel->terminate($request, $response);
