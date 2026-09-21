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
        Schema::create('almoxarifado_fornecedores', function (Blueprint $table) {

            $table->id();

            $table->string('razao_social', 200);

            $table->string('nome_fantasia', 200)->nullable();

            $table->string('cnpj', 18)->nullable();

            $table->string('contato', 150)->nullable();

            $table->string('telefone', 20)->nullable();

            $table->string('email', 150)->nullable();

            $table->text('observacao')->nullable();

            $table->boolean('ativo')->default(true);

            $table->timestamps();

            $table->softDeletes();

            $table->index('razao_social');

            $table->index('cnpj');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('almoxarifado_fornecedores');
    }
};