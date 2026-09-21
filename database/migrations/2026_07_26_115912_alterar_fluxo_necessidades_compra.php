<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {


        Schema::table('almoxarifado_necessidades_compra', function (Blueprint $table) {


            $table->integer('saldo_atual')
                ->default(0)
                ->after('quantidade_necessaria');


            $table->integer('estoque_minimo')
                ->default(0)
                ->after('saldo_atual');


            $table->integer('quantidade_sugerida')
                ->default(0)
                ->after('estoque_minimo');



            $table->enum('origem', [

                'ESTOQUE_MINIMO',

                'MANUAL'

            ])
            ->default('ESTOQUE_MINIMO')
            ->after('status');



            $table->dateTime('gerada_em')
                ->nullable()
                ->after('data_necessidade');



        });




        Schema::table('almoxarifado_necessidade_compra_historicos', function (Blueprint $table) {


            $table->string('status_anterior',50)
                ->nullable()
                ->change();


            $table->string('status_novo',50)
                ->change();


        });



    }



    public function down(): void
    {


        Schema::table('almoxarifado_necessidades_compra', function (Blueprint $table) {


            $table->dropColumn([

                'saldo_atual',

                'estoque_minimo',

                'quantidade_sugerida',

                'origem',

                'gerada_em'

            ]);


        });



    }

};