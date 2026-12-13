<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Remove o vínculo com a entidade Malote.
     *
     * O lacre passa a pertencer diretamente ao protocolo.
     * O campo é string para preservar zeros à esquerda.
     */
    public function up(): void
    {
        $tabelasComMaloteId = [
            'malote_envio_movimentacoes',
            'malote_envio_nao_conformidades',
            'malote_protocolo_movimentacoes',
            'malote_protocolo_nao_conformidades',
        ];

        foreach ($tabelasComMaloteId as $tabela) {
            if (!Schema::hasTable($tabela) || !Schema::hasColumn($tabela, 'malote_id')) {
                continue;
            }

            Schema::table($tabela, function (Blueprint $table) {
                // PostgreSQL remove automaticamente constraints e índices
                // dependentes quando a coluna é removida.
                $table->dropColumn('malote_id');
            });
        }

        // Esta tabela existe apenas para relacionar vários protocolos a um malote.
        // Como cada protocolo passa a ser independente, o vínculo deixa de ter função.
        Schema::dropIfExists('malote_envio_protocolos');

        if (Schema::hasTable('malote_protocolos') && !Schema::hasColumn('malote_protocolos', 'lacre')) {
            Schema::table('malote_protocolos', function (Blueprint $table) {
                $table->string('lacre', 60)->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('malote_protocolos') && Schema::hasColumn('malote_protocolos', 'lacre')) {
            Schema::table('malote_protocolos', function (Blueprint $table) {
                $table->dropColumn('lacre');
            });
        }

        // Restaura as colunas antigas como nullable. Os vínculos e valores removidos
        // não podem ser recuperados automaticamente após a execução do up().
        $tabelasComMaloteId = [
            'malote_envio_movimentacoes',
            'malote_envio_nao_conformidades',
            'malote_protocolo_movimentacoes',
            'malote_protocolo_nao_conformidades',
        ];

        foreach ($tabelasComMaloteId as $tabela) {
            if (!Schema::hasTable($tabela) || Schema::hasColumn($tabela, 'malote_id')) {
                continue;
            }

            Schema::table($tabela, function (Blueprint $table) {
                $table->unsignedBigInteger('malote_id')->nullable();
            });
        }

        // Recria a tabela de vínculo vazia, pois os relacionamentos anteriores
        // foram descartados no up().
        if (!Schema::hasTable('malote_envio_protocolos')) {
            Schema::create('malote_envio_protocolos', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('malote_id');
                $table->unsignedBigInteger('protocolo_id');
                $table->timestamps();

                if (Schema::hasTable('malote_envios')) {
                    $table->foreign('malote_id')
                        ->references('id')
                        ->on('malote_envios')
                        ->restrictOnDelete();
                }

                if (Schema::hasTable('malote_protocolos')) {
                    $table->foreign('protocolo_id')
                        ->references('id')
                        ->on('malote_protocolos')
                        ->restrictOnDelete();
                }

                $table->unique(['malote_id', 'protocolo_id']);
                $table->index('protocolo_id');
            });
        }
    }
};
