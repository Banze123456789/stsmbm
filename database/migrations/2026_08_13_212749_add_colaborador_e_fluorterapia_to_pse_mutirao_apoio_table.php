<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{

    public function up(): void
    {

        Schema::table('pse_mutirao_apoio', function (Blueprint $table) {


            $table->integer('idcolaborador')
                ->nullable()
                ->after('idunidade');


            $table->integer('alunos_fluorterapia_gel')
                ->default(0)
                ->after('alunos_escovacao_supervisionada');


        });

    }



    public function down(): void
    {

        Schema::table('pse_mutirao_apoio', function (Blueprint $table) {


            $table->dropColumn([
                'idcolaborador',
                'alunos_fluorterapia_gel'
            ]);


        });

    }

};