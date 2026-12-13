<?php

namespace App\Models\Malote;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaloteControleAcesso extends Model
{
    protected $table = 'malote_controle_acessos';

    protected $fillable = [
        'usuario_id',
        'acesso_administrativo',
        'acesso_transporte_fisico',
        'concedido_por',
        'alterado_por',
    ];

    protected function casts(): array
    {
        return [
            'acesso_administrativo' => 'boolean',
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
