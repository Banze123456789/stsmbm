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
        Schema::create('almoxarifado_expedicao_itens', function (Blueprint $table) {

            $table->id();

            $table->foreignId('expedicao_id')
                ->constrained('almoxarifado_expedicoes')
                ->cascadeOnDelete();

            $table->foreignId('solicitacao_item_id')
                ->constrained('almoxarifado_solicitacao_itens')
                ->cascadeOnDelete();

            $table->foreignId('material_id')
                ->constrained('almoxarifado_materiais');

            $table->integer('quantidade_separada');

            $table->integer('quantidade_entregue')
                ->default(0);

            $table->text('observacao')
                ->nullable();

            $table->timestamps();


            $table->index('expedicao_id');

            $table->index('solicitacao_item_id');

            $table->index('material_id');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('almoxarifado_expedicao_itens');
    }
};