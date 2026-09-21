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
        Schema::create('transportes_solicitacoes', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Solicitante
            |--------------------------------------------------------------------------
            */

            $table->unsignedBigInteger('idunidade');

            $table->unsignedBigInteger('id_usuario_solicitante');

            $table->foreignId('tipo_servico_id')
                ->constrained('transportes_tipos_servicos');

            /*
            |--------------------------------------------------------------------------
            | Transporte de Passageiros
            |--------------------------------------------------------------------------
            */

            $table->string('passageiro',150)->nullable();

            $table->unsignedSmallInteger('quantidade_passageiros')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Motoboy
            |--------------------------------------------------------------------------
            */

            $table->boolean('retirada_documento')->default(false);

            $table->boolean('entrega_documento')->default(false);

            $table->text('descricao_documento')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Origem / Destino
            |--------------------------------------------------------------------------
            */

            $table->string('origem')->nullable();

            $table->string('destino')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Somente Remanejamento de Vacinas
            |--------------------------------------------------------------------------
            */

            $table->unsignedBigInteger('id_unidade_origem')->nullable();

            $table->unsignedBigInteger('id_unidade_destino')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Viagem
            |--------------------------------------------------------------------------
            */

            $table->text('motivo');

            $table->date('data_saida');

            $table->time('hora_saida');

            $table->boolean('necessita_retorno')->default(false);

            $table->date('data_retorno')->nullable();

            $table->time('hora_retorno')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Futuro (Mapa)
            |--------------------------------------------------------------------------
            */

            $table->decimal('distancia_km',8,2)->nullable();

            $table->unsignedInteger('tempo_estimado_minutos')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Observações
            |--------------------------------------------------------------------------
            */

            $table->text('observacao')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Fluxo
            |--------------------------------------------------------------------------
            */

            $table->string('status',40)->default('SOLICITADA');

            $table->text('justificativa_reprovacao')->nullable();

            $table->text('justificativa_cancelamento')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Responsáveis
            |--------------------------------------------------------------------------
            */

            $table->unsignedBigInteger('id_usuario_aprovou')->nullable();

            $table->unsignedBigInteger('id_usuario_reprovou')->nullable();

            $table->unsignedBigInteger('id_usuario_cancelou')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Datas
            |--------------------------------------------------------------------------
            */

            $table->timestamp('data_aprovacao')->nullable();

            $table->timestamp('data_reprovacao')->nullable();

            $table->timestamp('data_confirmacao')->nullable();

            $table->timestamp('data_cancelamento')->nullable();

            $table->timestamp('data_finalizacao')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Confirmação
            |--------------------------------------------------------------------------
            */

            $table->boolean('confirmado')->default(false);

            /*
            |--------------------------------------------------------------------------
            | E-mails
            |--------------------------------------------------------------------------
            */

            $table->boolean('email_aprovacao_enviado')->default(false);

            $table->boolean('email_confirmacao_enviado')->default(false);

            $table->boolean('email_cancelamento_enviado')->default(false);

            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | Índices
            |--------------------------------------------------------------------------
            */

            $table->index('idunidade');
            $table->index('id_usuario_solicitante');
            $table->index('tipo_servico_id');
            $table->index('status');
            $table->index('data_saida');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transportes_solicitacoes');
    }
};