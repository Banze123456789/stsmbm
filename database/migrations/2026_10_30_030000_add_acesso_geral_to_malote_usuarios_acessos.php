<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('malote_usuarios_acessos', function (Blueprint $table) {
            $table->boolean('acesso_geral')->default(false)->after('ativo');
        });
    }

    public function down(): void
    {
        Schema::table('malote_usuarios_acessos', function (Blueprint $table) {
            $table->dropColumn('acesso_geral');
        });
    }
};
