<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('reservas_salas', 'observacao')) {
            Schema::table('reservas_salas', function (Blueprint $table) {
                $table->text('observacao')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('reservas_salas', 'observacao')) {
            Schema::table('reservas_salas', function (Blueprint $table) {
                $table->dropColumn('observacao');
            });
        }
    }
};