
<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$senha = getenv('RESET_PASSWORD');

if (!$senha) {
    exit("ERRO: nenhuma senha foi informada.\n");
}

$hash = password_hash($senha, PASSWORD_BCRYPT, ['cost' => 12]);

if (!$hash || password_get_info($hash)['algoName'] !== 'bcrypt') {
    exit("ERRO: não foi possível gerar o hash Bcrypt.\n");
}

$atualizados = Illuminate\Support\Facades\DB::table('usuarios')
    ->where('id', 1)
    ->update(['password' => $hash]);

if ($atualizados !== 1) {
    exit("ERRO: não foi possível atualizar o usuário.\n");
}

echo "Senha atualizada com sucesso.\n";
echo "Algoritmo: " . password_get_info($hash)['algoName'] . "\n";
echo "Prefixo: " . substr($hash, 0, 4) . "\n";
echo "Tamanho: " . strlen($hash) . "\n";
