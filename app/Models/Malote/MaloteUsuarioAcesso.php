<?php

namespace App\Models\Malote;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaloteUsuarioAcesso extends Model
{
    protected $table = 'malote_usuarios_acessos';

    protected $fillable = [
        'usuario_id',
        'ativo',
        'acesso_geral',
        'acesso_transporte_fisico',
        'concedido_por',
        'alterado_por',
    ];

    protected function casts(): array
    {
        return [
            'ativo' => 'boolean',
            'acesso_geral' => 'boolean',
            'acesso_transporte_fisico' => 'boolean',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id', 'id');
    }

    public function concedidoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'concedido_por', 'id');
    }

    public function alteradoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'alterado_por', 'id');
    }
}
