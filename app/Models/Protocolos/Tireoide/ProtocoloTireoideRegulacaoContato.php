<?php

namespace App\Models\Protocolos\Tireoide;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProtocoloTireoideRegulacaoContato extends Model
{
    protected $table = 'protocolo_tireoide_regulacao_contatos';

    protected $fillable = [
        'id_protocolo_tireoide_acompanhamento',
        'usuarios_id',
        'unidades_id',
        'tipo_contato',
        'detalhe_contato',
        'status_contato',
        'confirmado_por',
        'observacao',
    ];

    public function acompanhamento(): BelongsTo
    {
        return $this->belongsTo(
            ProtocoloTireoideAcompanhamento::class,
            'id_protocolo_tireoide_acompanhamento'
        );
    }
}
