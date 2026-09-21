<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Executa a migration.
     */
    public function up(): void
    {
        Schema::table('pse_avaliacoes', function (Blueprint $table) {

            $table->smallInteger('idade_avaliacao')
                ->nullable()
                ->after('data_avaliacao')
                ->comment('Idade do paciente calculada na data da avaliação');

        });
    }


    /**
     * Reverte a migration.
     */
    public function down(): void
    {
        Schema::table('pse_avaliacoes', function (Blueprint $table) {

            $table->dropColumn('idade_avaliacao');

        });
    }
};