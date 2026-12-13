
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deslocamento_historicos', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('deslocamento_id');
            $table->unsignedBigInteger('usuario_id');

            $table->string('acao', 50);
            $table->text('descricao')->nullable();

            // Informações adicionais da movimentação
            $table->json('dados')->nullable();

            $table->timestamp('created_at')->useCurrent();

            $table->index('deslocamento_id');
            $table->index('usuario_id');
            $table->index('acao');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deslocamento_historicos');
    }
};
