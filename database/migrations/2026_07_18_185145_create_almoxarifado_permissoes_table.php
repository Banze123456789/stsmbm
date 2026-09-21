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
        Schema::create('almoxarifado_permissoes', function (Blueprint $table) {

            $table->id();

            $table->unsignedBigInteger('usuario_id');

            $table->boolean('acesso')->default(true);

            $table->boolean('solicitar')->default(false);

            $table->boolean('aprovar')->default(false);

            $table->boolean('expedir')->default(false);

            $table->boolean('entrada_estoque')->default(false);

            $table->boolean('movimentar_estoque')->default(false);

            $table->boolean('relatorios')->default(false);

            $table->boolean('administrador')->default(false);

            $table->timestamps();

            $table->unique('usuario_id');

            $table->foreign('usuario_id')
                ->references('id')
                ->on('usuarios')
                ->cascadeOnDelete();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('almoxarifado_permissoes');
    }
};