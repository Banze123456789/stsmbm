<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('almoxarifado_materiais', function (Blueprint $table) {

            $table->id();

            $table->foreignId('tipo_id')
                ->constrained('almoxarifado_tipos');

            $table->string('codigo',50)->nullable();

            $table->string('nome',200);

            $table->string('marca',100)->nullable();

            $table->string('modelo',150)->nullable();

            $table->string('part_number',150)->nullable();

            $table->string('unidade_medida',20)->default('UN');

            $table->integer('estoque_minimo')->default(0);

            $table->integer('estoque_maximo')->nullable();

            $table->text('descricao')->nullable();

            $table->boolean('controla_estoque')->default(true);

            $table->boolean('ativo')->default(true);

            $table->timestamps();

            $table->softDeletes();

            $table->index('nome');

            $table->index('marca');

            $table->index('modelo');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('almoxarifado_materiais');
    }
};