<?php

namespace App\Models\Malote;

use App\Models\Colaboradores;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProtocoloTransporteMovimentacao extends Model
{
    protected $table = 'protocolo_transporte_movimentacoes';

    protected $fillable = [
        'transporte_fisico_id',
        'protocolo_id',
        'numero_protocolo',
        'acao',
        'status_anterior',
        'status_novo',
        'palete_numero',
        'usuario_id',
        'usuario_nome',
        'colaborador_recebedor_id',
        'cpf_recebedor',
        'nome_recebedor',
        'observacao',
        'data_movimentacao',
    ];

    protected function casts(): array
    {
        return [
            'data_movimentacao' => 'datetime',
        ];
    }

    public function transporteFisico(): BelongsTo
    {
        return $this->belongsTo(
            ProtocoloTransporteFisico::class,
            'transporte_fisico_id'
        );
    }

    public function protocolo(): BelongsTo
    {
        return $this->belongsTo(ProtocoloEnvio::class, 'protocolo_id');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id', 'id');
    }

    public function colaboradorRecebedor(): BelongsTo
    {
        return $this->belongsTo(
            Colaboradores::class,
            'colaborador_recebedor_id',
            'id_colab'
        );
    }
}
