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
        Schema::table('painel_fila_atendimentos', function (Blueprint $table) {
            $table->dropColumn(['chamado_em', 'inicio_atendimento', 'fim_atendimento']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('painel_fila_atendimentos', function (Blueprint $table) {
            $table->timestamp('chamado_em')->nullable();
            $table->timestamp('inicio_atendimento')->nullable();
            $table->timestamp('fim_atendimento')->nullable();
        });
    }
};  