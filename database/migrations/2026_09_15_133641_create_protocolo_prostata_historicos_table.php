<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('protocolo_prostata_historicos', function (Blueprint $table) {
            $table->id();
            $table->integer('id_protocolo_prostata_acompanhamento');
            $table->integer('usuarios_id')->nullable();
            $table->integer('unidades_id')->nullable();
            $table->integer('id_colab')->nullable();
            $table->string('etapa', 100);
            $table->jsonb('dados');
            $table->timestamps();

            $table->index('id_protocolo_prostata_acompanhamento', 'prot_prost_hist_acomp_idx');
            $table->index('unidades_id', 'prot_prost_hist_unidade_idx');
            $table->index('id_colab', 'prot_prost_hist_colab_idx');
            $table->index(['id_protocolo_prostata_acompanhamento', 'created_at'], 'prot_prost_hist_acomp_created_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('protocolo_prostata_historicos');
    }
};
