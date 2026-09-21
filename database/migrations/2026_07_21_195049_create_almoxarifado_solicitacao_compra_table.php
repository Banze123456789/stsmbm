<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{


    public function up(): void
    {

        Schema::create('almoxarifado_solicitacoes_compra', function (Blueprint $table) {


            $table->id();



            /*
            |--------------------------------------------------------------------------
            | Competência da solicitação
            |--------------------------------------------------------------------------
            */

            $table->integer('mes');

            $table->integer('ano');



            /*
            |--------------------------------------------------------------------------
            | Usuário que gerou a solicitação
            |--------------------------------------------------------------------------
            */

            $table->unsignedBigInteger('usuario_id');



            /*
            |--------------------------------------------------------------------------
            | Status
            |--------------------------------------------------------------------------
            */

            $table->string('status')
                ->default('ABERTA');



            /*
            |--------------------------------------------------------------------------
            | Observação
            |--------------------------------------------------------------------------
            */

            $table->text('observacao')
                ->nullable();



            $table->timestamps();



            $table->foreign('usuario_id')
                ->references('id')
                ->on('usuarios');



            $table->index([
                'mes',
                'ano'
            ]);



        });

    }



    public function down(): void
    {

        Schema::dropIfExists(
            'almoxarifado_solicitacoes_compra'
        );

    }


};