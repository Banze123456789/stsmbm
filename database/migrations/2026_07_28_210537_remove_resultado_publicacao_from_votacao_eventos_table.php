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
        Schema::table('votacao_eventos', function (Blueprint $table) {
            $table->dropColumn('resultado_publicacao');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('votacao_eventos', function (Blueprint $table) {
            $table->unsignedSmallInteger('resultado_publicacao')->default(1)
                ->after('resultado_tipo');
        });
    }
};