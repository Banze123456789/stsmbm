
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kanban_equipe_usuarios', function (Blueprint $table) {
            $table->id();

            $table->foreignId('equipe_id')
                ->constrained('kanban_equipes')
                ->cascadeOnDelete();

            $table->foreignId('usuario_id')
                ->constrained('usuarios')
                ->restrictOnDelete();

            $table->string('perfil', 30)->default('membro');

            $table->boolean('ativo')->default(true);

            $table->foreignId('adicionado_por')
                ->nullable()
                ->constrained('usuarios')
                ->nullOnDelete();

            $table->timestamps();

            // Impede duplicidade do mesmo usuário na mesma equipe.
            $table->unique(
                ['equipe_id', 'usuario_id'],
                'kanban_equipe_usuario_unique'
            );

            $table->index('usuario_id');
            $table->index('ativo');
            $table->index('perfil');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kanban_equipe_usuarios');
    }
};
