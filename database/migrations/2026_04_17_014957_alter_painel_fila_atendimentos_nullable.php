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
        Schema::table('painel_fila_atendimentos', function (Blueprint $table) {

            $table->unsignedBigInteger('painel_guiche_id')
                ->nullable()
                ->change();

            $table->unsignedBigInteger('painel_status_id')
                ->nullable()
                ->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::table('painel_fila_atendimentos', function (Blueprint $table) {

            $table->unsignedBigInteger('painel_guiche_id')
                ->nullable(false)
                ->change();

            $table->unsignedBigInteger('painel_status_id')
                ->nullable(false)
                ->change();
        });
    }
};
  