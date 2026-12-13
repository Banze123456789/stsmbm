<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('malote_envio_movimentacoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('malote_id')->constrained('malote_envios')->restrictOnDelete();
            $table->string('acao', 60);
            $table->string('status_anterior', 40)->nullable();
            $table->string('status_novo', 40)->nullable();
            $table->integer('unidade_origem_id')->nullable();
            $table->integer('unidade_destino_id')->nullable();
            $table->foreignId('usuario_id')->constrained('usuarios')->restrictOnDelete();
            $table->text('justificativa')->nullable();
            $table->jsonb('detalhes')->nullable();
            $table->timestampTz('data_movimentacao');
            $table->timestamps();

            $table->foreign('unidade_origem_id')->references('idunidade')->on('unidades')->restrictOnDelete();
            $table->foreign('unidade_destino_id')->references('idunidade')->on('unidades')->restrictOnDelete();
            $table->index(['malote_id', 'data_movimentacao']);
        });

        Schema::create('malote_envio_nao_conformidades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('malote_id')->constrained('malote_envios')->restrictOnDelete();
            $table->integer('unidade_responsavel_id');
            $table->string('status', 40)->default('aberto');
            $table->text('motivo');
            $table->text('resposta')->nullable();
            $table->foreignId('usuario_registro_id')->constrained('usuarios')->restrictOnDelete();
            $table->foreignId('usuario_resolucao_id')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->timestampTz('data_resolucao')->nullable();
            $table->timestamps();

            $table->foreign('unidade_responsavel_id')->references('idunidade')->on('unidades')->restrictOnDelete();
            $table->index(['malote_id', 'status']);
            $table->index(['unidade_responsavel_id', 'status']);
        });

        Schema::create('malote_envio_nao_conformidade_movimentacoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nao_conformidade_id')
                ->constrained('malote_envio_nao_conformidades')
                ->restrictOnDelete();
            $table->string('acao', 60);
            $table->string('status_anterior', 40)->nullable();
            $table->string('status_novo', 40)->nullable();
            $table->foreignId('usuario_id')->constrained('usuarios')->restrictOnDelete();
            $table->text('justificativa')->nullable();
            $table->jsonb('detalhes')->nullable();
            $table->timestamps();

            $table->index(['nao_conformidade_id', 'created_at'], 'malote_nc_mov_data_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('malote_envio_nao_conformidade_movimentacoes');
        Schema::dropIfExists('malote_envio_nao_conformidades');
        Schema::dropIfExists('malote_envio_movimentacoes');
    }
};
