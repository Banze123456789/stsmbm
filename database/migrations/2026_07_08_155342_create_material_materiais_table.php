<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('material_materiais', function (Blueprint $table) {

            $table->id();

            $table->string('patrimonio')->nullable();

            $table->string('numero_serie')->nullable();

            $table->foreignId('material_categorias_id')
                ->constrained('material_categorias');

            $table->string('descricao');

            $table->string('marca')->nullable();

            $table->string('modelo')->nullable();

            $table->text('observacao')->nullable();

            $table->string('foto')->nullable();

            $table->boolean('ativo')->default(true);

            $table->foreignId('created_by')->nullable()->constrained('usuarios');

            $table->foreignId('updated_by')->nullable()->constrained('usuarios');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('material_materiais');
    }
};