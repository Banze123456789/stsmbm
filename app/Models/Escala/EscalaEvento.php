<?php

namespace App\Models\Escala;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EscalaEvento extends Model
{
    protected $table = 'escala_12x36_eventos';

    protected $fillable = [
        'escala_colaborador_id',
        'tipo',
        'data_inicio',
        'data_fim',
        'observacao',
        'ativo',
        'criado_por',
    ];

    protected $casts = [
        'data_inicio' => 'date',
        'data_fim' => 'date',
        'ativo' => 'boolean',
    ];

    public function escalaColaborador(): BelongsTo
    {
        return $this->belongsTo(EscalaColaborador::class, 'escala_colaborador_id');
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
