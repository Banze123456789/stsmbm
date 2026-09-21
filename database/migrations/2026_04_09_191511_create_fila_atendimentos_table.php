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
       Schema::create('painel_fila_atendimentos', function (Blueprint $table) {
        $table->id();
        $table->string('paciente')->constrained('pacientes');
        $table->integer('idunidade');
        $table->foreignId('painel_setoresespecialidades_id')->constrained()->cascadeOnDelete();        
        $table->foreignId('painel_fila_id')->constrained()->cascadeOnDelete();
        $table->foreignId('painel_guiche_id')->nullable()->constrained()->nullOnDelete();
        $table->foreignId('painel_status_id')->constrained('painel_status_atendimentos');
        $table->index(['idunidade', 'painel_setoresespecialidades_id', 'painel_status_id']);
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('painel_fila_atendimentos');
    }
};
