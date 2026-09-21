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
        Schema::table('protocolo_prostata_acompanhamento', function (Blueprint $table) {
            $table->boolean('usa_anticoagulante')
                ->default(false)
                ->after('data_inicio');

            $table->string('anticoagulante')
                ->nullable()
                ->after('usa_anticoagulante');

            $table->text('observacao_anticoagulante')
                ->nullable()
                ->after('anticoagulante');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('protocolo_prostata_acompanhamento', function (Blueprint $table) {
            $table->dropColumn([
                'usa_anticoagulante',
                'anticoagulante',
                'observacao_anticoagulante',
            ]);
        });
    }
};