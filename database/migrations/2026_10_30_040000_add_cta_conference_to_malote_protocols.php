<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('malote_protocolo_itens')) {
            Schema::table('malote_protocolo_itens', function (Blueprint $table) {
                if (!Schema::hasColumn('malote_protocolo_itens', 'conforme_cta')) {
                    $table->boolean('conforme_cta')->nullable();
                }
                if (!Schema::hasColumn('malote_protocolo_itens', 'observacao_conferencia_cta')) {
                    $table->text('observacao_conferencia_cta')->nullable();
                }
                if (!Schema::hasColumn('malote_protocolo_itens', 'usuario_conferencia_cta_id')) {
                    $table->unsignedBigInteger('usuario_conferencia_cta_id')->nullable();
                }
                if (!Schema::hasColumn('malote_protocolo_itens', 'data_conferencia_cta')) {
                    $table->timestampTz('data_conferencia_cta')->nullable();
                }
            });
        }

        if (Schema::hasTable('malote_protocolo_nao_conformidades') && !Schema::hasColumn('malote_protocolo_nao_conformidades', 'unidade_validacao_id')) {
            Schema::table('malote_protocolo_nao_conformidades', function (Blueprint $table) {
                $table->integer('unidade_validacao_id')->nullable()->index();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('malote_protocolo_nao_conformidades') && Schema::hasColumn('malote_protocolo_nao_conformidades', 'unidade_validacao_id')) {
            Schema::table('malote_protocolo_nao_conformidades', function (Blueprint $table) {
                $table->dropColumn('unidade_validacao_id');
            });
        }

        if (Schema::hasTable('malote_protocolo_itens')) {
            $columns = ['conforme_cta', 'observacao_conferencia_cta', 'usuario_conferencia_cta_id', 'data_conferencia_cta'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('malote_protocolo_itens', $column)) {
                    Schema::table('malote_protocolo_itens', function (Blueprint $table) use ($column) {
                        $table->dropColumn($column);
                    });
                }
            }
        }
    }
};
