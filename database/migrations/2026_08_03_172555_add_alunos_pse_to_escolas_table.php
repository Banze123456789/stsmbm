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
        Schema::table('escolas', function (Blueprint $table) {

            $table->integer('alunos_infantil')
                ->nullable()
                ->after('tipo');

            $table->integer('alunos_fundamental')
                ->nullable()
                ->after('alunos_infantil');

            $table->integer('alunos_medio')
                ->nullable()
                ->after('alunos_fundamental');

            $table->integer('alunos_eja')
                ->nullable()
                ->after('alunos_medio');

            $table->integer('alunos_total')
                ->nullable()
                ->after('alunos_eja');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('escolas', function (Blueprint $table) {

            $table->dropColumn([
                'alunos_infantil',
                'alunos_fundamental',
                'alunos_medio',
                'alunos_eja',
                'alunos_total',
            ]);

        });
    }
};