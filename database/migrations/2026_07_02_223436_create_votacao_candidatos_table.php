<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('votacao_candidatos', function (Blueprint $table) {

            $table->id();

            $table->foreignId('evento_id')
                ->constrained('votacao_eventos')
                ->cascadeOnDelete();

            $table->foreignId('usuario_id')
                ->constrained('usuarios')
                ->cascadeOnDelete();

            $table->boolean('ativo')->default(true);

            $table->timestamps();

            $table->unique([
                'evento_id',
                'usuario_id'
            ]);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('votacao_candidatos');
    }
};