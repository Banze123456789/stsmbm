
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | CATEGORIAS DOS ITENS
        |--------------------------------------------------------------------------
        */

        Schema::create('malote_categorias_itens', function (Blueprint $table) {
            $table->id();

            $table->string('nome', 150)->unique();

            $table->boolean('ativo')->default(true);

            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | ITENS DE MALOTE E PROTOCOLO
        |--------------------------------------------------------------------------
        */

        Schema::create('malote_tipos_itens', function (Blueprint $table) {
            $table->id();

            $table->foreignId('categoria_id')
                ->constrained('malote_categorias_itens')
                ->restrictOnDelete();

            $table->string('descricao', 255);

            $table->string('tipo', 30);

            $table->text('observacao')->nullable();

            $table->boolean('ativo')->default(true);

            $table->timestamps();

            $table->index('categoria_id');
            $table->index('tipo');
            $table->index('ativo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('malote_tipos_itens');

        Schema::dropIfExists('malote_categorias_itens');
    }
};
