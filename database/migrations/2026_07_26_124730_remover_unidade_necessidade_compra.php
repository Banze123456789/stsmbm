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
            'almoxarifado_necessidades_compra',
            function (Blueprint $table) {


                $table->dropForeign([
                    'idunidade'
                ]);


                $table->dropIndex([
                    'idunidade'
                ]);


                $table->dropColumn(
                    'idunidade'
                );


            }
        );

    }



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

        Schema::table(
            'almoxarifado_necessidades_compra',
            function (Blueprint $table) {


                $table->foreignId('idunidade')
                    ->after('material_id')
                    ->constrained(
                        'unidades',
                        'idunidade'
                    );


                $table->index(
                    'idunidade'
                );


            }
        );

    }

};