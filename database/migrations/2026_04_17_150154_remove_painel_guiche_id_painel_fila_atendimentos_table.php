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
        Schema::table('painel_fila_atendimentos', function (Blueprint $table) {
            $table->dropColumn('painel_guiche_id');
        });
    }

    public function down()
    {
        Schema::table('painel_fila_atendimentos', function (Blueprint $table) {
            // Ajuste o tipo do campo de acordo com o original (ex: unsignedBigInteger)
            $table->unsignedBigInteger('painel_guiche_id')->nullable();
        });
    }
};
  