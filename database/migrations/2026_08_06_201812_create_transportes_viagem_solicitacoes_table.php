<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {

        Schema::create('transportes_viagem_solicitacoes', function (Blueprint $table) {


            $table->id();



            $table->unsignedBigInteger('viagem_id');



            $table->unsignedBigInteger('solicitacao_id');



            /*
            |--------------------------------------------------------------------------
            | Quantidade de passageiros desta solicitação
            |--------------------------------------------------------------------------
            */

            $table->integer('quantidade_passageiros')
                  ->default(1);



            $table->timestamps();




            $table->foreign('viagem_id')
                  ->references('id')
                  ->on('transportes_viagens')
                  ->cascadeOnDelete();



            $table->foreign('solicitacao_id')
                  ->references('id')
                  ->on('transportes_solicitacoes')
                  ->cascadeOnDelete();



            $table->unique([
                'viagem_id',
                'solicitacao_id'
            ]);



        });

    }



    public function down(): void
    {

        Schema::dropIfExists('transportes_viagem_solicitacoes');

    }

};