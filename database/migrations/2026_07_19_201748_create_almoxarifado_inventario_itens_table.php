<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('almoxarifado_inventario_itens', function (Blueprint $table) {

            $table->id();


            $table->foreignId('inventario_id')
                ->constrained('almoxarifado_inventarios')
                ->cascadeOnDelete();


            $table->foreignId('material_id')
                ->constrained('almoxarifado_materiais');


            $table->foreignId('lote_id')
                ->nullable()
                ->constrained('almoxarifado_lotes')
                ->nullOnDelete();


            // saldo encontrado no sistema no momento da contagem
            $table->integer('saldo_sistema')
                ->default(0);


            // quantidade informada pela contagem física
            $table->integer('quantidade_contada')
                ->default(0);


            // diferença calculada
            $table->integer('diferenca')
                ->default(0);


            $table->text('observacao')
                ->nullable();


            $table->timestamps();


            $table->index([
                'inventario_id',
                'material_id'
            ]);

        });
    }


    public function down(): void
    {
        Schema::dropIfExists('almoxarifado_inventario_itens');
    }

};