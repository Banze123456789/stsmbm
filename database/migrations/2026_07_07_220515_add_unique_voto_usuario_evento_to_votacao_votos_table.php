<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('votacao_votos', function (Blueprint $table) {

            $table->unique(
                [
                    'evento_id',
                    'usuario_id'
                ],
                'voto_unico_usuario_evento'
            );

        });
    }

    /**
     * Reverse the migrations.
     */
     public function down()
    {
        Schema::table('votacao_votos', function (Blueprint $table) {

            $table->dropUnique(
                'voto_unico_usuario_evento'
            );

        });
    }
};
