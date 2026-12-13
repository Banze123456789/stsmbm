
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deslocamento_registros', function (Blueprint $table) {
            $table->bigIncrements('id');

            // Usuário e colaborador responsáveis pelo deslocamento
            $table->unsignedBigInteger('usuario_id');
            $table->unsignedBigInteger('id_colab');

            // Unidades de origem e destino
            $table->unsignedBigInteger('unidade_origem_id');
            $table->unsignedBigInteger('unidade_destino_id');

            // Dados do deslocamento
            $table->string('tipo_deslocamento', 50);
            $table->string('numero_chamado', 100)->nullable();
            $table->text('motivo');

            // Datas e horários
            $table->timestamp('saida_em')->nullable();
            $table->timestamp('chegada_em')->nullable();

            // Confirmação do recebimento no destino
            $table->unsignedBigInteger('chegada_confirmada_por')->nullable();

            // Situação do deslocamento
            $table->string('status', 30)->default('pendente');

            $table->timestamps();

            $table->index('usuario_id');
            $table->index('id_colab');
            $table->index('unidade_origem_id');
            $table->index('unidade_destino_id');
            $table->index('status');
            $table->index('saida_em');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deslocamento_registros');
    }
};
