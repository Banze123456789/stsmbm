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
        Schema::table(
            'almoxarifado_solicitacao_compra_itens',
            function (Blueprint $table) {

                $table->string('origem',20)
                    ->default('HISTORICO')
                    ->after('alteracao_manual');

            }
        );
    }


    public function down(): void
    {
        Schema::table(
            'almoxarifado_solicitacao_compra_itens',
            function (Blueprint $table) {

                $table->dropColumn('origem');

            }
        );
    }
};
