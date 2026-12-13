<?php

namespace App\Models\Malote;

use App\Models\User;
use App\Models\Unidade;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaloteEnvioMovimentacao extends Model
{
    protected $table = 'malote_envio_movimentacoes';

    protected $fillable = [
        'malote_id',
        'acao',
        'status_anterior',
        'status_novo',
        'unidade_origem_id',
        'unidade_destino_id',
        'usuario_id',
        'justificativa',
        'detalhes',
        'data_movimentacao',
    ];

    protected function casts(): array
    {
        return [
            'detalhes' => 'array',
            'data_movimentacao' => 'datetime',
            'unidade_origem_id' => 'integer',
            'unidade_destino_id' => 'integer',
        ];
    }

    public function malote(): BelongsTo
    {
        return $this->belongsTo(MaloteEnvio::class, 'malote_id');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id', 'id');
    }

    public function unidadeOrigem(): BelongsTo
    {
        return $this->belongsTo(Unidade::class, 'unidade_origem_id', 'idunidade');
    }

    public function unidadeDestino(): BelongsTo
    {
        return $this->belongsTo(Unidade::class, 'unidade_destino_id', 'idunidade');
    }
}
