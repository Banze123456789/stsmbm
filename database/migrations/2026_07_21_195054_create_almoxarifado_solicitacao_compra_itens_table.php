<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{


    public function up(): void
    {


        Schema::create('almoxarifado_solicitacao_compra_itens', function (Blueprint $table) {



            $table->id();



            /*
            |--------------------------------------------------------------------------
            | Solicitação de compra
            |--------------------------------------------------------------------------
            */

            $table->unsignedBigInteger(
                'solicitacao_compra_id'
            );



            /*
            |--------------------------------------------------------------------------
            | Material
            |--------------------------------------------------------------------------
            */

            $table->unsignedBigInteger(
                'material_id'
            );



            /*
            |--------------------------------------------------------------------------
            | Quantidades
            |--------------------------------------------------------------------------
            */


            // quantidade que saiu no período
            $table->integer(
                'quantidade_sugerida'
            )
            ->default(0);



            // quantidade que o usuário realmente deseja comprar
            $table->integer(
                'quantidade_solicitada'
            )
            ->default(0);



            /*
            |--------------------------------------------------------------------------
            | Percentual de consumo por unidade
            |--------------------------------------------------------------------------
            */

            $table->decimal(
                'percentual',
                5,
                2
            )
            ->default(0);



            /*
            |--------------------------------------------------------------------------
            | Observação
            |--------------------------------------------------------------------------
            */

            $table->text(
                'observacao'
            )
            ->nullable();



            $table->timestamps();





            $table->foreign(
                'solicitacao_compra_id'
            )
            ->references('id')
            ->on('almoxarifado_solicitacoes_compra')
            ->cascadeOnDelete();





            $table->foreign(
                'material_id'
            )
            ->references('id')
            ->on('almoxarifado_materiais');



            $table->index(
                'material_id'
            );



        });


    }




    public function down(): void
    {

        Schema::dropIfExists(
            'almoxarifado_solicitacao_compra_itens'
        );

    }


};