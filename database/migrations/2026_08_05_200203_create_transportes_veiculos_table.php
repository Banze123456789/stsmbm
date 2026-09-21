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
        Schema::create('transportes_veiculos', function (Blueprint $table) {

            $table->id();

            $table->string('descricao', 100);
            $table->string('modelo', 100);
            $table->string('placa', 10)->unique();

            $table->unsignedSmallInteger('capacidade');

            $table->text('observacao')->nullable();

            $table->boolean('ativo')->default(true);

            $table->timestamps();

            $table->index('descricao');
            $table->index('ativo');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transportes_veiculos');
    }
};