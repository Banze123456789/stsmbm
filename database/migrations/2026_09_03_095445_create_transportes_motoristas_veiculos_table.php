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
        Schema::create('transportes_motoristas_veiculos', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Motorista
            |--------------------------------------------------------------------------
            */

            $table->foreignId('motorista_id')
                ->constrained('transportes_motoristas')
                ->restrictOnDelete();

            /*
            |--------------------------------------------------------------------------
            | Veículo
            |--------------------------------------------------------------------------
            */

            $table->foreignId('veiculo_id')
                ->constrained('transportes_veiculos')
                ->restrictOnDelete();

            /*
            |--------------------------------------------------------------------------
            | Vigência do vínculo
            |--------------------------------------------------------------------------
            */

            $table->date('data_inicio');

            $table->date('data_fim')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Controle
            |--------------------------------------------------------------------------
            */

            $table->boolean('ativo')->default(true);

            $table->text('observacao')->nullable();

            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | Índices
            |--------------------------------------------------------------------------
            */

            $table->index('motorista_id');
            $table->index('veiculo_id');
            $table->index('data_inicio');
            $table->index('data_fim');
            $table->index('ativo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transportes_motoristas_veiculos');
    }
};