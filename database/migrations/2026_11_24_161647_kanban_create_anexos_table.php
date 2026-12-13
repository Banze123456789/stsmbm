
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kanban_anexos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('cartao_id')
                ->constrained('kanban_cartoes')
                ->cascadeOnDelete();

            $table->foreignId('usuario_id')
                ->constrained('usuarios')
                ->restrictOnDelete();

            // Identificação do arquivo
            $table->string('nome_original', 255);
            $table->string('nome_arquivo', 255);
            $table->string('caminho', 500);

            // Informações técnicas
            $table->string('mime_type', 150)->nullable();
            $table->unsignedBigInteger('tamanho')->default(0);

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
        Schema::dropIfExists('kanban_anexos');
    }
};
