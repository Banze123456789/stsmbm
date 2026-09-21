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
        Schema::create('protocolo_prostata_regulacao_contatos', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('id_protocolo_prostata_acompanhamento');

            /*
             * Tipos:
             *
             * ligacao
             * asas
             * sms
             * e_saude
             * agenda_facil
             * assistencia_social
             */
            $table->string('tipo_contato', 50);

            /*
             * Campo opcional para detalhar o contato.
             */
            $table->text('detalhe_contato')->nullable();

            /*
             * Status:
             *
             * confirmado
             * cancelado
             * nao_respondeu
             */
            $table->string('status_contato', 50);

            /*
             * Preenchido somente quando o contato
             * for confirmado.
             */
            $table->string('confirmado_por')->nullable();

            $table->text('observacao')->nullable();

            $table->timestamps();

            $table->foreign('id_protocolo_prostata_acompanhamento')
                ->references('id')
                ->on('protocolo_prostata_acompanhamento')
                ->onDelete('cascade');

            $table->index('id_protocolo_prostata_acompanhamento');
            $table->index('tipo_contato');
            $table->index('status_contato');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('protocolo_prostata_regulacao_contatos');
    }
};