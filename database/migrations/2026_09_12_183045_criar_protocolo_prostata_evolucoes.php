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
        Schema::create('protocolo_prostata_evolucoes', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('id_protocolo_prostata_acompanhamento');

            $table->unsignedBigInteger('usuarios_id');

            $table->unsignedBigInteger('unidades_id');

            $table->unsignedBigInteger('id_colab');

            $table->text('evolucao');

            $table->timestamps();

            /*
             * Índices
             */
            $table->index(
                'id_protocolo_prostata_acompanhamento',
                'ppe_protocolo_acompanhamento_index'
            );

            $table->index(
                'usuarios_id',
                'ppe_usuarios_id_index'
            );

            $table->index(
                'unidades_id',
                'ppe_unidades_id_index'
            );

            $table->index(
                'id_colab',
                'ppe_id_colab_index'
            );

            /*
             * Relacionamento com o acompanhamento
             */
            $table->foreign(
                'id_protocolo_prostata_acompanhamento',
                'ppe_protocolo_acompanhamento_foreign'
            )
                ->references('id')
                ->on('protocolo_prostata_acompanhamento')
                ->cascadeOnDelete();

            /*
             * Usuário que realizou o registro
             */
            $table->foreign(
                'usuarios_id',
                'ppe_usuarios_id_foreign'
            )
                ->references('id')
                ->on('usuarios')
                ->restrictOnDelete();

            /*
             * Unidade onde a evolução foi registrada
             */
            $table->foreign(
                'unidades_id',
                'ppe_unidades_id_foreign'
            )
                ->references('idunidade')
                ->on('unidades')
                ->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('protocolo_prostata_evolucoes', function (Blueprint $table) {
            $table->dropForeign(
                'ppe_protocolo_acompanhamento_foreign'
            );

            $table->dropForeign(
                'ppe_usuarios_id_foreign'
            );

            $table->dropForeign(
                'ppe_unidades_id_foreign'
            );
        });

        Schema::dropIfExists('protocolo_prostata_evolucoes');
    }
};