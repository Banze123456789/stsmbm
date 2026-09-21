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
        Schema::create('protocolo_prostata_acompanhamento', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('idpaciente');

            $table->dateTime('data_inicio');

            $table->boolean('ativo')->default(true);

            $table->unsignedBigInteger('idusuario')->nullable();

            $table->timestamps();

            $table->foreign('idpaciente')
                ->references('idpaciente')
                ->on('pacientes');

            $table->index('idpaciente');
            $table->index('ativo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('protocolo_prostata_acompanhamento');
    }
};