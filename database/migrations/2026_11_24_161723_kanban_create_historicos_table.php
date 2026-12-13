
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kanban_historicos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('cartao_id')
                ->constrained('kanban_cartoes')
                ->cascadeOnDelete();

            $table->foreignId('usuario_id')
                ->constrained('usuarios')
                ->restrictOnDelete();

            // Identificação da ação realizada
            $table->string('acao', 60);

            // Descrição detalhada da ocorrência
            $table->text('descricao')->nullable();

            // Dados anteriores e posteriores à alteração
            $table->jsonb('dados_anteriores')->nullable();
            $table->jsonb('dados_novos')->nullable();

            $table->timestamps();

            $table->index('cartao_id');
            $table->index('usuario_id');
            $table->index('acao');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kanban_historicos');
    }
};
