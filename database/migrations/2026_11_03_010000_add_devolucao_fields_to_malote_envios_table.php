<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('malote_envios', function (Blueprint $table) {
            $table->unsignedBigInteger('usuario_devolucao_id')->nullable();
            $table->timestampTz('data_devolucao')->nullable();
            $table->text('justificativa_devolucao')->nullable();

            $table->foreign('usuario_devolucao_id')
                ->references('id')
                ->on('usuarios')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('malote_envios', function (Blueprint $table) {
            $table->dropForeign(['usuario_devolucao_id']);
            $table->dropColumn([
                'usuario_devolucao_id',
                'data_devolucao',
                'justificativa_devolucao',
            ]);
        });
    }
};
