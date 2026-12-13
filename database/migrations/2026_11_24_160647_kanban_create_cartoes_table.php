
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kanban_cartoes', function (Blueprint $table) {
            $table->id();

            // Localização do cartão
            $table->foreignId('quadro_id')
                ->constrained('kanban_quadros')
                ->restrictOnDelete();

            $table->foreignId('coluna_id')
                ->constrained('kanban_colunas')
                ->restrictOnDelete();

            // Dados principais
            $table->string('titulo', 200);
            $table->text('descricao')->nullable();

            // Prioridade: baixa, normal, alta ou urgente
            $table->string('prioridade', 20)->default('normal');

            // Situação do cartão
            $table->string('status', 20)->default('aberto');

            // Organização dentro da coluna
            $table->integer('ordem')->default(0);

            // Datas
            $table->timestamp('data_inicio')->nullable();
            $table->timestamp('data_vencimento')->nullable();
            $table->timestamp('concluido_em')->nullable();

            // Criador do cartão
            $table->foreignId('criado_por')
                ->constrained('usuarios')
                ->restrictOnDelete();

            // Último usuário que alterou
            $table->foreignId('alterado_por')
                ->nullable()
                ->constrained('usuarios')
                ->nullOnDelete();

            // Exclusão lógica
            $table->softDeletes();

            $table->timestamps();

            // Índices para consultas
            $table->index('quadro_id');
            $table->index('coluna_id');
            $table->index('prioridade');
            $table->index('status');
            $table->index('ordem');
            $table->index('data_vencimento');
            $table->index('criado_por');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kanban_cartoes');
    }
};
