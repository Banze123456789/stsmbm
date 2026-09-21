<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {

        Schema::create('transportes_viagens', function (Blueprint $table) {


            $table->id();


            /*
            |--------------------------------------------------------------------------
            | Data da viagem
            |--------------------------------------------------------------------------
            */

            $table->date('data_viagem');



            /*
            |--------------------------------------------------------------------------
            | Controle
            |--------------------------------------------------------------------------
            */

            $table->string('status')
                  ->default('AGENDADA');



            $table->text('observacao')
                  ->nullable();



            /*
            |--------------------------------------------------------------------------
            | Usuário que criou a viagem
            |--------------------------------------------------------------------------
            */

            $table->unsignedBigInteger('usuario_criacao')
                  ->nullable();



            $table->timestamps();



            $table->index('data_viagem');

            $table->index('status');


        });

    }



    public function down(): void
    {

        Schema::dropIfExists('transportes_viagens');

    }

};