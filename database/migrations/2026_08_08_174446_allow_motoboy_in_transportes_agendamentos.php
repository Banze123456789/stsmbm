<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Remover constraints NOT NULL
        |--------------------------------------------------------------------------
        */

        DB::statement('
            ALTER TABLE transportes_agendamentos
            DROP CONSTRAINT IF EXISTS transportes_agendamentos_veiculo_id_not_null
        ');

        DB::statement('
            ALTER TABLE transportes_agendamentos
            DROP CONSTRAINT IF EXISTS transportes_agendamentos_motorista_id_not_null
        ');


        /*
        |--------------------------------------------------------------------------
        | Permitir NULL para veículo e motorista
        |--------------------------------------------------------------------------
        |
        | Passageiro:
        |   veículo + motorista
        |
        | Motoboy:
        |   motoboy
        |
        */

        DB::statement('
            ALTER TABLE transportes_agendamentos
            ALTER COLUMN veiculo_id DROP NOT NULL
        ');

        DB::statement('
            ALTER TABLE transportes_agendamentos
            ALTER COLUMN motorista_id DROP NOT NULL
        ');
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Restaurar NOT NULL
        |--------------------------------------------------------------------------
        */

        DB::statement('
            ALTER TABLE transportes_agendamentos
            ALTER COLUMN veiculo_id SET NOT NULL
        ');

        DB::statement('
            ALTER TABLE transportes_agendamentos
            ALTER COLUMN motorista_id SET NOT NULL
        ');


        /*
        |--------------------------------------------------------------------------
        | Restaurar constraints
        |--------------------------------------------------------------------------
        */

        DB::statement('
            ALTER TABLE transportes_agendamentos
            ADD CONSTRAINT transportes_agendamentos_veiculo_id_not_null
            CHECK (veiculo_id IS NOT NULL)
        ');

        DB::statement('
            ALTER TABLE transportes_agendamentos
            ADD CONSTRAINT transportes_agendamentos_motorista_id_not_null
            CHECK (motorista_id IS NOT NULL)
        ');
    }
};