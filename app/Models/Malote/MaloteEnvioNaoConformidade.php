<?php

namespace App\Models\Malote;

use App\Models\User;
use App\Models\Unidade;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MaloteEnvioNaoConformidade extends Model
{
    protected $table = 'malote_envio_nao_conformidades';

    protected $fillable = [
        'malote_id',
        'unidade_responsavel_id',
        'status',
        'motivo',
        'resposta',
        'usuario_registro_id',
        'usuario_resolucao_id',
        'data_resolucao',
    ];

    protected function casts(): array
    {
        return [
            'unidade_responsavel_id' => 'integer',
            'data_resolucao' => 'datetime',
        ];
    }

    public function malote(): BelongsTo
    {
        return $this->belongsTo(MaloteEnvio::class, 'malote_id');
    }

    public function unidadeResponsavel(): BelongsTo
    {
        return $this->belongsTo(Unidade::class, 'unidade_responsavel_id', 'idunidade');
    }

    public function usuarioRegistro(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_registro_id', 'id');
    }

    public function usuarioResolucao(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_resolucao_id', 'id');
    }

    public function historico(): HasMany
    {
        return $this->hasMany(MaloteEnvioNaoConformidadeMovimentacao::class, 'nao_conformidade_id')
            ->orderBy('created_at');
    }
}
