
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kanban_checklist_itens', function (Blueprint $table) {
            $table->id();

            $table->foreignId('checklist_id')
                ->constrained('kanban_checklists')
                ->cascadeOnDelete();

            $table->string('descricao', 500);

            $table->integer('ordem')->default(0);

            $table->boolean('concluido')->default(false);

            // Usuário que concluiu o item
            $table->foreignId('concluido_por')
                ->nullable()
                ->constrained('usuarios')
                ->nullOnDelete();

            $table->timestamp('concluido_em')->nullable();

            // Usuário que cadastrou o item
            $table->foreignId('criado_por')
                ->constrained('usuarios')
                ->restrictOnDelete();

            $table->timestamps();

            $table->index('checklist_id');
            $table->index('concluido');
            $table->index('ordem');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kanban_checklist_itens');
    }
};
