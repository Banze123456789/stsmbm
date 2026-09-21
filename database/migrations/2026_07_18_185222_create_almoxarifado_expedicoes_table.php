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
        Schema::create('almoxarifado_expedicoes', function (Blueprint $table) {

            $table->id();

            $table->foreignId('solicitacao_id')
                ->constrained('almoxarifado_solicitacoes')
                ->cascadeOnDelete();

            $table->foreignId('usuario_id')
                ->constrained('usuarios');

            $table->enum('status', [
                'Pendente',
                'Separando',
                'Separada',
                'Entregue',
                'Cancelada'
            ])->default('Pendente');

            $table->dateTime('data_separacao')
                ->nullable();

            $table->dateTime('data_entrega')
                ->nullable();

            $table->text('observacao')
                ->nullable();

            $table->timestamps();


            $table->index('solicitacao_id');

            $table->index('usuario_id');

            $table->index('status');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('almoxarifado_expedicoes');
    }
};