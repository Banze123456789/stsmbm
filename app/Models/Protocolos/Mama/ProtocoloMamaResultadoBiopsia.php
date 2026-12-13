<?php

namespace App\Models\Protocolos\Mama;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProtocoloMamaResultadoBiopsia extends Model
{
    protected $table = 'protocolo_mama_resultados_biopsia';

    protected $fillable = [
        'protocolo_mama_acompanhamento_id',
        'data_resultado',
        'status',
        'descrever_resultado',
        'tempo_recebimento_resultado',
        'usuarios_id',
    ];

    protected $casts = [
        'data_resultado' => 'date',
        'tempo_recebimento_resultado' => 'integer',
    ];

    public function acompanhamento(): BelongsTo
    {
        return $this->belongsTo(
            ProtocoloMamaAcompanhamento::class,
            'protocolo_mama_acompanhamento_id'
        );
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(
            \App\Models\User::class,
            'usuarios_id'
        );
    }
}