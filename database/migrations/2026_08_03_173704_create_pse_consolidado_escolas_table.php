<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pse_consolidado_escolas', function (Blueprint $table) {

            $table->id();

            $table->integer('ano');

            $table->integer('mes');

            $table->foreignId('idescola')
                ->constrained('escolas')
                ->cascadeOnDelete();

            $table->integer('idunidade');

            /*
            |--------------------------------------------------------------------------
            | Equipe de Saúde Bucal
            |--------------------------------------------------------------------------
            */

            $table->integer('cd_sem_auxiliar')->nullable();

            $table->integer('cd_asb')->nullable();

            $table->integer('cd_asb_tsb')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Grupos Realizados
            |--------------------------------------------------------------------------
            */

            $table->integer('grupo_pais')->nullable();

            $table->integer('grupo_professores')->nullable();

            $table->integer('grupo_funcionarios')->nullable();

            $table->integer('grupo_alunos')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Controle
            |--------------------------------------------------------------------------
            */

            $table->unsignedBigInteger('usuario_id')->nullable();

            $table->timestamps();

            $table->unique([
                'ano',
                'mes',
                'idescola'
            ]);

            $table->index('idunidade');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pse_consolidado_escolas');
    }
};