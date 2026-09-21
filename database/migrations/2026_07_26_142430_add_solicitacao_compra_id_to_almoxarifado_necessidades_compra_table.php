<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {

        Schema::table(
            'almoxarifado_necessidades_compra',
            function (Blueprint $table) {


                $table->unsignedBigInteger(
                    'solicitacao_compra_id'
                )
                ->nullable()
                ->after('solicitacao_id');


                $table->foreign(
                    'solicitacao_compra_id'
                )
                ->references('id')
                ->on('almoxarifado_solicitacoes_compra')
                ->nullOnDelete();


            }
        );

    }



    public function down(): void
    {

        Schema::table(
            'almoxarifado_necessidades_compra',
            function (Blueprint $table) {


                $table->dropForeign([
                    'solicitacao_compra_id'
                ]);


                $table->dropColumn(
                    'solicitacao_compra_id'
                );


            }
        );

    }

};