<?php

namespace App\Models\Malote;

use App\Models\Unidade;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProtocoloEnvioMovimentacao extends Model
{
    use HasFactory;

    protected $table = 'malote_protocolo_movimentacoes';

    protected $fillable = [
        'protocolo_id',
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
            'unidade_origem_id' => 'integer',
            'unidade_destino_id' => 'integer',
            'detalhes' => 'array',
            'data_movimentacao' => 'datetime',
        ];
    }

    public function protocolo(): BelongsTo
    {
        return $this->belongsTo(ProtocoloEnvio::class, 'protocolo_id');
    }

    public function unidadeOrigem(): BelongsTo
    {
        return $this->belongsTo(Unidade::class, 'unidade_origem_id', 'idunidade');
    }

    public function unidadeDestino(): BelongsTo
    {
        return $this->belongsTo(Unidade::class, 'unidade_destino_id', 'idunidade');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id', 'id');
    }
}