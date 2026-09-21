<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{

    public function up(): void
    {

        Schema::create('almoxarifado_inventario_historicos', function (Blueprint $table) {


            $table->id();



            $table->foreignId('inventario_id')
                ->constrained('almoxarifado_inventarios')
                ->cascadeOnDelete();



            $table->foreignId('usuario_id')
                ->constrained('usuarios');



            $table->string('acao');



            $table->text('descricao')
                ->nullable();



            $table->timestamps();



            $table->index([
                'inventario_id',
                'acao'
            ]);


        });

    }



    public function down(): void
    {

        Schema::dropIfExists(
            'almoxarifado_inventario_historicos'
        );

    }

};