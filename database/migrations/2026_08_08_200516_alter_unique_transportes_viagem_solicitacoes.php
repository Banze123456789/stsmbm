<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('transportes_viagem_solicitacoes', function (Blueprint $table) {

            $table->dropUnique(
                'transportes_viagem_solicitacoes_viagem_id_solicitacao_id_unique'
            );

        });


        Schema::table('transportes_viagem_solicitacoes', function (Blueprint $table) {

            $table->unique(
                [
                    'viagem_id',
                    'solicitacao_id',
                    'trecho_id'
                ],
                'transportes_viagem_solicitacoes_viagem_solicitacao_trecho_unique'
            );

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transportes_viagem_solicitacoes', function (Blueprint $table) {

            $table->dropUnique(
                'transportes_viagem_solicitacoes_viagem_solicitacao_trecho_unique'
            );

        });


        Schema::table('transportes_viagem_solicitacoes', function (Blueprint $table) {

            $table->unique(
                [
                    'viagem_id',
                    'solicitacao_id'
                ],
                'transportes_viagem_solicitacoes_viagem_id_solicitacao_id_unique'
            );

        });
    }
};