<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('malote_envio_protocolos', function (Blueprint $table) {
            $table->dropForeign('malote_envio_protocolos_malote_id_foreign');
        });

        Schema::table('malote_protocolo_movimentacoes', function (Blueprint $table) {
            $table->dropForeign('protocolo_envio_movimentacoes_malote_id_foreign');
        });

        Schema::table('malote_protocolo_nao_conformidades', function (Blueprint $table) {
            $table->dropForeign('protocolo_envio_nao_conformidades_malote_id_foreign');
        });

        Schema::table('malote_envio_movimentacoes', function (Blueprint $table) {
            $table->dropForeign('malote_envio_movimentacoes_malote_id_foreign');
        });

        Schema::table('malote_envio_nao_conformidades', function (Blueprint $table) {
            $table->dropForeign('malote_envio_nao_conformidades_malote_id_foreign');
        });

        Schema::dropIfExists('malote_envios');
    }

    public function down(): void
    {
        // A tabela removida e suas relações não são recriadas automaticamente.
    }
};
