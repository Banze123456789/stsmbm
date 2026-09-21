<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('material_permissoes', function (Blueprint $table) {

            $table->id();

            $table->foreignId('usuarios_id')
                ->unique()
                ->constrained('usuarios')
                ->cascadeOnDelete();

            $table->boolean('ativo')->default(true);

            $table->foreignId('created_by')->nullable()->constrained('usuarios');

            $table->foreignId('updated_by')->nullable()->constrained('usuarios');

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('material_permissoes');
    }
};