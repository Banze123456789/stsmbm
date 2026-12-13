
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kanban_comentarios', function (Blueprint $table) {
            $table->id();

            $table->foreignId('cartao_id')
                ->constrained('kanban_cartoes')
                ->cascadeOnDelete();

            $table->foreignId('usuario_id')
                ->constrained('usuarios')
                ->restrictOnDelete();

            $table->text('comentario');

            // Identifica se o comentário foi editado
            $table->timestamp('editado_em')->nullable();

            // Exclusão lógica
            $table->softDeletes();

            $table->timestamps();

            $table->index('cartao_id');
            $table->index('usuario_id');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kanban_comentarios');
    }
};
