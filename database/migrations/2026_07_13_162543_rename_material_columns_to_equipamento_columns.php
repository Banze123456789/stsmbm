<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('equipamento_atendimentos', function (Blueprint $table) {

            $table->renameColumn(
                'material_materiais_id',
                'equipamento_id'
            );

            $table->renameColumn(
                'material_empresas_id',
                'equipamento_empresa_id'
            );

        });

        Schema::table('equipamento_movimentacoes', function (Blueprint $table) {

            $table->renameColumn(
                'material_atendimentos_id',
                'equipamento_atendimento_id'
            );

            $table->renameColumn(
                'material_status_id',
                'equipamento_status_id'
            );

        });

        // Schema::table('equipamento_fotos', function (Blueprint $table) {

        //     $table->renameColumn(
        //         'material_atendimentos_id',
        //         'equipamento_atendimento_id'
        //     );

        // });

      
    }

    public function down(): void
    {
        Schema::table('equipamento_atendimentos', function (Blueprint $table) {

            $table->renameColumn(
                'equipamento_id',
                'material_materiais_id'
            );

            $table->renameColumn(
                'equipamento_empresa_id',
                'material_empresas_id'
            );

        });

        Schema::table('equipamento_movimentacoes', function (Blueprint $table) {

            $table->renameColumn(
                'equipamento_atendimento_id',
                'material_atendimentos_id'
            );

            $table->renameColumn(
                'equipamento_status_id',
                'material_status_id'
            );

        });

        // Schema::table('equipamento_fotos', function (Blueprint $table) {

        //     $table->renameColumn(
        //         'equipamento_atendimento_id',
        //         'material_atendimentos_id'
        //     );

        // });

  
    }
};