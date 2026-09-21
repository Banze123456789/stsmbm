<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{

    public function up(): void
    {

        Schema::table(
            'almoxarifado_solicitacao_compra_itens',
            function (Blueprint $table) {


                $table->boolean('alteracao_manual')
                    ->default(false)
                    ->after('quantidade_solicitada');


                $table->timestamp('alterado_em')
                    ->nullable()
                    ->after('alteracao_manual');


                $table->integer('alterado_por')
                    ->nullable()
                    ->after('alterado_em');


            }
        );

    }





    public function down(): void
    {

        Schema::table(
            'almoxarifado_solicitacao_compra_itens',
            function (Blueprint $table) {


                $table->dropColumn([

                    'alteracao_manual',

                    'alterado_em',

                    'alterado_por'

                ]);


            }
        );

    }

};