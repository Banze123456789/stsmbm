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
        Schema::create('atividade_externa_colaboradores', function (Blueprint $table) {
            $table->id();

            // Atividade externa
            $table->unsignedBigInteger('atividade_externa_id');

            // Colaborador participante
            $table->unsignedBigInteger('colaborador_id');

            $table->timestamps();

            // Impede o mesmo colaborador de ser lançado
            // duas vezes na mesma atividade.
            $table->unique([
                'atividade_externa_id',
                'colaborador_id',
            ]);

            // Índice para consultas por colaborador
            $table->index('colaborador_id');

            // Relacionamento com atividade externa
            $table->foreign('atividade_externa_id')
                ->references('id')
                ->on('atividades_externas')
                ->cascadeOnDelete();

            // Relacionamento com colaborador
            $table->foreign('colaborador_id')
                ->references('id_colab')
                ->on('colaboradores')
                ->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('atividade_externa_colaboradores');
    }
};