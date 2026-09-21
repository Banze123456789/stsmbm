<?php

namespace App\Models\PainelChamador;

use Illuminate\Database\Eloquent\Model;

class PainelStatusAtendimento extends Model
{
    protected $table = 'painel_status_atendimentos';
    
    protected $fillable = [
        'nome',
        'cor'
    ];

}