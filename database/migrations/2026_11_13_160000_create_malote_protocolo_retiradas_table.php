<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('malote_protocolo_retiradas')) {
            return;
        }

        Schema::create('malote_protocolo_retiradas', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('protocolo_id');
            $table->unsignedBigInteger('setor_id');
            $table->string('cpf_retirada', 14);
            $table->string('nome_retirada', 150);

            $table->unsignedBigInteger('usuario_registro_id')->nullable();
            $table->timestampTz('data_retirada');

            $table->timestamps();

            // Um protocolo pode ter apenas um registro de retirada.
            $table->unique('protocolo_id', 'malote_protocolo_retiradas_protocolo_unique');

            $table->foreign('protocolo_id', 'malote_protocolo_retiradas_protocolo_fk')
                ->references('id')
                ->on('malote_protocolos')
                ->restrictOnDelete();

            $table->foreign('setor_id', 'malote_protocolo_retiradas_setor_fk')
                ->references('id')
                ->on('malote_cta_setores_recebimento')
                ->restrictOnDelete();

            $table->foreign('usuario_registro_id', 'malote_protocolo_retiradas_usuario_fk')
                ->references('id')
                ->on('usuarios')
                ->nullOnDelete();

            $table->index('cpf_retirada', 'malote_protocolo_retiradas_cpf_index');
            $table->index('data_retirada', 'malote_protocolo_retiradas_data_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('malote_protocolo_retiradas');
    }
};
