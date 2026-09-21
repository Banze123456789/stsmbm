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
       Schema::create('painel_filas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('painel_setoresespecialidades_id')->constrained()->cascadeOnDelete();
            // $table->foreignId('setoresespecialidade_id')->constrained('setoresespecialidade')->cascadeOnDelete();  
            $table->string('nome');
            $table->integer('prioridade')->default(0);
            $table->timestamps();
       });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
       Schema::dropIfExists('painel_filas');
    }
};
