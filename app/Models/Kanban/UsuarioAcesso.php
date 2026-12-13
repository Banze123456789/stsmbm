<?php
namespace App\Models\Kanban;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UsuarioAcesso extends Model
{
    protected $table = 'kanban_usuarios_acessos';

    protected $fillable = [
        'usuario_id',
        'acesso_global',
        'visualizar',
        'criar_cartao',
        'editar_cartao',
        'movimentar_cartao',
        'excluir_cartao',
        'gerenciar_equipes',
        'gerenciar_quadros',
        'gerenciar_usuarios',
        'gerenciar_colunas',
        'visualizar_relatorios',
        'ativo',
        'concedido_por',
        'alterado_por',
    ];

    protected function casts(): array
    {
        return [
            'acesso_global' => 'boolean',
            'visualizar' => 'boolean',
            'criar_cartao' => 'boolean',
            'editar_cartao' => 'boolean',
            'movimentar_cartao' => 'boolean',
            'excluir_cartao' => 'boolean',
            'gerenciar_equipes' => 'boolean',
            'gerenciar_quadros' => 'boolean',
            'gerenciar_usuarios' => 'boolean',
            'gerenciar_colunas' => 'boolean',
            'visualizar_relatorios' => 'boolean',
            'ativo' => 'boolean',
        ];
    }

    /**
     * Usuário que possui as permissões.
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'usuario_id'
        );
    }

    /**
     * Usuário que concedeu o acesso.
     */
    public function concedidoPor(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'concedido_por'
        );
    }

    /**
     * Usuário que realizou a última alteração.
     */
    public function alteradoPor(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'alterado_por'
        );
    }

    /**
     * Verifica se o usuário possui acesso global de visualização.
     */
    public function possuiVisualizacaoGlobal(): bool
    {
        return $this->ativo
            && $this->acesso_global
            && $this->visualizar;
    }
}
