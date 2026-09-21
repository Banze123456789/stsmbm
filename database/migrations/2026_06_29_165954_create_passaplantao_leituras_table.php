<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('passaplantao_leituras', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('passaplantao_id');
            $table->unsignedBigInteger('usuario_id');

            $table->timestamp('lido_em')->nullable();

            $table->timestamps();

            $table->unique(['passaplantao_id', 'usuario_id']);

            // (opcional) foreign keys se quiser integridade
            $table->foreign('passaplantao_id')
                ->references('id')
                ->on('passaplantao')
                ->onDelete('cascade');

            $table->foreign('usuario_id')
                ->references('id')
                ->on('usuarios')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('passaplantao_leituras');
    }
};