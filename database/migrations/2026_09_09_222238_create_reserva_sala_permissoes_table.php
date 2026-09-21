<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Executa a migration.
     */
    public function up(): void
    {
        Schema::create('reserva_sala_permissoes', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('idusuario');

            $table->boolean('ativo')->default(true);

            $table->timestamps();

            $table->unique('idusuario');

            $table->foreign('idusuario')
                ->references('id')
                ->on('usuarios')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverte a migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('reserva_sala_permissoes');
    }
};