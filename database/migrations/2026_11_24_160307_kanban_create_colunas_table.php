
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kanban_colunas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('quadro_id')
                ->constrained('kanban_quadros')
                ->cascadeOnDelete();

            $table->string('nome', 100);

            // Identificação visual
            $table->string('cor', 20)->default('#64748B');

            // Ordenação das colunas no quadro
            $table->integer('ordem')->default(0);

            // Identifica a coluna que representa a conclusão
            $table->boolean('concluida')->default(false);

            $table->boolean('ativo')->default(true);

            $table->timestamps();

            $table->index('quadro_id');
            $table->index('ordem');
            $table->index('ativo');

            $table->unique(
                ['quadro_id', 'nome'],
                'kanban_coluna_quadro_nome_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kanban_colunas');
    }
};
