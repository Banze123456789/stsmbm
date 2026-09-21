<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{

    public function up(): void
    {

        Schema::table('equipamento_movimentacoes', function (Blueprint $table) {


            $table->foreignId('equipamento_empresa_id')
                ->nullable()
                ->after('equipamento_status_id')
                ->constrained('equipamento_empresas')
                ->nullOnDelete();


        });

    }





    public function down(): void
    {

        Schema::table('equipamento_movimentacoes', function (Blueprint $table) {


            $table->dropForeign([
                'equipamento_empresa_id'
            ]);


            $table->dropColumn(
                'equipamento_empresa_id'
            );


        });

    }

};