<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('malote_protocolo_nao_conformidades')
            && !Schema::hasColumn('malote_protocolo_nao_conformidades', 'item_snapshot')) {
            Schema::table('malote_protocolo_nao_conformidades', function (Blueprint $table) {
                $table->jsonb('item_snapshot')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('malote_protocolo_nao_conformidades')
            && Schema::hasColumn('malote_protocolo_nao_conformidades', 'item_snapshot')) {
            Schema::table('malote_protocolo_nao_conformidades', function (Blueprint $table) {
                $table->dropColumn('item_snapshot');
            });
        }
    }
};
