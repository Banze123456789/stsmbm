<?php

namespace App\Models\Protocolos\Prostata;

use App\Models\Colaboradores;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProtocoloProstataEvolucao extends Model
{
    protected $table = 'protocolo_prostata_evolucoes';

    protected $fillable = [
        'id_protocolo_prostata_acompanhamento',
        'usuarios_id',
        'unidades_id',
        'id_colab',
        'evolucao',
    ];

    /**
     * Acompanhamento do Protocolo de Próstata.
     */
    public function acompanhamento(): BelongsTo
    {
        return $this->belongsTo(
            ProtocoloProstataAcompanhamento::class,
            'id_protocolo_prostata_acompanhamento'
        );
    }

    /**
     * Profissional responsável pela evolução.
     */
    public function profissional(): BelongsTo
    {
        return $this->belongsTo(
            Colaboradores::class,
            'id_colab',
            'id_colab'
        );
    }
}