<?php

namespace App\Models\Malote;

use App\Models\User;
use App\Models\Unidade;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProtocoloEnvio extends Model
{
    use HasFactory;

    protected $table = 'malote_protocolos';

    protected $fillable = [
        'numero_protocolo',
        'unidade_origem_id',
        'unidade_destino_id',
        'unidade_recebimento_atual_id',
        'setor_cta_id',
        'profissional_cta_id',
        'aos_cuidados_de',
        'status',
        'observacao',
        'lacre',
        'usuario_criacao_id',
        'usuario_atualizacao_id',
        'data_envio',
        'data_recebimento',
        'data_conclusao',
    ];

    protected function casts(): array
    {
        return [
            'unidade_origem_id' => 'integer',
            'unidade_destino_id' => 'integer',
            'unidade_recebimento_atual_id' => 'integer',
            'data_envio' => 'datetime',
            'data_recebimento' => 'datetime',
            'data_conclusao' => 'datetime',
        ];
    }

    public function unidadeOrigem(): BelongsTo
    {
        return $this->belongsTo(Unidade::class, 'unidade_origem_id', 'idunidade');
    }

    public function unidadeDestino(): BelongsTo
    {
        return $this->belongsTo(Unidade::class, 'unidade_destino_id', 'idunidade');
    }

    public function unidadeRecebimentoAtual(): BelongsTo
    {
        return $this->belongsTo(Unidade::class, 'unidade_recebimento_atual_id', 'idunidade');
    }

    public function setorCta(): BelongsTo
    {
        return $this->belongsTo(CtaSetorRecebimento::class, 'setor_cta_id');
    }

    public function profissionalCta(): BelongsTo
    {
        return $this->belongsTo(User::class, 'profissional_cta_id', 'id');
    }

    public function criador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_criacao_id', 'id');
    }

    public function atualizador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_atualizacao_id', 'id');
    }

    public function itens(): HasMany
    {
        return $this->hasMany(ProtocoloEnvioItem::class, 'protocolo_id');
    }

    public function movimentacoes(): HasMany
    {
        return $this->hasMany(ProtocoloEnvioMovimentacao::class, 'protocolo_id')
            ->orderBy('data_movimentacao');
    }

    public function naoConformidades(): HasMany
    {
        return $this->hasMany(ProtocoloEnvioNaoConformidade::class, 'protocolo_id');
    }

    public function malotes(): BelongsToMany
    {
        return $this->belongsToMany(
            MaloteEnvio::class, 
            'malote_envio_protocolos',
            'protocolo_id',
            'malote_id'
        )->withTimestamps();
    }
}
