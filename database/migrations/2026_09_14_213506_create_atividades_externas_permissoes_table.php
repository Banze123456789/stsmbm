<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Cria a tabela de permissões do Administrador
     * do Relatório Master de Atividades Externas.
     */
    public function up(): void
    {
        Schema::create('atividades_externas_permissoes', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('idusuario');

            $table->boolean('ativo')->default(true);

            $table->timestamps();

            $table->foreign('idusuario')
                ->references('id')
                ->on('usuarios')
                ->restrictOnDelete();

            $table->unique('idusuario');
        });
    }

    /**
     * Remove a tabela de permissões.
     */
    public function down(): void
    {
        Schema::dropIfExists('atividades_externas_permissoes');
    }
};