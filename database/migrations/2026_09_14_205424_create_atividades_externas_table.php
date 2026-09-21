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
        Schema::create('atividades_externas', function (Blueprint $table) {
            $table->id();

            // Unidade responsável pelo lançamento
            $table->unsignedBigInteger('unidade_id');

            // Usuário que realizou o lançamento
            $table->unsignedBigInteger('idusuario');

            // Tipo da atividade
            $table->string('tipo_atividade', 50);

            // Preenchido somente quando tipo_atividade = outros
            $table->string('descricao_atividade')->nullable();

            // Instituição responsável
            $table->string('instituicao_responsavel', 50);

            // Preenchido somente quando instituicao_responsavel = outros
            $table->string('outra_instituicao')->nullable();

            // Data e período
            $table->date('data');
            $table->string('periodo', 20);

            // Horário da atividade
            $table->time('hora_inicio');
            $table->time('hora_fim');

            // Deslocamento
            $table->boolean('contabiliza_deslocamento')->default(false);

            $table->time('hora_saida_unidade')->nullable();
            $table->time('hora_chegada_local')->nullable();
            $table->time('hora_saida_local')->nullable();
            $table->time('hora_retorno_unidade')->nullable();

            $table->timestamps();

            // Relacionamento com a unidade
            $table->foreign('unidade_id')
                ->references('idunidade')
                ->on('unidades')
                ->restrictOnDelete();

            // Índices para consultas e relatórios
            $table->index('unidade_id');
            $table->index('idusuario');
            $table->index('data');
            $table->index('tipo_atividade');
            $table->index('instituicao_responsavel');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('atividades_externas');
    }
};