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


                if (!Schema::hasColumn(
                    'almoxarifado_solicitacao_compra_itens',
                    'descricao_fornecedor'
                )) {

                    $table->string('descricao_fornecedor')
                        ->nullable();

                }



                if (!Schema::hasColumn(
                    'almoxarifado_solicitacao_compra_itens',
                    'valor_unitario'
                )) {

                    $table->decimal('valor_unitario',10,2)
                        ->nullable();

                }




                if (!Schema::hasColumn(
                    'almoxarifado_solicitacao_compra_itens',
                    'valor_total'
                )) {

                    $table->decimal('valor_total',10,2)
                        ->nullable();

                }




                if (!Schema::hasColumn(
                    'almoxarifado_solicitacao_compra_itens',
                    'numero_solicitacao_compra'
                )) {

                    $table->string('numero_solicitacao_compra')
                        ->nullable();

                }




                if (!Schema::hasColumn(
                    'almoxarifado_solicitacao_compra_itens',
                    'em_estoque'
                )) {

                    $table->integer('em_estoque')
                        ->default(0);

                }




                if (!Schema::hasColumn(
                    'almoxarifado_solicitacao_compra_itens',
                    'nota_fiscal'
                )) {

                    $table->string('nota_fiscal')
                        ->nullable();

                }


            }
        );

    }





    public function down(): void
    {

        Schema::table(
            'almoxarifado_solicitacao_compra_itens',
            function (Blueprint $table) {


                $campos = [

                    'descricao_fornecedor',

                    'valor_unitario',

                    'valor_total',

                    'numero_solicitacao_compra',

                    'em_estoque',

                    'nota_fiscal'

                ];


                foreach($campos as $campo){


                    if(Schema::hasColumn(
                        'almoxarifado_solicitacao_compra_itens',
                        $campo
                    )){


                        $table->dropColumn($campo);


                    }


                }


            }
        );

    }

};