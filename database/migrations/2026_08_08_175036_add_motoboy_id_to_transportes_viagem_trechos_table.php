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
        Schema::table('transportes_viagem_trechos', function (Blueprint $table) {

            $table->foreignId('motoboy_id')
                ->nullable()
                ->after('motorista_id')
                ->constrained('transportes_motoristas')
                ->restrictOnDelete();

        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transportes_viagem_trechos', function (Blueprint $table) {

            $table->dropForeign([
                'motoboy_id'
            ]);

            $table->dropColumn('motoboy_id');

        });
    }
};