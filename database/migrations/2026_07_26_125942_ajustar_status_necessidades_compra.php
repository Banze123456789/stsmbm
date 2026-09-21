<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;


return new class extends Migration
{


    public function up(): void
    {


        /*
        |--------------------------------------------------------------------------
        | Remove constraint antiga
        |--------------------------------------------------------------------------
        */


        DB::statement(
            '
            ALTER TABLE almoxarifado_necessidades_compra
            DROP CONSTRAINT IF EXISTS almoxarifado_necessidades_compra_status_check
            '
        );




        /*
        |--------------------------------------------------------------------------
        | Cria nova regra de status
        |--------------------------------------------------------------------------
        */


        DB::statement(
            "
            ALTER TABLE almoxarifado_necessidades_compra
            ADD CONSTRAINT almoxarifado_necessidades_compra_status_check
            CHECK (
                status IN (
                    'PENDENTE',
                    'ANALISADA',
                    'GERADA',
                    'IGNORADA'
                )
            )
            "
        );


    }





    public function down(): void
    {


        DB::statement(
            '
            ALTER TABLE almoxarifado_necessidades_compra
            DROP CONSTRAINT IF EXISTS almoxarifado_necessidades_compra_status_check
            '
        );



        DB::statement(
            "
            ALTER TABLE almoxarifado_necessidades_compra
            ADD CONSTRAINT almoxarifado_necessidades_compra_status_check
            CHECK (
                status IN (
                    'Pendente',
                    'Em análise',
                    'Aprovada',
                    'Comprada',
                    'Cancelada'
                )
            )
            "
        );


    }


};