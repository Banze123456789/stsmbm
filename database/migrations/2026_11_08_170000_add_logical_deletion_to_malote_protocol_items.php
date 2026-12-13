<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('malote_protocolo_itens')) {
            return;
        }

        Schema::table('malote_protocolo_itens', function (Blueprint $table) {
            if (!Schema::hasColumn('malote_protocolo_itens', 'excluido_em')) {
                $table->timestampTz('excluido_em')->nullable();
            }
            if (!Schema::hasColumn('malote_protocolo_itens', 'excluido_por_id')) {
                $table->unsignedBigInteger('excluido_por_id')->nullable();
            }
            if (!Schema::hasColumn('malote_protocolo_itens', 'justificativa_exclusao')) {
                $table->text('justificativa_exclusao')->nullable();
            }
        });

        if (!Schema::hasColumn('malote_protocolo_itens', 'excluido_por_id')) {
            return;
        }

        // A coluna é apenas informativa; não cria FK para não impedir a auditoria
        // caso o cadastro do usuário seja posteriormente removido.
    }

    public function down(): void
    {
        if (!Schema::hasTable('malote_protocolo_itens')) {
            return;
        }

        Schema::table('malote_protocolo_itens', function (Blueprint $table) {
            $columns = [];
            foreach (['excluido_em', 'excluido_por_id', 'justificativa_exclusao'] as $column) {
                if (Schema::hasColumn('malote_protocolo_itens', $column)) {
                    $columns[] = $column;
                }
            }
            if ($columns) {
                $table->dropColumn($columns);
            }
        });
    }
};
