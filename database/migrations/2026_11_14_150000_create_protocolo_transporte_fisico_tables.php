<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('protocolo_transporte_fisico', function (Blueprint $table) {
            $table->id();

            // Referência de leitura ao protocolo eletrônico. Não altera sua tabela.
            $table->unsignedBigInteger('protocolo_id')->unique();
            $table->string('numero_protocolo', 100);

            // Estado exclusivo do transporte físico.
            $table->string('status', 30)->default('no_palete')->index();
            $table->string('palete_numero', 50)->nullable()->index();

            // Motorista autenticado no SIS20.
            $table->unsignedBigInteger('motorista_id')->nullable()->index();
            $table->string('motorista_nome', 180)->nullable();
            $table->timestamp('retirado_em')->nullable();

            // Profissional da unidade que confirmou a entrega física.
            $table->unsignedInteger('colaborador_recebedor_id')->nullable()->index();
            $table->string('cpf_recebedor', 11)->nullable();
            $table->string('nome_recebedor', 180)->nullable();
            $table->timestamp('recebido_em')->nullable();

            $table->timestamps();

            $table->index(['status', 'palete_numero'], 'ptf_status_palete_idx');
        });

        Schema::create('protocolo_transporte_movimentacoes', function (Blueprint $table) {
            $table->id();

            // Referências lógicas para manter o histórico independente.
            $table->unsignedBigInteger('transporte_fisico_id')->index();
            $table->unsignedBigInteger('protocolo_id')->index();
            $table->string('numero_protocolo', 100);

            $table->string('acao', 30);
            $table->string('status_anterior', 30)->nullable();
            $table->string('status_novo', 30);

            $table->string('palete_numero', 50)->nullable();

            $table->unsignedBigInteger('usuario_id')->nullable()->index();
            $table->string('usuario_nome', 180)->nullable();

            $table->unsignedInteger('colaborador_recebedor_id')->nullable()->index();
            $table->string('cpf_recebedor', 11)->nullable();
            $table->string('nome_recebedor', 180)->nullable();

            $table->text('observacao')->nullable();
            $table->timestamp('data_movimentacao')->useCurrent();
            $table->timestamps();

            $table->index(
                ['protocolo_id', 'data_movimentacao'],
                'ptm_protocolo_data_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('protocolo_transporte_movimentacoes');
        Schema::dropIfExists('protocolo_transporte_fisico');
    }
};
