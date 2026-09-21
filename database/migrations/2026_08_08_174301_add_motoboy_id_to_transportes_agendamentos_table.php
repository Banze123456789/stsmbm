<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('transportes_agendamentos', function (Blueprint $table) {

            /*
             * Motoboy utilizado no agendamento.
             */
            $table->foreignId('motoboy_id')
                ->nullable()
                ->after('motorista_id')
                ->constrained('transportes_motoristas')
                ->restrictOnDelete();


            /*
             * Para agendamentos de Motoboy,
             * veículo e motorista não são necessários.
             */
            $table->unsignedBigInteger('veiculo_id')
                ->nullable()
                ->change();

            $table->unsignedBigInteger('motorista_id')
                ->nullable()
                ->change();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transportes_agendamentos', function (Blueprint $table) {

            $table->dropForeign([
                'motoboy_id'
            ]);

            $table->dropColumn('motoboy_id');


            /*
             * Retorna os campos para NOT NULL.
             *
             * Atenção: o rollback só deve ser executado
             * se não houver registros com NULL nesses campos.
             */
            $table->unsignedBigInteger('veiculo_id')
                ->nullable(false)
                ->change();

            $table->unsignedBigInteger('motorista_id')
                ->nullable(false)
                ->change();
        });
    }
};