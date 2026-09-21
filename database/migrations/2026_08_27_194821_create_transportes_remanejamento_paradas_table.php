<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Cria as paradas adicionais do Remanejamento.
     */
    public function up(): void
    {
        Schema::create('transportes_remanejamento_paradas', function (Blueprint $table) {
            $table->id();

            // Solicitação de Remanejamento
            $table->foreignId('solicitacao_id')
                ->constrained('transportes_solicitacoes')
                ->cascadeOnDelete();

            // Ordem da parada no trajeto
            $table->unsignedInteger('ordem');

            // Quando a parada for uma unidade cadastrada
            $table->unsignedBigInteger('idunidade')->nullable();

            // Quando a parada for informada manualmente
            $table->string('local')->nullable();

            $table->timestamps();

            // Unidade cadastrada
            $table->foreign('idunidade')
                ->references('idunidade')
                ->on('unidades')
                ->nullOnDelete();

            // Evita duas paradas com a mesma ordem na mesma solicitação
            $table->unique([
                'solicitacao_id',
                'ordem'
            ]);

            $table->index('solicitacao_id');
            $table->index('idunidade');
        });
    }

    /**
     * Remove a tabela.
     */
    public function down(): void
    {
        Schema::dropIfExists('transportes_remanejamento_paradas');
    }
};