
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kanban_usuarios_acessos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('usuario_id')
                ->unique()
                ->constrained('usuarios')
                ->restrictOnDelete();

            // Controle de acesso global
            $table->boolean('acesso_global')->default(false);

            // Permissões individuais
            $table->boolean('visualizar')->default(false);
            $table->boolean('criar_cartao')->default(false);
            $table->boolean('editar_cartao')->default(false);
            $table->boolean('movimentar_cartao')->default(false);
            $table->boolean('excluir_cartao')->default(false);

            // Administração do Kanban
            $table->boolean('gerenciar_equipes')->default(false);
            $table->boolean('gerenciar_quadros')->default(false);
            $table->boolean('gerenciar_usuarios')->default(false);
            $table->boolean('gerenciar_colunas')->default(false);

            // Relatórios
            $table->boolean('visualizar_relatorios')->default(false);

            // Situação do acesso
            $table->boolean('ativo')->default(true);

            // Auditoria
            $table->foreignId('concedido_por')
                ->nullable()
                ->constrained('usuarios')
                ->nullOnDelete();

            $table->foreignId('alterado_por')
                ->nullable()
                ->constrained('usuarios')
                ->nullOnDelete();

            $table->timestamps();

            $table->index('acesso_global');
            $table->index('ativo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kanban_usuarios_acessos');
    }
};
