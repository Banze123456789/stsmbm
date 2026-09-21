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
        Schema::table('unidades', function (Blueprint $table) {
            // Adiciona a coluna cod_servico permitindo nulo (opcional) e com comentário
            $table->string('cod_servico', 20)
                  ->nullable()
                  ->after('id') // Ajuste ou remova a posição conforme a estrutura da sua tabela
                  ->comment('coluna para adicionar o número padrão dos serviços de saúde');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('unidades', function (Blueprint $table) {
            $table->dropColumn('cod_servico');
        });
    }
};