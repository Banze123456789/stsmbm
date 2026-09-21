<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Prazo para cancelamento do transporte
        |--------------------------------------------------------------------------
        |
        | Valor inicial: 2 horas.
        |
        | O administrador poderá alterar posteriormente
        | pela tela de Configurações de Transporte.
        |
        */

        $existe = DB::table('transportes_configuracoes')
            ->where('chave', 'prazo_cancelamento_horas')
            ->exists();

        if (!$existe) {
            DB::table('transportes_configuracoes')->insert([
                'chave' => 'prazo_cancelamento_horas',
                'valor' => '2',
                'descricao' => 'Prazo para cancelamento do transporte pelo solicitante',
                'ativo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('transportes_configuracoes')
            ->where('chave', 'prazo_cancelamento_horas')
            ->delete();
    }
};