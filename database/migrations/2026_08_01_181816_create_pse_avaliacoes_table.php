<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pse_avaliacoes', function (Blueprint $table) {

            $table->id();

            // Relacionamentos
            $table->foreignId('idunidade')->constrained('unidades', 'idunidade');
            $table->foreignId('idescola')->constrained('escolas');
            $table->foreignId('idpaciente')->constrained('pacientes', 'idpaciente');
            $table->foreignId('id_esb')->constrained('pse_esb');

            $table->unsignedBigInteger('idcolaborador');
            $table->foreign('idcolaborador')
                ->references('id_colab')
                ->on('colaboradores');

            // Dados da avaliação
            $table->enum('tipo', [
                'PSE',
                'Mutirão',
                'Mutirão Apoio'
            ]);

            $table->string('turma',100);

            $table->enum('periodo',[
                'Manhã',
                'Tarde',
                'Integral'
            ]);

            $table->boolean('tcle');

            $table->boolean('realizou_triagem');

            $table->boolean('sangramento');

            $table->unsignedSmallInteger('pd')->default(0);

            $table->unsignedSmallInteger('pp')->default(0);

            $table->boolean('todos_permanentes_perdidos');

            $table->unsignedTinyInteger('ca_boca')->default(0);

            $table->char('condicao_oclusal',1)->nullable();

            $table->unsignedTinyInteger('necessidade_protese')->default(0);

            $table->string('risco',2)->nullable();

            $table->unsignedTinyInteger('tecido_mole')->default(0);

            $table->boolean('verniz_fluor')->default(false);

            $table->boolean('recebeu_art')->default(false);

            $table->unsignedSmallInteger('qtd_art')->default(0);

            $table->unsignedSmallInteger('qtd_cariostatico')->default(0);

            $table->unsignedSmallInteger('qtd_selante')->default(0);

            $table->boolean('encaminhado_ubs')->default(false);

            $table->boolean('ti_tc_escolar')->default(false);

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pse_avaliacoes');
    }
};