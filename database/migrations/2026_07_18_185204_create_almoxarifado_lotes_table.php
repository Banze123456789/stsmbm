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
        Schema::create('almoxarifado_lotes', function (Blueprint $table) {

            $table->id();

            $table->foreignId('material_id')
                ->constrained('almoxarifado_materiais');

            $table->foreignId('fornecedor_id')
                ->nullable()
                ->constrained('almoxarifado_fornecedores');

            $table->string('nota_fiscal', 50)->nullable();

            $table->string('pedido_compra', 50)->nullable();

            $table->date('data_entrada');

            $table->integer('quantidade');

            $table->integer('saldo');

            $table->decimal('valor_unitario',12,2)->nullable();

            $table->text('observacao')->nullable();

            $table->unsignedBigInteger('usuario_id');

            $table->timestamps();

            $table->index('material_id');

            $table->index('data_entrada');

            $table->index('saldo');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('almoxarifado_lotes');
    }
};