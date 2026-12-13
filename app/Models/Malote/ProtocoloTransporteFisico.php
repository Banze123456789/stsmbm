<?php

namespace App\Models\Malote;

use App\Models\Colaboradores;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProtocoloTransporteFisico extends Model
{
    protected $table = 'protocolo_transporte_fisico';

    protected $fillable = [
        'protocolo_id',
        'numero_protocolo',
        'status',
        'palete_numero',
        'motorista_id',
        'motorista_nome',
        'retirado_em',
        'colaborador_recebedor_id',
        'cpf_recebedor',
        'nome_recebedor',
        'recebido_em',
    ];

    protected function casts(): array
    {
        return [
            'retirado_em' => 'datetime',
            'recebido_em' => 'datetime',
        ];
    }

    public function protocolo(): BelongsTo
    {
        return $this->belongsTo(ProtocoloEnvio::class, 'protocolo_id');
    }

    public function motorista(): BelongsTo
    {
        return $this->belongsTo(User::class, 'motorista_id', 'id');
    }

    public function colaboradorRecebedor(): BelongsTo
    {
        return $this->belongsTo(
            Colaboradores::class,
            'colaborador_recebedor_id',
            'id_colab'
        );
    }

    public function movimentacoes(): HasMany
    {
        return $this->hasMany(
            ProtocoloTransporteMovimentacao::class,
            'transporte_fisico_id'
        )->orderBy('data_movimentacao');
    }
}
