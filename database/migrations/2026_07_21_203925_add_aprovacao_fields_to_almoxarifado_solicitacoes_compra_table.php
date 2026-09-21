<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{

    public function up()
    {

        Schema::table(
            'almoxarifado_solicitacoes_compra',
            function (Blueprint $table) {


                $table->integer('aprovado_por')
                    ->nullable()
                    ->after('status');


                $table->timestamp('aprovado_em')
                    ->nullable()
                    ->after('aprovado_por');


                $table->integer('reprovado_por')
                    ->nullable()
                    ->after('aprovado_em');


                $table->timestamp('reprovado_em')
                    ->nullable()
                    ->after('reprovado_por');


                $table->text('motivo_reprovacao')
                    ->nullable()
                    ->after('reprovado_em');


            }
        );

    }



    public function down()
    {

        Schema::table(
            'almoxarifado_solicitacoes_compra',
            function (Blueprint $table) {


                $table->dropColumn([

                    'aprovado_por',

                    'aprovado_em',

                    'reprovado_por',

                    'reprovado_em',

                    'motivo_reprovacao',

                ]);

            }
        );

    }

};