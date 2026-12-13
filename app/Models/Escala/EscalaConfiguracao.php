<?php

namespace App\Models\Escala;

use Illuminate\Database\Eloquent\Model;

class EscalaConfiguracao extends Model
{
    protected $table = 'escala_12x36_configuracoes';

    protected $fillable = [
        'turno',
        'hora_inicio',
        'hora_fim',
        'data_base',
        'equipe_base',
        'ativo',
    ];

    protected $casts = [
        'data_base' => 'date',
        'ativo' => 'boolean',
    ];
}
