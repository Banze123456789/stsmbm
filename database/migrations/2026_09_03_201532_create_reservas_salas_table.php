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
        Schema::create('reservas_salas', function (Blueprint $table) {
            $table->id();

            // Dados da solicitação
            $table->timestamp('data_solicitacao')->useCurrent();
            $table->date('data_reuniao');
            $table->time('hora_inicio');
            $table->time('hora_fim');

            // Reunião
            $table->unsignedInteger('quantidade_pessoas');
            $table->text('tema_reuniao');
            $table->string('local', 50);
            $table->string('local_externo')->nullable();
            $table->string('responsavel_reuniao');

            // Coffee Break
            $table->string('cafe', 50)->default('sem_cafe');

            // Estrutura
            $table->boolean('toalha_tnt')->default(false);
            $table->boolean('necessario_copa')->default(false);

            // Transporte
            $table->boolean('necessario_transporte')->default(false);
            $table->time('hora_saida_transporte')->nullable();
            $table->time('hora_retorno_transporte')->nullable();

            // Controle da solicitação
            $table->string('status', 30)->default('pre_solicitada');

            // Usuário que realizou a solicitação
            $table->unsignedBigInteger('idusuario')->nullable();

            // Administração
            $table->unsignedBigInteger('idadministrador')->nullable();
            $table->timestamp('data_agendamento')->nullable();
            $table->timestamp('data_cancelamento')->nullable();
            $table->text('motivo_cancelamento')->nullable();

            $table->timestamps();

            // Índices para consultas da agenda
            $table->index('data_reuniao');
            $table->index('status');
            $table->index('local');
            $table->index('idusuario');
            $table->index('idadministrador');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservas_salas');
    }
};