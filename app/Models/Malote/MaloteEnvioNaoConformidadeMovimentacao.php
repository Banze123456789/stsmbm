<?php

namespace App\Models\Malote;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaloteEnvioNaoConformidadeMovimentacao extends Model
{
    protected $table = 'malote_envio_nao_conformidade_movimentacoes';

    protected $fillable = [
        'nao_conformidade_id',
        'acao',
        'status_anterior',
        'status_novo',
        'usuario_id',
        'justificativa',
        'detalhes',
    ];

    protected function casts(): array
    {
        return [
            'detalhes' => 'array',
        ];
    }

    public function naoConformidade(): BelongsTo
    {
        return $this->belongsTo(MaloteEnvioNaoConformidade::class, 'nao_conformidade_id');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id', 'id');
    }
}
