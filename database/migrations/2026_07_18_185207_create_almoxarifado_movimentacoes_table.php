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
        Schema::create('almoxarifado_movimentacoes', function (Blueprint $table) {

            $table->id();

            $table->foreignId('lote_id')
                ->constrained('almoxarifado_lotes');

            $table->unsignedBigInteger('usuario_id');

            $table->unsignedBigInteger('idunidade')->nullable();

            $table->enum('tipo', [
                'ENTRADA',
                'SAIDA',
                'ESTORNO',
                'AJUSTE'
            ]);

            $table->integer('quantidade');

            $table->integer('saldo_anterior');

            $table->integer('saldo_posterior');

            $table->string('origem',50)->nullable();

            $table->unsignedBigInteger('origem_id')->nullable();

            $table->text('observacao')->nullable();

            $table->timestamps();

            $table->index('lote_id');

            $table->index('usuario_id');

            $table->index('idunidade');

            $table->index('tipo');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('almoxarifado_movimentacoes');
    }
};