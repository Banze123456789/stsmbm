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
        Schema::create('painel_fila_status_atendimento', function (Blueprint $table) {
            $table->id(); // id chave primária (bigIncrements/int8)
            
            // Campos int8 (bigInteger) para chaves estrangeiras
            $table->foreignId('painel_fila_atendimentos_id');
            $table->foreignId('painel_status_atendimento_id');
            
            $table->timestamp('chamado_em')->nullable();
            $table->timestamp('fim_atendimento')->nullable();
            $table->boolean('ativo')->default(true);
            
            $table->timestamps(); // Cria created_at e updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('painel_fila_status_atendimento');
    }
};  