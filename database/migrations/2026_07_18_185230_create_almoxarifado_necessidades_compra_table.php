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
        Schema::create('almoxarifado_necessidades_compra', function (Blueprint $table) {

            $table->id();

            $table->foreignId('material_id')
                ->constrained('almoxarifado_materiais');

            $table->foreignId('solicitacao_id')
                ->nullable()
                ->constrained('almoxarifado_solicitacoes')
                ->nullOnDelete();

            $table->integer('quantidade_necessaria');

            $table->enum('status', [
                'Pendente',
                'Em análise',
                'Aprovada',
                'Comprada',
                'Cancelada'
            ])->default('Pendente');

            $table->text('justificativa')
                ->nullable();

            $table->foreignId('usuario_id')
                ->constrained('usuarios');

            $table->dateTime('data_necessidade')
                ->useCurrent();

            $table->timestamps();


            $table->index('material_id');

            $table->index('solicitacao_id');

            $table->index('status');

            $table->index('usuario_id');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('almoxarifado_necessidades_compra');
    }
};