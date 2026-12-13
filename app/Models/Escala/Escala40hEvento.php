<?php

namespace App\Models\Escala;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Escala40hEvento extends Model
{
    protected $table = 'escala_40h_eventos';

    protected $fillable = [
        'escala40h_colaborador_id',
        'tipo',
        'data_inicio',
        'data_fim',
        'observacao',
        'criado_por',
    ];

    protected $casts = [
        'data_inicio' => 'date',
        'data_fim' => 'date',
    ];

    public function colaboradorEscala(): BelongsTo
    {
        return $this->belongsTo(Escala40hColaborador::class, 'escala40h_colaborador_id');
    }

    public function getCodigoAttribute(): string
    {
        return match ($this->tipo) {
            'bh' => 'BH',
            'ferias' => 'FER',
            'afastamento' => 'AF',
            default => '?',
        };
    }

    public function getRotuloAttribute(): string
    {
        return match ($this->tipo) {
            'bh' => 'Banco de Horas',
            'ferias' => 'Férias',
            'afastamento' => 'Afastamento',
            default => 'Ocorrência',
        };
    }
}
