
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kanban_cartao_responsaveis', function (Blueprint $table) {
            $table->id();

            $table->foreignId('cartao_id')
                ->constrained('kanban_cartoes')
                ->cascadeOnDelete();

            $table->foreignId('usuario_id')
                ->constrained('usuarios')
                ->restrictOnDelete();

            $table->foreignId('atribuido_por')
                ->nullable()
                ->constrained('usuarios')
                ->nullOnDelete();

            $table->timestamps();

            $table->unique(
                ['cartao_id', 'usuario_id'],
                'kanban_cartao_responsavel_unique'
            );

            $table->index('usuario_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kanban_cartao_responsaveis');
    }
};
