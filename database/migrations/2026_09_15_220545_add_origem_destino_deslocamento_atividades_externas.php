<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('atividades_externas', function (Blueprint $table) {
            $table->string('origem_deslocamento', 30)
                ->nullable()
                ->after('contabiliza_deslocamento');

            $table->string('origem_outro_local', 500)
                ->nullable()
                ->after('origem_deslocamento');

            $table->string('destino_deslocamento', 30)
                ->nullable()
                ->after('origem_outro_local');

            $table->string('destino_outro_local', 500)
                ->nullable()
                ->after('destino_deslocamento');
        });
    }

    public function down(): void
    {
        Schema::table('atividades_externas', function (Blueprint $table) {
            $table->dropColumn([
                'origem_deslocamento',
                'origem_outro_local',
                'destino_deslocamento',
                'destino_outro_local',
            ]);
        });
    }
};