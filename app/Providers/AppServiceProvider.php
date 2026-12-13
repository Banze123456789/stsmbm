<?php
namespace App\Providers;
use App\Models\Malote\MaloteEnvioMovimentacao;
use App\Models\Malote\ProtocoloEnvioMovimentacao;
use App\Observers\MaloteEnvioMovimentacaoObserver;
use App\Observers\ProtocoloEnvioMovimentacaoObserver;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Observers existentes do módulo Malote/Protocolos.
        ProtocoloEnvioMovimentacao::observe(ProtocoloEnvioMovimentacaoObserver::class);
        MaloteEnvioMovimentacao::observe(MaloteEnvioMovimentacaoObserver::class);

        // Deslocamentos: exige autorização individual ativa,
        // inclusive para usuários com perfil super-admin.
        Gate::define('deslocamentos', function ($user): bool {
            if (!Schema::hasTable('deslocamento_usuarios_acessos')) {
                return false;
            }

            return DB::table('deslocamento_usuarios_acessos')
                ->where('usuario_id', $user->id)
                ->where('ativo', true)
                ->exists();
        });
    }
}
