<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('passaplantao', function (Blueprint $table) {
            $table->foreignId('passaplantao_prioridade_id')
                ->nullable()
                ->constrained('passaplantao_prioridade');
        });
    }

    public function down(): void
    {
        Schema::table('passaplantao', function (Blueprint $table) {
            $table->dropForeign(['passaplantao_prioridade_id']);
            $table->dropColumn('passaplantao_prioridade_id');
        });
    }
};