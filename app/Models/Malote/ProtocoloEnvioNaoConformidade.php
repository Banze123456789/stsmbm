<?php

namespace App\Models\Malote;

use App\Models\User;
use App\Models\Unidade;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProtocoloEnvioNaoConformidade extends Model
{
    use HasFactory;

    protected $table = 'malote_protocolo_nao_conformidades';

    protected $fillable = [
        'protocolo_id',
        'item_id',
        'unidade_responsavel_id',
        'unidade_validacao_id',
        'status',
        'motivo',
        'resposta',
        'item_snapshot',
        'usuario_registro_id',
        'usuario_resolucao_id',
        'data_resolucao',
    ];

    protected function casts(): array
    {
        return [
            'unidade_responsavel_id' => 'integer',
            'unidade_validacao_id' => 'integer',
            'data_resolucao' => 'datetime',
            'item_snapshot' => 'array',
        ];
    }

    public function protocolo(): BelongsTo
    {
        return $this->belongsTo(ProtocoloEnvio::class, 'protocolo_id');
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(ProtocoloEnvioItem::class, 'item_id');
    }

    public function unidadeResponsavel(): BelongsTo
    {
        return $this->belongsTo(Unidade::class, 'unidade_responsavel_id', 'idunidade');
    }

    public function unidadeValidacao(): BelongsTo
    {
        return $this->belongsTo(Unidade::class, 'unidade_validacao_id', 'idunidade');
    }

    public function usuarioRegistro(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_registro_id', 'id');
    }

    public function usuarioResolucao(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_resolucao_id', 'id');
    }
}
