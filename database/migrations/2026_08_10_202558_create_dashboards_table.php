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
        Schema::create('dashboards', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Módulo
            |--------------------------------------------------------------------------
            |
            | Identifica a qual módulo essa visão pertence.
            |
            | Exemplos:
            | painel
            | almoxarifado
            | transportes
            |
            */
            $table->string('modulo', 100);

            /*
            |--------------------------------------------------------------------------
            | Nome da visão
            |--------------------------------------------------------------------------
            */
            $table->string('nome', 150);

            /*
            |--------------------------------------------------------------------------
            | Chave interna
            |--------------------------------------------------------------------------
            |
            | Identificação utilizada pelo Laravel para saber
            | qual visão deve ser carregada.
            |
            */
            $table->string('chave', 100)->unique();

            /*
            |--------------------------------------------------------------------------
            | Descrição
            |--------------------------------------------------------------------------
            */
            $table->string('descricao', 255)->nullable();

            /*
            |--------------------------------------------------------------------------
            | Ícone
            |--------------------------------------------------------------------------
            |
            | Exemplo:
            | fas fa-tv
            |
            */
            $table->string('icone', 100)->nullable();

            /*
            |--------------------------------------------------------------------------
            | Ordem
            |--------------------------------------------------------------------------
            */
            $table->integer('ordem')->default(0);

            /*
            |--------------------------------------------------------------------------
            | Ativo
            |--------------------------------------------------------------------------
            */
            $table->boolean('ativo')->default(true);

            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | Índices
            |--------------------------------------------------------------------------
            */
            $table->index('modulo');
            $table->index(['modulo', 'ativo']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dashboards');
    }
};