<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {


        DB::statement("
            ALTER TABLE almoxarifado_necessidade_compra_historicos
            DROP CONSTRAINT IF EXISTS
            almoxarifado_necessidade_compra_historico_status_anterior_check
        ");



        DB::statement("
            ALTER TABLE almoxarifado_necessidade_compra_historicos
            DROP CONSTRAINT IF EXISTS
            almoxarifado_necessidade_compra_historico_status_novo_check
        ");




        DB::statement("
            ALTER TABLE almoxarifado_necessidade_compra_historicos
            ADD CONSTRAINT
            almoxarifado_necessidade_compra_historico_status_anterior_check
            CHECK (
                status_anterior IS NULL
                OR status_anterior IN (
                    'PENDENTE',
                    'ANALISADA',
                    'GERADA',
                    'IGNORADA'
                )
            )
        ");




        DB::statement("
            ALTER TABLE almoxarifado_necessidade_compra_historicos
            ADD CONSTRAINT
            almoxarifado_necessidade_compra_historico_status_novo_check
            CHECK (
                status_novo IN (
                    'PENDENTE',
                    'ANALISADA',
                    'GERADA',
                    'IGNORADA'
                )
            )
        ");

    }



    public function down(): void
    {

        DB::statement("
            ALTER TABLE almoxarifado_necessidade_compra_historicos
            DROP CONSTRAINT IF EXISTS
            almoxarifado_necessidade_compra_historico_status_anterior_check
        ");



        DB::statement("
            ALTER TABLE almoxarifado_necessidade_compra_historicos
            DROP CONSTRAINT IF EXISTS
            almoxarifado_necessidade_compra_historico_status_novo_check
        ");

    }

};