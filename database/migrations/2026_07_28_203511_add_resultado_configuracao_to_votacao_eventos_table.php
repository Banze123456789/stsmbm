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

            $table->timestamp('resultado_em')
                  ->nullable()
                  ->after('fim');

            $table->unsignedTinyInteger('resultado_tipo')
                  ->default(1)
                  ->comment('1=Geral | 2=Por Unidade')
                  ->after('resultado_em');

            $table->unsignedTinyInteger('resultado_publicacao')
                  ->default(1)
                  ->comment('1=Automática | 2=Manual')
                  ->after('resultado_tipo');

            $table->timestamp('resultado_publicado_em')
                  ->nullable()
                  ->after('resultado_publicacao');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('votacao_eventos', function (Blueprint $table) {

            $table->dropColumn([
                'resultado_em',
                'resultado_tipo',
                'resultado_publicacao',
                'resultado_publicado_em'
            ]);

        });
    }
};