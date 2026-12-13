
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kanban_checklists', function (Blueprint $table) {
            $table->id();

            $table->foreignId('cartao_id')
                ->constrained('kanban_cartoes')
                ->cascadeOnDelete();

            $table->string('titulo', 150);

            $table->integer('ordem')->default(0);

            $table->foreignId('criado_por')
                ->constrained('usuarios')
                ->restrictOnDelete();

            $table->timestamps();

            $table->index('cartao_id');
            $table->index('ordem');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kanban_checklists');
    }
};
