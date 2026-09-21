<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('painel_fila_status_atendimento', function (Blueprint $table) {
            // Cria a coluna como chave estrangeira
            $table->foreignId('painel_guiche_id')
                  ->nullable() // Permite nulo (opcional)
                  ->after('id') // Onde a coluna será posicionada (opcional)
                  ->constrained('painel_guiches') // Nome da tabela de referência
                  ->onDelete('cascade'); // Ação ao excluir o guichê
        });
    }

    public function down(): void
    {
        Schema::table('painel_fila_status_atendimento', function (Blueprint $table) {
            // Remove a constraint e depois a coluna
            $table->dropForeign(['painel_guiche_id']);
            $table->dropColumn('painel_guiche_id');
        });
    }
};
  