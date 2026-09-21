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
            $table->string('origem_regulacao', 50)
                ->nullable()
                ->after('status_paciente');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('protocolo_prostata_acompanhamento', function (Blueprint $table) {
            $table->dropColumn('origem_regulacao');
        });
    }
};