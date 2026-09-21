<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transportes_solicitacao_anexos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('solicitacao_id')
                ->constrained('transportes_solicitacoes')
                ->cascadeOnDelete();

            $table->string('nome_original');
            $table->string('caminho');
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('tamanho')->default(0);

            $table->unsignedBigInteger('id_usuario')->nullable();

            $table->timestamps();

            $table->foreign('id_usuario')
                ->references('id')
                ->on('usuarios')
                ->nullOnDelete();

            $table->index('solicitacao_id');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transportes_solicitacao_anexos');
    }
};
