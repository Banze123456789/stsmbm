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
       Schema::create('equipamento_fotos', function (Blueprint $table) {

            $table->id();

            $table->foreignId('equipamento_atendimentos_id')
                ->constrained('equipamento_atendimentos')
                ->cascadeOnDelete();

            $table->string('arquivo');

            $table->boolean('ativo')
                ->default(true);

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('usuarios');

            $table->timestamps();

        });
            }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipamento_fotos');
    }
};
