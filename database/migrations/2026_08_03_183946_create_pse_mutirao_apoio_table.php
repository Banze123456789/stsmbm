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
      Schema::create('pse_mutirao_apoio', function (Blueprint $table) {

    $table->id();

    $table->integer('ano');

    $table->integer('mes');


    $table->integer('idunidade');


    $table->string('dentista');


    $table->integer('quantidade_horas_mutirao')
        ->nullable();


    $table->integer('alunos_escovacao_supervisionada')
        ->nullable();


    $table->unsignedBigInteger('usuario_id')
        ->nullable();


    $table->timestamps();


    $table->unique([
        'ano',
        'mes',
        'idunidade'
    ]);

});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pse_mutirao_apoio');
    }
};
