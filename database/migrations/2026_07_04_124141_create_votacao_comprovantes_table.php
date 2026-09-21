<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
     public function up()
    {
        Schema::create('votacao_comprovantes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('voto_id')
                ->constrained('votacao_votos')
                ->onDelete('cascade');

            $table->string('codigo', 40)->unique();

            $table->string('cpf', 20);

            $table->string('email')->nullable();

            $table->timestamp('data_emissao');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('votacao_comprovantes');
    }
};
