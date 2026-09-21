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
        Schema::table('painel_filas', function (Blueprint $table) {
              $table->boolean('ativo')->default(true); // ajuste o 'after' se necessário
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('painel_filas', function (Blueprint $table) {
             $table->dropColumn('ativo');
        });
    }
};
  