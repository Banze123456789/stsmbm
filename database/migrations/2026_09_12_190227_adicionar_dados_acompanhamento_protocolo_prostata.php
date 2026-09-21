<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('protocolo_prostata_acompanhamento', function (Blueprint $table) {
            $table->unsignedBigInteger('id_colab')->nullable()->after('idpaciente');

            $table->boolean('realizou_biopsia')->nullable()->after('observacao_anticoagulante');
            $table->date('data_resultado_biopsia')->nullable();
            $table->date('retorno_especialidade')->nullable();
            $table->string('presenca', 20)->nullable();
            $table->string('motivo_presenca', 100)->nullable();
            $table->string('resultado_biopsia', 30)->nullable();
            $table->string('oncologia', 10)->nullable();
            $table->date('solicitado_em')->nullable();
            $table->date('agendado_oncologia')->nullable();
            $table->boolean('imuno_histoquimico')->nullable();
            $table->text('observacao_resultado_biopsia')->nullable();
            $table->text('observacao_acompanhamento')->nullable();
            $table->string('status_paciente', 30)->nullable();
            $table->text('justificativa')->nullable();

            $table->index('id_colab', 'ppa_id_colab_index');
            $table->index('status_paciente', 'ppa_status_paciente_index');
        });
    }

    public function down(): void
    {
        Schema::table('protocolo_prostata_acompanhamento', function (Blueprint $table) {
            $table->dropIndex('ppa_id_colab_index');
            $table->dropIndex('ppa_status_paciente_index');
            $table->dropColumn([
                'id_colab',
                'realizou_biopsia',
                'data_resultado_biopsia',
                'retorno_especialidade',
                'presenca',
                'motivo_presenca',
                'resultado_biopsia',
                'oncologia',
                'solicitado_em',
                'agendado_oncologia',
                'imuno_histoquimico',
                'observacao_resultado_biopsia',
                'observacao_acompanhamento',
                'status_paciente',
                'justificativa',
            ]);
        });
    }
};
