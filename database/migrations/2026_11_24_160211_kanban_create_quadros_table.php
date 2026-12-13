
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kanban_quadros', function (Blueprint $table) {
            $table->id();

            // Equipe proprietária: permite quadro institucional sem equipe.
            $table->foreignId('equipe_id')
                ->nullable()
                ->constrained('kanban_equipes')
                ->nullOnDelete();

            $table->string('nome', 150);
            $table->text('descricao')->nullable();

            // Identificação visual
            $table->string('cor', 20)->default('#3B82F6');

            // Organização
            $table->integer('ordem')->default(0);

            $table->boolean('ativo')->default(true);

            // Auditoria
            $table->foreignId('criado_por')
                ->constrained('usuarios')
                ->restrictOnDelete();

            $table->foreignId('alterado_por')
                ->nullable()
                ->constrained('usuarios')
                ->nullOnDelete();

            $table->timestamps();

            $table->index('equipe_id');
            $table->index('ativo');
            $table->index('ordem');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kanban_quadros');
    }
};
