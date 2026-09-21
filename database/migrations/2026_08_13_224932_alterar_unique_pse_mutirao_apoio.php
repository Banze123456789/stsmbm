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
        Schema::table('pse_mutirao_apoio', function (Blueprint $table) {

            $table->dropUnique(
                'pse_mutirao_apoio_ano_mes_idunidade_unique'
            );


            $table->unique(
                [
                    'ano',
                    'mes',
                    'idunidade',
                    'idcolaborador'
                ],
                'pse_mutirao_apoio_ano_mes_unidade_dentista_unique'
            );

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
