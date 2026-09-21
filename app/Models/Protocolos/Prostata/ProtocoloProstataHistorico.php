<?php

namespace App\Models\Protocolos\Prostata;

use App\Models\Colaboradores;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProtocoloProstataHistorico extends Model
{
    protected $table = 'protocolo_prostata_historicos';

    protected $fillable = [
        'id_protocolo_prostata_acompanhamento',
        'usuarios_id',
        'unidades_id',
        'id_colab',
        'etapa',
        'dados',
    ];

    protected $casts = [
        'dados' => 'array',
    ];

    public function acompanhamento(): BelongsTo
    {
        return $this->belongsTo(
            ProtocoloProstataAcompanhamento::class,
            'id_protocolo_prostata_acompanhamento'
        );
    }

    public function profissional(): BelongsTo
    {
        return $this->belongsTo(
            Colaboradores::class,
            'id_colab',
            'id_colab'
        );
    }
}
