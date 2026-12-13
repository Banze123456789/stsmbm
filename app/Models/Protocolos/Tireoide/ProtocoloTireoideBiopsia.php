<?php

namespace App\Models\Protocolos\Tireoide;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProtocoloTireoideBiopsia extends Model
{
    protected $table = 'protocolo_tireoide_biopsias';

    protected $fillable = [
        'id_protocolo_tireoide_acompanhamento',
        'usuarios_id',
        'unidades_id',
        'data_agendamento',
        'data_retirada_guia',
        'realizou_biopsia',
        'motivo_nao_realizacao',
        'observacao',
    ];

    protected $casts = [
        'data_agendamento' => 'datetime',
        'data_retirada_guia' => 'datetime',
        'realizou_biopsia' => 'boolean',
    ];

    public function acompanhamento(): BelongsTo
    {
        return $this->belongsTo(
            ProtocoloTireoideAcompanhamento::class,
            'id_protocolo_tireoide_acompanhamento'
        );
    }
}
