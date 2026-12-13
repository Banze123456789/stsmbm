
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kanban_equipes', function (Blueprint $table) {
            $table->id();

            $table->string('nome', 150);
            $table->string('descricao', 500)->nullable();

            $table->boolean('ativo')->default(true);

            $table->foreignId('criado_por')
                ->constrained('usuarios')
                ->restrictOnDelete();

            $table->foreignId('alterado_por')
                ->nullable()
                ->constrained('usuarios')
                ->nullOnDelete();

            $table->timestamps();

            $table->index('ativo');
            $table->index('nome');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kanban_equipes');
    }
};
