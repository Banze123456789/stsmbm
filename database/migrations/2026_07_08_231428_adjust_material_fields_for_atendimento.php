<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {

        Schema::table('material_atendimentos', function (Blueprint $table) {

            $table->string('patrimonio',100)
                ->nullable()
                ->after('usuarios_id');

            $table->string('numero_serie',100)
                ->nullable()
                ->after('patrimonio');

        });



        Schema::table('material_materiais', function (Blueprint $table) {

            $table->dropColumn([
                'patrimonio',
                'numero_serie'
            ]);

        });

    }



    public function down(): void
    {

        Schema::table('material_atendimentos', function (Blueprint $table) {

            $table->dropColumn([
                'patrimonio',
                'numero_serie'
            ]);

        });



        Schema::table('material_materiais', function (Blueprint $table) {

            $table->string('patrimonio',100)
                ->nullable();

            $table->string('numero_serie',100)
                ->nullable();

        });

    }

};