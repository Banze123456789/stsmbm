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
        Schema::create('almoxarifado_aprovacoes', function (Blueprint $table) {

            $table->id();

            $table->foreignId('solicitacao_id')
                ->constrained('almoxarifado_solicitacoes')
                ->cascadeOnDelete();

            $table->foreignId('usuario_id')
                ->constrained('usuarios');

            $table->enum('status', [
                'Aprovada',
                'Reprovada'
            ]);

            $table->text('observacao')->nullable();

            $table->timestamp('data_aprovacao')
                ->useCurrent();

            $table->timestamps();


            $table->index('solicitacao_id');

            $table->index('usuario_id');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('almoxarifado_aprovacoes');
    }
};