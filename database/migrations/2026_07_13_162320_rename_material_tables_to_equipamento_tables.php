<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement('ALTER TABLE material_materiais RENAME TO equipamentos');
        DB::statement('ALTER TABLE material_atendimentos RENAME TO equipamento_atendimentos');
        DB::statement('ALTER TABLE material_movimentacoes RENAME TO equipamento_movimentacoes');
        DB::statement('ALTER TABLE material_categorias RENAME TO equipamento_categorias');
        DB::statement('ALTER TABLE material_empresas RENAME TO equipamento_empresas');
        DB::statement('ALTER TABLE material_permissoes RENAME TO equipamento_permissoes');
        DB::statement('ALTER TABLE material_status RENAME TO equipamento_status');
       // DB::statement('ALTER TABLE material_fotos RENAME TO equipamento_fotos');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('ALTER TABLE equipamentos RENAME TO material_materiais');
        DB::statement('ALTER TABLE equipamento_atendimentos RENAME TO material_atendimentos');
        DB::statement('ALTER TABLE equipamento_movimentacoes RENAME TO material_movimentacoes');
        DB::statement('ALTER TABLE equipamento_categorias RENAME TO material_categorias');
        DB::statement('ALTER TABLE equipamento_empresas RENAME TO material_empresas');
        DB::statement('ALTER TABLE equipamento_permissoes RENAME TO material_permissoes');
        DB::statement('ALTER TABLE equipamento_status RENAME TO material_status');
      //  DB::statement('ALTER TABLE equipamento_fotos RENAME TO material_fotos');
    }
};