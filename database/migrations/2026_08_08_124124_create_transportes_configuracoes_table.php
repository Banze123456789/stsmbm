<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('transportes_configuracoes', function (Blueprint $table) {

            $table->id();

            $table->string('chave')
                ->unique();

            $table->string('valor');

            $table->string('descricao')
                ->nullable();

            $table->boolean('ativo')
                ->default(true);

            $table->timestamps();

        });
    }


    public function down()
    {
        Schema::dropIfExists('transportes_configuracoes');
    }
};