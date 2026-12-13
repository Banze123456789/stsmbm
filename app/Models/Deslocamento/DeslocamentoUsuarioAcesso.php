<?php

namespace App\Models\Deslocamento;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class DeslocamentoUsuarioAcesso extends Model
{
    protected $table = 'deslocamento_usuarios_acessos';

    protected $fillable = [
        'usuario_id',
        'ativo',
        'liberado_por',
    ];

    protected $casts = [
        'ativo' => 'boolean',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id', 'id');
    }

    public function liberadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'liberado_por', 'id');
    }
}
