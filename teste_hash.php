
<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Hash;

echo "=== TESTE DE AUTENTICACAO ===" . PHP_EOL;

$user = App\Models\User::find(1);

if (!$user) {
    exit("Usuario ID 1 nao encontrado." . PHP_EOL);
}

$hash = $user->getAuthPassword();

echo "Usuario encontrado: SIM" . PHP_EOL;
echo "ID: " . $user->id . PHP_EOL;
echo "Tamanho do hash: " . strlen($hash) . PHP_EOL;
echo "Prefixo: " . substr($hash, 0, 4) . PHP_EOL;

$info = password_get_info($hash);

echo "Algoritmo PHP: " . $info['algoName'] . PHP_EOL;

try {
    $laravelInfo = Hash::info($hash);
    echo "Algoritmo Laravel: " . $laravelInfo['algoName'] . PHP_EOL;
} catch (Throwable $e) {
    echo "Erro Laravel: " . $e->getMessage() . PHP_EOL;
}

echo "=== FIM DO TESTE ===" . PHP_EOL;
