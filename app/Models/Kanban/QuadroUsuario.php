<?php

namespace App\Models\Kanban;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuadroUsuario extends Model
{
    protected $table = 'kanban_quadro_usuarios';

    protected $fillable = [
        'quadro_id',
        'usuario_id',
        'visualizar',
        'gerenciar',
        'ativo',
        'concedido_por',
        'alterado_por',
    ];

    protected function casts(): array
    {
        return [
            'visualizar' => 'boolean',
            'gerenciar' => 'boolean',
            'ativo' => 'boolean',
        ];
    }

    public function quadro(): BelongsTo
    {
        return $this->belongsTo(Quadro::class, 'quadro_id');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function concedidoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'concedido_por');
    }

    public function alteradoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'alterado_por');
    }
}
