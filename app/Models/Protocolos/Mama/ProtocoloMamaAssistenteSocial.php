<?php

namespace App\Models\Protocolos\Mama;

use Illuminate\Database\Eloquent\Model;

class ProtocoloMamaAssistenteSocial extends Model
{
    protected $table = 'protocolo_mama_assistente_social';

    protected $fillable = [
        'protocolo_mama_acompanhamento_id',
        'tratamento',
        'desfecho',
        'realizado_contato',
        'observacoes',
        'ativo',
        'data_entrada',
        'data_atendimento',
        'usuario_id',
    ];

    protected $casts = [
        'ativo' => 'boolean',
        'data_entrada' => 'datetime',
        'data_atendimento' => 'datetime',
    ];

    public function acompanhamento()
    {
        return $this->belongsTo(
            ProtocoloMamaAcompanhamento::class,
            'protocolo_mama_acompanhamento_id'
        );
    }
}