<?php

namespace App\Models\Protocolos\Prostata;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProtocoloProstataRegulacaoContato extends Model
{
    protected $table = 'protocolo_prostata_regulacao_contatos';

    protected $fillable = [
        'id_protocolo_prostata_acompanhamento',
        'usuarios_id',
        'unidades_id',
        'tipo_contato',
        'detalhe_contato',
        'status_contato',
        'confirmado_por',
        'observacao',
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