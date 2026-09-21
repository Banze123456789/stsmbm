<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE equipamentos
            RENAME COLUMN material_categorias_id TO equipamento_categoria_id
        ");
    }


    public function down(): void
    {
        DB::statement("
            ALTER TABLE equipamentos
            RENAME COLUMN equipamento_categoria_id TO material_categorias_id
        ");
    }
};