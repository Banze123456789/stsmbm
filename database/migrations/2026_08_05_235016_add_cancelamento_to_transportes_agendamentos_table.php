<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {

        Schema::table(
            'transportes_agendamentos',
            function (Blueprint $table) {


                $table->string('status')
                    ->default('AGENDADO')
                    ->after('ativo');


                $table->text('motivo_cancelamento')
                    ->nullable()
                    ->after('status');


                $table->integer('cancelado_por')
                    ->nullable()
                    ->after('motivo_cancelamento');


                $table->timestamp('cancelado_em')
                    ->nullable()
                    ->after('cancelado_por');


            }
        );

    }



    public function down(): void
    {

        Schema::table(
            'transportes_agendamentos',
            function (Blueprint $table) {


                $table->dropColumn([
                    'status',
                    'motivo_cancelamento',
                    'cancelado_por',
                    'cancelado_em'
                ]);


            }
        );

    }

};