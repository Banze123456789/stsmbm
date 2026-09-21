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
        Schema::create('transportes_agendamentos', function (Blueprint $table) {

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
            | Veículo
            |--------------------------------------------------------------------------
            */

            $table->foreignId('veiculo_id')
                  ->constrained('transportes_veiculos');

            /*
            |--------------------------------------------------------------------------
            | Motorista
            |--------------------------------------------------------------------------
            */

            $table->foreignId('motorista_id')
                  ->constrained('transportes_motoristas');

            /*
            |--------------------------------------------------------------------------
            | Usuário que realizou o agendamento
            |--------------------------------------------------------------------------
            */

            $table->unsignedBigInteger('id_usuario_agendou');

            /*
            |--------------------------------------------------------------------------
            | Período reservado
            |--------------------------------------------------------------------------
            */

            $table->dateTime('inicio');

            $table->dateTime('fim');

            /*
            |--------------------------------------------------------------------------
            | Observações
            |--------------------------------------------------------------------------
            */

            $table->text('observacao')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Controle
            |--------------------------------------------------------------------------
            */

            $table->boolean('ativo')->default(true);

            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | Índices
            |--------------------------------------------------------------------------
            */

            $table->index('inicio');
            $table->index('fim');
            $table->index('ativo');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transportes_agendamentos');
    }
};