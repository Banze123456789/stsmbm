<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('malote_usuarios_acessos', 'acesso_transporte_fisico')) {
            Schema::table('malote_usuarios_acessos', function (Blueprint $table) {
                $table->boolean('acesso_transporte_fisico')->default(false)->after('acesso_geral');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('malote_usuarios_acessos', 'acesso_transporte_fisico')) {
            Schema::table('malote_usuarios_acessos', function (Blueprint $table) {
                $table->dropColumn('acesso_transporte_fisico');
            });
        }
    }
};
