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
        Schema::create('protocolo_prostata_biopsias', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('id_protocolo_prostata_acompanhamento');

            /*
             * Data em que a biópsia foi agendada pela Regulação.
             */
            $table->dateTime('data_agendamento')->nullable();

            /*
             * Data da retirada da guia.
             */
            $table->dateTime('data_retirada_guia')->nullable();

            /*
             * null = ainda não informado
             * true = realizou
             * false = não realizou
             */
            $table->boolean('realizou_biopsia')->nullable();

            /*
             * Motivo quando a biópsia não foi realizada:
             *
             * obito
             * recusa_tratamento
             * sem_condicoes_clinicas
             * acompanhamento_outro_servico
             * nao_compareceu
             */
            $table->string('motivo_nao_realizacao', 100)->nullable();

            $table->text('observacao')->nullable();

            $table->timestamps();

            $table->foreign('id_protocolo_prostata_acompanhamento')
                ->references('id')
                ->on('protocolo_prostata_acompanhamento')
                ->onDelete('cascade');

            $table->index('id_protocolo_prostata_acompanhamento');
            $table->index('data_agendamento');
            $table->index('realizou_biopsia');
            $table->index('motivo_nao_realizacao');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('protocolo_prostata_biopsias');
    }
};