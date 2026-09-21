<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {

        Schema::create('transportes_viagem_trechos', function (Blueprint $table) {


            $table->id();



            $table->unsignedBigInteger('viagem_id');



            /*
            |--------------------------------------------------------------------------
            | IDA ou RETORNO
            |--------------------------------------------------------------------------
            */

            $table->string('tipo')
                  ->default('IDA');



            $table->string('origem');

            $table->string('destino');



            $table->time('hora_saida');

            $table->time('hora_chegada')
                  ->nullable();



            /*
            |--------------------------------------------------------------------------
            | Recursos utilizados no trecho
            |--------------------------------------------------------------------------
            */

            $table->unsignedBigInteger('veiculo_id')
                  ->nullable();



            $table->unsignedBigInteger('motorista_id')
                  ->nullable();



            $table->text('observacao')
                  ->nullable();



            $table->timestamps();





            $table->foreign('viagem_id')
                  ->references('id')
                  ->on('transportes_viagens')
                  ->cascadeOnDelete();



            $table->foreign('veiculo_id')
                  ->references('id')
                  ->on('transportes_veiculos')
                  ->nullOnDelete();



            $table->foreign('motorista_id')
                  ->references('id')
                  ->on('transportes_motoristas')
                  ->nullOnDelete();



            $table->index([
                'viagem_id',
                'tipo'
            ]);



        });

    }



    public function down(): void
    {

        Schema::dropIfExists('transportes_viagem_trechos');

    }

};