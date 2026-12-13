<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cta_setores_recebimento', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 120);
            $table->text('descricao')->nullable();
            $table->boolean('ativo')->default(true);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();

            $table->foreign('created_by')
                ->references('id')
                ->on('usuarios')
                ->nullOnDelete();

            $table->foreign('updated_by')
                ->references('id')
                ->on('usuarios')
                ->nullOnDelete();
        });

        Schema::create('cta_setores_usuarios', function (Blueprint $table) {
            $table->unsignedBigInteger('setor_id');
            $table->unsignedBigInteger('usuario_id');
            $table->timestamps();

            $table->primary(['setor_id', 'usuario_id']);

            $table->foreign('setor_id')
                ->references('id')
                ->on('cta_setores_recebimento')
                ->cascadeOnDelete();

            $table->foreign('usuario_id')
                ->references('id')
                ->on('usuarios')
                ->cascadeOnDelete();

            $table->index('usuario_id');
        });

        Schema::create('protocolos_envio', function (Blueprint $table) {
            $table->id();
            $table->string('numero_protocolo', 30)->unique();

            $table->integer('unidade_origem_id');
            $table->integer('unidade_destino_id');

            $table->unsignedBigInteger('setor_cta_id')->nullable();

            $table->string('status', 40)->default('criado');
            $table->text('observacao')->nullable();

            $table->unsignedBigInteger('usuario_criacao_id');
            $table->unsignedBigInteger('usuario_atualizacao_id')->nullable();

            $table->timestampTz('data_envio')->nullable();
            $table->timestampTz('data_recebimento')->nullable();
            $table->timestampTz('data_conclusao')->nullable();

            $table->timestamps();

            $table->foreign('unidade_origem_id')
                ->references('idunidade')
                ->on('unidades')
                ->restrictOnDelete();

            $table->foreign('unidade_destino_id')
                ->references('idunidade')
                ->on('unidades')
                ->restrictOnDelete();

            $table->foreign('setor_cta_id')
                ->references('id')
                ->on('cta_setores_recebimento')
                ->restrictOnDelete();

            $table->foreign('usuario_criacao_id')
                ->references('id')
                ->on('usuarios')
                ->restrictOnDelete();

            $table->foreign('usuario_atualizacao_id')
                ->references('id')
                ->on('usuarios')
                ->nullOnDelete();

            $table->index(['unidade_origem_id', 'status']);
            $table->index(['unidade_destino_id', 'status']);
            $table->index('setor_cta_id');
        });

        Schema::create('protocolos_envio_itens', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('protocolo_id');
            $table->text('descricao');

            $table->boolean('conforme')->nullable();
            $table->text('observacao_conferencia')->nullable();

            $table->unsignedBigInteger('usuario_conferencia_id')->nullable();
            $table->timestampTz('data_conferencia')->nullable();

            $table->timestamps();

            $table->foreign('protocolo_id')
                ->references('id')
                ->on('protocolos_envio')
                ->restrictOnDelete();

            $table->foreign('usuario_conferencia_id')
                ->references('id')
                ->on('usuarios')
                ->nullOnDelete();

            $table->index(['protocolo_id', 'conforme']);
        });

        Schema::create('malotes_envio', function (Blueprint $table) {
            $table->id();
            $table->string('numero_malote', 30)->unique();
            $table->string('numero_lacre', 60)->nullable();

            $table->integer('unidade_origem_id');
            $table->integer('unidade_destino_id');

            $table->unsignedBigInteger('setor_cta_id')->nullable();

            $table->string('status', 40)->default('criado');
            $table->text('observacao')->nullable();

            $table->unsignedBigInteger('usuario_criacao_id');
            $table->unsignedBigInteger('usuario_envio_id')->nullable();
            $table->unsignedBigInteger('usuario_recebimento_id')->nullable();

            $table->timestampTz('data_envio')->nullable();
            $table->timestampTz('data_recebimento')->nullable();

            $table->timestamps();

            $table->foreign('unidade_origem_id')
                ->references('idunidade')
                ->on('unidades')
                ->restrictOnDelete();

            $table->foreign('unidade_destino_id')
                ->references('idunidade')
                ->on('unidades')
                ->restrictOnDelete();

            $table->foreign('setor_cta_id')
                ->references('id')
                ->on('cta_setores_recebimento')
                ->restrictOnDelete();

            $table->foreign('usuario_criacao_id')
                ->references('id')
                ->on('usuarios')
                ->restrictOnDelete();

            $table->foreign('usuario_envio_id')
                ->references('id')
                ->on('usuarios')
                ->nullOnDelete();

            $table->foreign('usuario_recebimento_id')
                ->references('id')
                ->on('usuarios')
                ->nullOnDelete();

            $table->index(['unidade_destino_id', 'status']);
            $table->index(['unidade_origem_id', 'status']);
        });

        Schema::create('malote_envio_protocolos', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('malote_id');
            $table->unsignedBigInteger('protocolo_id');

            $table->timestamps();

            $table->foreign('malote_id')
                ->references('id')
                ->on('malotes_envio')
                ->restrictOnDelete();

            $table->foreign('protocolo_id')
                ->references('id')
                ->on('protocolos_envio')
                ->restrictOnDelete();

            $table->unique(['malote_id', 'protocolo_id']);
            $table->index('protocolo_id');
        });

        Schema::create('protocolo_envio_movimentacoes', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('protocolo_id');
            $table->unsignedBigInteger('malote_id')->nullable();

            $table->string('acao', 50);
            $table->string('status_anterior', 40)->nullable();
            $table->string('status_novo', 40)->nullable();

            $table->integer('unidade_origem_id')->nullable();
            $table->integer('unidade_destino_id')->nullable();

            $table->unsignedBigInteger('usuario_id');
            $table->text('justificativa')->nullable();
            $table->jsonb('detalhes')->nullable();

            $table->timestampTz('data_movimentacao');
            $table->timestamps();

            $table->foreign('protocolo_id')
                ->references('id')
                ->on('protocolos_envio')
                ->restrictOnDelete();

            $table->foreign('malote_id')
                ->references('id')
                ->on('malotes_envio')
                ->restrictOnDelete();

            $table->foreign('unidade_origem_id')
                ->references('idunidade')
                ->on('unidades')
                ->restrictOnDelete();

            $table->foreign('unidade_destino_id')
                ->references('idunidade')
                ->on('unidades')
                ->restrictOnDelete();

            $table->foreign('usuario_id')
                ->references('id')
                ->on('usuarios')
                ->restrictOnDelete();

            $table->index(['protocolo_id', 'data_movimentacao']);
            $table->index(['malote_id', 'data_movimentacao']);
        });

        Schema::create('protocolo_envio_nao_conformidades', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('protocolo_id');
            $table->unsignedBigInteger('item_id')->nullable();
            $table->unsignedBigInteger('malote_id')->nullable();

            $table->integer('unidade_responsavel_id');
            $table->string('status', 40)->default('aberto');
            $table->text('motivo');
            $table->text('resposta')->nullable();

            $table->unsignedBigInteger('usuario_registro_id');
            $table->unsignedBigInteger('usuario_resolucao_id')->nullable();

            $table->timestampTz('data_resolucao')->nullable();
            $table->timestamps();

            $table->foreign('protocolo_id')
                ->references('id')
                ->on('protocolos_envio')
                ->restrictOnDelete();

            $table->foreign('item_id')
                ->references('id')
                ->on('protocolos_envio_itens')
                ->restrictOnDelete();

            $table->foreign('malote_id')
                ->references('id')
                ->on('malotes_envio')
                ->restrictOnDelete();

            $table->foreign('unidade_responsavel_id')
                ->references('idunidade')
                ->on('unidades')
                ->restrictOnDelete();

            $table->foreign('usuario_registro_id')
                ->references('id')
                ->on('usuarios')
                ->restrictOnDelete();

            $table->foreign('usuario_resolucao_id')
                ->references('id')
                ->on('usuarios')
                ->nullOnDelete();

            $table->index(['protocolo_id', 'status']);
            $table->index(['malote_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('protocolo_envio_nao_conformidades');
        Schema::dropIfExists('protocolo_envio_movimentacoes');
        Schema::dropIfExists('malote_envio_protocolos');
        Schema::dropIfExists('protocolos_envio_itens');
        Schema::dropIfExists('malotes_envio');
        Schema::dropIfExists('protocolos_envio');
        Schema::dropIfExists('cta_setores_usuarios');
        Schema::dropIfExists('cta_setores_recebimento');
    }
};
