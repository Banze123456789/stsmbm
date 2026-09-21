<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{


    public function up(): void
    {

        Schema::table(
            'transportes_viagem_solicitacoes',
            function (Blueprint $table) {


                /*
                |--------------------------------------------------------------------------
                | Trecho da viagem onde a solicitação participa
                |--------------------------------------------------------------------------
                |
                | Exemplo:
                |
                | IDA      -> trecho_id 1
                | RETORNO  -> trecho_id 2
                |
                */


                $table->unsignedBigInteger('trecho_id')
                    ->nullable()
                    ->after('viagem_id');




                $table->foreign('trecho_id')
                    ->references('id')
                    ->on('transportes_viagem_trechos')
                    ->nullOnDelete();



                $table->index('trecho_id');


            }
        );


    }




    public function down(): void
    {

        Schema::table(
            'transportes_viagem_solicitacoes',
            function (Blueprint $table) {


                $table->dropForeign([
                    'trecho_id'
                ]);



                $table->dropIndex([
                    'trecho_id'
                ]);



                $table->dropColumn(
                    'trecho_id'
                );


            }
        );


    }


};