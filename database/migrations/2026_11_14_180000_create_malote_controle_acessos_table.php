<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('malote_controle_acessos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->unique()->constrained('usuarios')->cascadeOnDelete();
            $table->boolean('acesso_administrativo')->default(false);
            $table->boolean('acesso_transporte_fisico')->default(false);
            $table->foreignId('concedido_por')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->foreignId('alterado_por')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('malote_controle_acessos');
    }
};
