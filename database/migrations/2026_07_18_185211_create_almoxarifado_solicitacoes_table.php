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
        Schema::create('almoxarifado_solicitacoes', function (Blueprint $table) {

            $table->id();

            $table->string('numero', 20)->unique();

            $table->unsignedBigInteger('usuario_id');

            $table->unsignedBigInteger('idunidade');

            $table->enum('status',[
                'PENDENTE',
                'APROVADA',
                'PARCIAL',
                'REPROVADA',
                'EXPEDIDA',
                'CANCELADA'
            ])->default('PENDENTE');

            $table->text('observacao')->nullable();

            $table->timestamps();

            $table->index('usuario_id');

            $table->index('idunidade');

            $table->index('status');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('almoxarifado_solicitacoes');
    }
};