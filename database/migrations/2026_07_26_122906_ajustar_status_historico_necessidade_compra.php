<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;


return new class extends Migration
{


    /**
     * Run the migrations.
     */
    public function up(): void
    {


        /*
        |--------------------------------------------------------------------------
        | Limpa histórico antigo
        |--------------------------------------------------------------------------
        |
        | Ambiente de teste.
        | Produção sem registros.
        |
        */

        DB::table(
            'almoxarifado_necessidade_compra_historicos'
        )
        ->delete();






        /*
        |--------------------------------------------------------------------------
        | Remove constraints antigas de status
        |--------------------------------------------------------------------------
        */


        DB::statement("
            ALTER TABLE almoxarifado_necessidade_compra_historicos
            DROP CONSTRAINT IF EXISTS
            almoxarifado_necessidade_compra_historicos_status_anterior_check
        ");




        DB::statement("
            ALTER TABLE almoxarifado_necessidade_compra_historicos
            DROP CONSTRAINT IF EXISTS
            almoxarifado_necessidade_compra_historicos_status_novo_check
        ");






        /*
        |--------------------------------------------------------------------------
        | Novo fluxo de status
        |--------------------------------------------------------------------------
        |
        | PENDENTE
        | ANALISADA
        | GERADA
        | IGNORADA
        |
        */



        DB::statement("
            ALTER TABLE almoxarifado_necessidade_compra_historicos
            ADD CONSTRAINT status_anterior_necessidade_check
            CHECK (

                status_anterior IS NULL

                OR

                status_anterior IN (

                    'PENDENTE',

                    'ANALISADA',

                    'GERADA',

                    'IGNORADA'

                )

            )
        ");






        DB::statement("
            ALTER TABLE almoxarifado_necessidade_compra_historicos
            ADD CONSTRAINT status_novo_necessidade_check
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





    /**
     * Reverse the migrations.
     */
    public function down(): void
    {


        DB::statement("
            ALTER TABLE almoxarifado_necessidade_compra_historicos
            DROP CONSTRAINT IF EXISTS status_anterior_necessidade_check
        ");




        DB::statement("
            ALTER TABLE almoxarifado_necessidade_compra_historicos
            DROP CONSTRAINT IF EXISTS status_novo_necessidade_check
        ");



    }


};