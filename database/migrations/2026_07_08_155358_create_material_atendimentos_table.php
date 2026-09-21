<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('material_atendimentos', function (Blueprint $table) {

            $table->id();

            $table->foreignId('material_materiais_id')
                ->constrained('material_materiais')
                ->cascadeOnDelete();

            $table->foreignId('unidade_origem_id')
                ->references('idunidade')
                ->on('unidades');

            $table->foreignId('unidade_destino_id')
                ->nullable()
                ->references('idunidade')
                ->on('unidades');

            $table->foreignId('material_empresas_id')
                ->nullable()
                ->constrained('material_empresas');

            $table->foreignId('usuarios_id')
                ->constrained('usuarios');

            $table->dateTime('data_entrada');

            $table->dateTime('data_finalizacao')->nullable();

            $table->text('problema');

            $table->text('solucao')->nullable();

            $table->text('observacao')->nullable();

            $table->boolean('ativo')->default(true);

            $table->foreignId('created_by')->nullable()->constrained('usuarios');

            $table->foreignId('updated_by')->nullable()->constrained('usuarios');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('material_atendimentos');
    }
};