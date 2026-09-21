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
            $table->renameColumn('painel_status_id', 'painel_status_atendimento_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('painel_fila_atendimentos', function (Blueprint $table) {
            $table->renameColumn('painel_status_atendimento_id', 'painel_status_id');
        });
    }
};
  