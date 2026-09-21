<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('material_movimentacoes', function (Blueprint $table) {

            $table->id();

            $table->foreignId('material_atendimentos_id')
                ->constrained('material_atendimentos')
                ->cascadeOnDelete();

            $table->foreignId('material_status_id')
                ->constrained('material_status');

            $table->foreignId('usuarios_id')
                ->constrained('usuarios');

            $table->text('observacao')->nullable();

            $table->string('foto')->nullable();

            $table->dateTime('data_movimentacao');

            $table->boolean('ativo')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('material_movimentacoes');
    }
};