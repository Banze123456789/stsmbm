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
       Schema::table('painel_setoresespecialidades', function (Blueprint $table) {
            $table->boolean('ativo')->default(true)->after('nome');
        });
    }
// Para fazer o push do idiota do Welligton
    public function down(): void
    {
     Schema::table('painel_setoresespecialidades', function (Blueprint $table) {
            $table->dropColumn('ativo');
        });
    }
};
