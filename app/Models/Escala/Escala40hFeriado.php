<?php

namespace App\Models\Escala;

use Illuminate\Database\Eloquent\Model;

class Escala40hFeriado extends Model
{
    protected $table = 'escala_40h_feriados';

    protected $fillable = [
        'data',
        'nome',
        'criado_por',
    ];

    protected $casts = [
        'data' => 'date',
    ];
}
