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
        Schema::create('almoxarifado_solicitacao_itens', function (Blueprint $table) {

            $table->id();

            $table->foreignId('solicitacao_id')
                ->constrained('almoxarifado_solicitacoes')
                ->cascadeOnDelete();

            $table->foreignId('material_id')
                ->constrained('almoxarifado_materiais');

            $table->integer('quantidade_solicitada');

            $table->integer('quantidade_aprovada')->default(0);

            $table->integer('quantidade_expedida')->default(0);

            $table->integer('quantidade_estornada')->default(0);

            $table->text('observacao')->nullable();

            $table->timestamps();

            $table->index('solicitacao_id');

            $table->index('material_id');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('almoxarifado_solicitacao_itens');
    }
};