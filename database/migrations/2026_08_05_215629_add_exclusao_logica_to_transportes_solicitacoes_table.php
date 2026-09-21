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
    Schema::table('transportes_solicitacoes', function (Blueprint $table) {

        $table->boolean('excluido')
            ->default(false);

        $table->integer('id_usuario_exclusao')
            ->nullable();

        $table->timestamp('data_exclusao')
            ->nullable();

    });
}


public function down()
{
    Schema::table('transportes_solicitacoes', function (Blueprint $table) {

        $table->dropColumn([
            'excluido',
            'id_usuario_exclusao',
            'data_exclusao'
        ]);

    });
}
};
