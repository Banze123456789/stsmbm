<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class LimparGuichesOcupados extends Command
{
    protected $signature = 'guiches:limpar';
    protected $description = 'Libera guichês inativos automaticamente';

    public function handle()
    {

     //dd('EXECUTOU O COMANDO');
      DB::table('painel_guiches')
            ->where('ocupado', 1)
            ->where(function ($q) {
                $q->whereNull('last_seen_at')
                ->orWhere('last_seen_at', '<', now()->subSeconds(30));
            })
            ->update([
                'ocupado' => 0,
                'usuario_id' => null,
                'last_seen_at' => null
            ]);

        return 0;
    }
}