<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('votacao_eventos', function (Blueprint $table) {

            $table->boolean('validar_unidade')
                ->default(false)
                ->after('ativo');

            $table->boolean('validar_cbo')
                ->default(false)
                ->after('validar_unidade');

        });
    }

    public function down(): void
    {
        Schema::table('votacao_eventos', function (Blueprint $table) {

            $table->dropColumn([
                'validar_unidade',
                'validar_cbo'
            ]);

        });
    }
};