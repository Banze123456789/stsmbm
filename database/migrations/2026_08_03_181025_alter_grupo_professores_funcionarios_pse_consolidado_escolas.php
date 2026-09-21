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

        $table->renameColumn(
            'grupo_professores',
            'grupo_professores_funcionarios'
        );

        $table->dropColumn(
            'grupo_funcionarios'
        );

    });
}


public function down(): void
{
    Schema::table('pse_consolidado_escolas', function (Blueprint $table) {

        $table->renameColumn(
            'grupo_professores_funcionarios',
            'grupo_professores'
        );

        $table->integer('grupo_funcionarios')
            ->nullable();

    });
}
};
