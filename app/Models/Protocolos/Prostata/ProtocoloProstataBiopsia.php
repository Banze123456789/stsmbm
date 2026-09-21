<?php

namespace App\Models\Protocolos\Prostata;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProtocoloProstataBiopsia extends Model
{
    protected $table = 'protocolo_prostata_biopsias';

    protected $fillable = [
        'id_protocolo_prostata_acompanhamento',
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

    /**
     * Acompanhamento de próstata relacionado.
     */
    public function acompanhamento(): BelongsTo
    {
        return $this->belongsTo(
            ProtocoloProstataAcompanhamento::class,
            'id_protocolo_prostata_acompanhamento'
        );
    }
}