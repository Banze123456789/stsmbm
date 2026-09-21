<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Executa a migration.
     */
    public function up(): void
    {
        Schema::create('banco_dentes', function (Blueprint $table) {
            $table->id();

            // Unidade responsável pelo cadastro
            $table->integer('idunidade');

            // Paciente relacionado à extração
            $table->integer('idpaciente');

            // Data da extração
            $table->date('data_extracao');

            // Dentes extraídos
            $table->text('dentes_extraidos');

            // TCLE registrado no PEP?
            $table->boolean('tcle_pep')->default(false);

            // Observações
            $table->text('observacoes')->nullable();

            $table->timestamps();

            // Índices
            $table->index('idunidade');
            $table->index('idpaciente');
            $table->index('data_extracao');
        });
    }

    /**
     * Reverte a migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('banco_dentes');
    }
};