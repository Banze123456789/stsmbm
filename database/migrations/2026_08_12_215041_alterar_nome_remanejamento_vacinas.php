<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('transportes_tipos_servicos')
            ->where('id', 3)
            ->update([
                'descricao' => 'Remanejamento',
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('transportes_tipos_servicos')
            ->where('id', 3)
            ->update([
                'descricao' => 'Remanejamento de Vacinas',
            ]);
    }
};