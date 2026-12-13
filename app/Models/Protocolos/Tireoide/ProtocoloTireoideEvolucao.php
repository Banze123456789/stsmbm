<?php

namespace App\Models\Protocolos\Tireoide;

use App\Models\Colaboradores;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProtocoloTireoideEvolucao extends Model
{
    protected $table = 'protocolo_tireoide_evolucoes';

    protected $fillable = [
        'id_protocolo_tireoide_acompanhamento',
        'usuarios_id',
        'unidades_id',
        'id_colab',
        'evolucao',
    ];

    public function acompanhamento(): BelongsTo
    {
        return $this->belongsTo(
            ProtocoloTireoideAcompanhamento::class,
            'id_protocolo_tireoide_acompanhamento'
        );
    }

    public function profissional(): BelongsTo
    {
        return $this->belongsTo(Colaboradores::class, 'id_colab', 'id_colab');
    }
}
