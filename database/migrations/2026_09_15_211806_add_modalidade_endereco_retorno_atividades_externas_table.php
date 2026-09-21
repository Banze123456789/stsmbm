<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('atividades_externas', function (Blueprint $table) {
            $table->string('modalidade', 20)->nullable()->after('tipo_atividade');
            $table->string('endereco_evento', 500)->nullable()->after('modalidade');
            $table->boolean('retorno_unidade')->nullable()->after('contabiliza_deslocamento');
        });
    }

    public function down(): void
    {
        Schema::table('atividades_externas', function (Blueprint $table) {
            $table->dropColumn([
                'modalidade',
                'endereco_evento',
                'retorno_unidade',
            ]);
        });
    }
};
