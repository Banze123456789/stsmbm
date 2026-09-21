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
    Schema::table('pse_consolidado_escolas', function (Blueprint $table) {

        $table->integer('escovacao_supervisionada')
            ->nullable()
            ->after('grupo_alunos');


        $table->integer('aplicacao_fluor_gel')
            ->nullable()
            ->after('escovacao_supervisionada');

    });
}


public function down(): void
{
    Schema::table('pse_consolidado_escolas', function (Blueprint $table) {

        $table->dropColumn([
            'escovacao_supervisionada',
            'aplicacao_fluor_gel'
        ]);

    });
}
};
