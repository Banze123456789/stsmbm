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
        Schema::table('transportes_motoristas', function (Blueprint $table) {
            $table->string('tipo', 20)
                ->default('MOTORISTA')
                ->after('validade_cnh');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transportes_motoristas', function (Blueprint $table) {
            $table->dropColumn('tipo');
        });
    }
};