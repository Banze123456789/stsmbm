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
        Schema::create('transportes_notificacoes', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Solicitação
            |--------------------------------------------------------------------------
            */

            $table->foreignId('solicitacao_id')
                  ->constrained('transportes_solicitacoes')
                  ->cascadeOnDelete();

            /*
            |--------------------------------------------------------------------------
            | Destinatário
            |--------------------------------------------------------------------------
            */

            $table->string('email',150);

            $table->string('nome',150)->nullable();

            /*
            |--------------------------------------------------------------------------
            | Notificação
            |--------------------------------------------------------------------------
            */

            $table->string('tipo',50);

            /*
                APROVACAO
                REPROVACAO
                CONFIRMACAO
                CANCELAMENTO
                LEMBRETE
            */

            $table->string('status',30)->default('PENDENTE');

            /*
                PENDENTE
                ENVIADO
                ERRO
            */

            $table->text('mensagem_erro')->nullable();

            $table->timestamp('data_envio')->nullable();

            $table->timestamps();

            $table->index('solicitacao_id');
            $table->index('status');
            $table->index('tipo');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transportes_notificacoes');
    }
};