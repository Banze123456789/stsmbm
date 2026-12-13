<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('malote_configuracoes_bloqueio_nao_conformidades', function (Blueprint $table) {
            $table->string('tipo_contagem', 10)->default('corridos')->after('prazo_dias');
        });
    }

    public function down(): void
    {
        Schema::table('malote_configuracoes_bloqueio_nao_conformidades', function (Blueprint $table) {
            $table->dropColumn('tipo_contagem');
        });
    }
};
