<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificacaoSistema extends Model
{
    protected $table = 'notificacoes_sistema';

    protected $fillable = [
        'usuario_id',
        'usuario_origem_id',
        'modulo',
        'tipo',
        'titulo',
        'mensagem',
        'url',
        'registro_id',
        'lida',
        'lida_em',
    ];

    protected function casts(): array
    {
        return [
            'lida' => 'boolean',
            'lida_em' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Usuário que recebe a notificação.
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'usuario_id',
            'id'
        );
    }

    /**
     * Usuário que originou a notificação.
     *
     * Pode ser NULL quando a notificação for
     * gerada automaticamente pelo sistema.
     */
    public function usuarioOrigem(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'usuario_origem_id',
            'id'
        );
    }
}