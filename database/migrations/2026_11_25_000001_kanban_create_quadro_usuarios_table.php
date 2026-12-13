<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kanban_quadro_usuarios', function (Blueprint $table) {
            $table->id();

            $table->foreignId('quadro_id')
                ->constrained('kanban_quadros')
                ->cascadeOnDelete();

            $table->foreignId('usuario_id')
                ->constrained('usuarios')
                ->restrictOnDelete();

            $table->boolean('visualizar')->default(false);
            $table->boolean('gerenciar')->default(false);
            $table->boolean('ativo')->default(true);

            $table->foreignId('concedido_por')
                ->nullable()
                ->constrained('usuarios')
                ->nullOnDelete();

            $table->foreignId('alterado_por')
                ->nullable()
                ->constrained('usuarios')
                ->nullOnDelete();

            $table->timestamps();

            $table->unique(['quadro_id', 'usuario_id']);
            $table->index(['usuario_id', 'ativo']);
            $table->index(['quadro_id', 'ativo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kanban_quadro_usuarios');
    }
};
