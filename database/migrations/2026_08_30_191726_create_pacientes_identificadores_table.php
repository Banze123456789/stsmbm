<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pacientes_identificadores', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('idpaciente');

            $table->string('tipo', 20);

            $table->string('valor');

            $table->boolean('principal')->default(false);

            $table->timestamps();

            $table->foreign('idpaciente')
                ->references('idpaciente')
                ->on('pacientes')
                ->onDelete('cascade');

            $table->unique(['tipo', 'valor']);

            $table->index('idpaciente');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pacientes_identificadores');
    }
};
