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
        Schema::create('transportes_solicitacao_historicos', function (Blueprint $table) {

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
            | Usuário
            |--------------------------------------------------------------------------
            */

            $table->unsignedBigInteger('id_usuario');

            /*
            |--------------------------------------------------------------------------
            | Evento
            |--------------------------------------------------------------------------
            */

            $table->string('acao',50);

            $table->text('descricao')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Controle
            |--------------------------------------------------------------------------
            */

            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | Índices
            |--------------------------------------------------------------------------
            */

            $table->index('id_usuario');
            $table->index('acao');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transportes_solicitacao_historicos');
    }
};