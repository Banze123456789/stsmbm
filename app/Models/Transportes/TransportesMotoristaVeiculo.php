<?php

namespace App\Models\Transportes;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransportesMotoristaVeiculo extends Model
{
    protected $table = 'transportes_motoristas_veiculos';

    protected $fillable = [
        'motorista_id',
        'veiculo_id',
        'data_inicio',
        'data_fim',
        'ativo',
        'observacao',
    ];

    protected $casts = [
        'data_inicio' => 'date',
        'data_fim' => 'date',
        'ativo' => 'boolean',
    ];

    public function motorista(): BelongsTo
    {
        return $this->belongsTo(
            Motorista::class,
            'motorista_id'
        );
    }

    public function veiculo(): BelongsTo
    {
        return $this->belongsTo(
            Veiculo::class,
            'veiculo_id'
        );
    }
}