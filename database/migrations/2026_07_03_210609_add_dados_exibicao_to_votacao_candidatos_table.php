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
        Schema::table('votacao_candidatos', function (Blueprint $table) {

            $table->string('nome_exibicao', 150)
                  ->after('usuario_id');

            $table->string('unidade', 150)
                  ->nullable()
                  ->after('nome_exibicao');

            $table->string('cargo', 150)
                  ->nullable()
                  ->after('unidade');

            $table->string('foto', 255)
                  ->nullable()
                  ->after('cargo');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('votacao_candidatos', function (Blueprint $table) {

            $table->dropColumn([
                'nome_exibicao',
                'unidade',
                'cargo',
                'foto'
            ]);

        });
    }
};