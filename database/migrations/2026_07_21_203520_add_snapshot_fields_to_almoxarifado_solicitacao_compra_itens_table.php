<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{


    public function up()
    {

        Schema::table(
            'almoxarifado_solicitacao_compra_itens',
            function (Blueprint $table) {


                $table->string('nome_snapshot')
                    ->nullable()
                    ->after('material_id');


                $table->string('marca_snapshot')
                    ->nullable()
                    ->after('nome_snapshot');


                $table->string('modelo_snapshot')
                    ->nullable()
                    ->after('marca_snapshot');


                $table->integer('total_consumo_material')
                    ->default(0)
                    ->after('percentual');


            }
        );

    }



    public function down()
    {

        Schema::table(
            'almoxarifado_solicitacao_compra_itens',
            function (Blueprint $table) {


                $table->dropColumn([

                    'nome_snapshot',

                    'marca_snapshot',

                    'modelo_snapshot',

                    'total_consumo_material',

                ]);


            }
        );

    }


};