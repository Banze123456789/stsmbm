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
        Schema::create('notificacoes_sistema', function (Blueprint $table) {
            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Usuários
            |--------------------------------------------------------------------------
            |
            | usuario_id:
            | Usuário que receberá a notificação.
            |
            | usuario_origem_id:
            | Usuário que originou a notificação.
            | Pode ser NULL quando a notificação for gerada
            | automaticamente pelo sistema.
            |
            */

            $table->unsignedBigInteger('usuario_id');

            $table->unsignedBigInteger('usuario_origem_id')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | Origem
            |--------------------------------------------------------------------------
            |
            | Mantemos como texto para permitir novos módulos e tipos
            | futuramente sem precisar alterar a estrutura da tabela.
            |
            */

            $table->string('modulo', 100);

            $table->string('tipo', 100);

            /*
            |--------------------------------------------------------------------------
            | Conteúdo
            |--------------------------------------------------------------------------
            */

            $table->string('titulo', 255);

            $table->text('mensagem')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | Destino
            |--------------------------------------------------------------------------
            |
            | URL que será aberta quando o usuário clicar.
            |
            | registro_id permite identificar o registro relacionado
            | dentro do módulo.
            |
            */

            $table->text('url')
                ->nullable();

            $table->unsignedBigInteger('registro_id')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | Leitura
            |--------------------------------------------------------------------------
            */

            $table->boolean('lida')
                ->default(false);

            $table->timestamp('lida_em')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | Datas
            |--------------------------------------------------------------------------
            */

            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | Índices
            |--------------------------------------------------------------------------
            */

            $table->index(
                ['usuario_id', 'lida'],
                'notificacoes_sistema_usuario_lida_index'
            );

            $table->index(
                ['modulo', 'tipo'],
                'notificacoes_sistema_modulo_tipo_index'
            );

            $table->index(
                ['modulo', 'registro_id'],
                'notificacoes_sistema_modulo_registro_index'
            );

            /*
            |--------------------------------------------------------------------------
            | Usuário que recebe
            |--------------------------------------------------------------------------
            */

            $table->foreign('usuario_id')
                ->references('id')
                ->on('usuarios')
                ->onDelete('cascade');

            /*
            |--------------------------------------------------------------------------
            | Usuário que originou
            |--------------------------------------------------------------------------
            |
            | Se o usuário de origem for removido, a notificação permanece.
            | Apenas o vínculo com o usuário de origem é removido.
            |
            */

            $table->foreign('usuario_origem_id')
                ->references('id')
                ->on('usuarios')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notificacoes_sistema');
    }
};