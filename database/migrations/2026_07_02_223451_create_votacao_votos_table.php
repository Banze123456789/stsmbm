<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('votacao_votos', function (Blueprint $table) {

            $table->id();

            // Evento
            $table->foreignId('evento_id')
                ->constrained('votacao_eventos')
                ->cascadeOnDelete();

            // Candidato escolhido
            $table->foreignId('candidato_id')
                ->constrained('votacao_candidatos')
                ->cascadeOnDelete();

            // Usuário que votou
            $table->foreignId('usuario_id')
                ->constrained('usuarios')
                ->cascadeOnDelete();

            // Unidade de quem votou
            $table->unsignedBigInteger('idunidade');

            $table->foreign('idunidade')
                ->references('idunidade')
                ->on('unidades')
                ->restrictOnDelete();

            $table->string('ip',45)->nullable();

            $table->boolean('ativo')->default(true);

            $table->timestamps();

            // Um usuário só pode votar uma vez por evento
            $table->unique([
                'evento_id',
                'usuario_id'
            ]);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('votacao_votos');
    }
};