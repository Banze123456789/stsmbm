<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Adiciona o campo deleted_at para exclusão lógica.
     */
    public function up(): void
    {
        Schema::table('atividades_externas', function (Blueprint $table) {
            $table->softDeletes();
        });
    }

    /**
     * Remove o campo deleted_at.
     */
    public function down(): void
    {
        Schema::table('atividades_externas', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};