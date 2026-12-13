<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('malote_configuracoes_bloqueio_nao_conformidades', function (Blueprint $table) {
            $table->id();
            $table->boolean('ativo')->default(false);
            $table->unsignedSmallInteger('prazo_dias')->default(5);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('malote_configuracoes_bloqueio_nao_conformidades');
    }
};
