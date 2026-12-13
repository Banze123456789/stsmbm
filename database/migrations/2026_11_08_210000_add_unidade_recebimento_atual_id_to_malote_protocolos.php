<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // O model ProtocoloEnvio utilizado pelo fluxo de Malotes aponta
        // para malote_protocolos. O campo identifica onde o protocolo
        // está aguardando movimentação física no momento.
        if (Schema::hasTable('malote_protocolos') && !Schema::hasColumn('malote_protocolos', 'unidade_recebimento_atual_id')) {
            Schema::table('malote_protocolos', function (Blueprint $table) {
                $table->unsignedBigInteger('unidade_recebimento_atual_id')->nullable()->after('lacre');
                $table->index('unidade_recebimento_atual_id', 'malote_protocolos_unidade_recebimento_atual_idx');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('malote_protocolos') && Schema::hasColumn('malote_protocolos', 'unidade_recebimento_atual_id')) {
            Schema::table('malote_protocolos', function (Blueprint $table) {
                $table->dropIndex('malote_protocolos_unidade_recebimento_atual_idx');
                $table->dropColumn('unidade_recebimento_atual_id');
            });
        }
    }
};
