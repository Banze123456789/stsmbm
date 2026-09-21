<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {

        Schema::table('almoxarifado_solicitacao_compra_itens', function (Blueprint $table) {


            if (!Schema::hasColumn(
                'almoxarifado_solicitacao_compra_itens',
                'unidade_snapshot'
            )) {

                $table->string('unidade_snapshot')
                    ->nullable()
                    ->after('modelo_snapshot');

            }



            if (!Schema::hasColumn(
                'almoxarifado_solicitacao_compra_itens',
                'centro_custo_snapshot'
            )) {

                $table->string('centro_custo_snapshot')
                    ->nullable()
                    ->after('unidade_snapshot');

            }


        });

    }



    public function down(): void
    {

        Schema::table('almoxarifado_solicitacao_compra_itens', function (Blueprint $table) {


            if (Schema::hasColumn(
                'almoxarifado_solicitacao_compra_itens',
                'centro_custo_snapshot'
            )) {

                $table->dropColumn('centro_custo_snapshot');

            }



            if (Schema::hasColumn(
                'almoxarifado_solicitacao_compra_itens',
                'unidade_snapshot'
            )) {

                $table->dropColumn('unidade_snapshot');

            }


        });

    }

};