<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transportes_usuarios', function (Blueprint $table) {

            $table->id();

            $table->unsignedBigInteger('usuarios_id');

            $table->boolean('ativo')->default(true);

            $table->unsignedBigInteger('created_by')->nullable();

            $table->unsignedBigInteger('updated_by')->nullable();

            $table->timestamps();

            $table->index('usuarios_id');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transportes_usuarios');
    }
};