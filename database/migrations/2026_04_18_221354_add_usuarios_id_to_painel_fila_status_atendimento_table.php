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
      Schema::table('painel_fila_status_atendimento', function (Blueprint $table) {
            $table->unsignedBigInteger('usuarios_id')
                  ->nullable()
                  ->after('id'); // ajuste a posição se quiser

            $table->foreign('usuarios_id')
                  ->references('id')
                  ->on('usuarios') // ajuste se sua tabela de usuários tiver outro nome
                  ->onDelete('set null'); // mantém registro mesmo se usuário for deletado
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::table('painel_fila_status_atendimento', function (Blueprint $table) {
            $table->dropForeign(['usuarios_id']);
            $table->dropColumn('usuarios_id');
        });
    }
};
  