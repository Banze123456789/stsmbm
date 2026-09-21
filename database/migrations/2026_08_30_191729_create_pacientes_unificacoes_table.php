<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pacientes_unificacoes', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('idpaciente_principal');

            $table->unsignedBigInteger('idpaciente_unificado');

            $table->text('motivo')->nullable();

            $table->unsignedBigInteger('usuario_id')->nullable();

            $table->timestamp('created_at')->nullable();

            $table->foreign('idpaciente_principal')
                ->references('idpaciente')
                ->on('pacientes');

            $table->foreign('idpaciente_unificado')
                ->references('idpaciente')
                ->on('pacientes');

            $table->index('idpaciente_principal');
            $table->index('idpaciente_unificado');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pacientes_unificacoes');
    }
};
