<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('material_empresas', function (Blueprint $table) {

            $table->id();

            $table->string('razao_social');

            $table->string('nome_fantasia')->nullable();

            $table->string('cnpj',20)->nullable();

            $table->string('contato')->nullable();

            $table->string('telefone',20)->nullable();

            $table->string('email')->nullable();

            $table->text('observacao')->nullable();

            $table->boolean('ativo')->default(true);

            $table->foreignId('created_by')->nullable()->constrained('usuarios');

            $table->foreignId('updated_by')->nullable()->constrained('usuarios');

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('material_empresas');
    }
};