<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('votacao_eventos', function (Blueprint $table) {

            $table->dropColumn([
                'resultado_tipo',
               // 'resultado_publicacao',
                'resultado_publicado_em',
            ]);

        });
    }

    public function down(): void
    {
        Schema::table('votacao_eventos', function (Blueprint $table) {

            $table->tinyInteger('resultado_tipo')->default(1);

            $table->tinyInteger('resultado_publicacao')->default(1);

            $table->dateTime('resultado_publicado_em')->nullable();

        });
    }
};