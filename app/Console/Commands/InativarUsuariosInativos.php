<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Carbon\Carbon;
use App\Models\User;


class InativarUsuariosInativos extends Command
{
    protected $signature = 'usuarios:inativar';
    protected $description = 'Inativa usuários sem acesso há 45 dias';

    public function handle()
    {
        $limite = Carbon::now()->subDays(180);

        $usuarios = User::where('ativo', 1)
            ->where(function ($query) use ($limite) {
                $query->whereNull('last_login_at')
                      ->orWhere('last_login_at', '<', $limite);
            })
            ->update(['ativo' => 0]);

        $this->info("Usuários inativados: {$usuarios}");
    }
}