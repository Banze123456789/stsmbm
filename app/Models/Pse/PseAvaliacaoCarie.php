<?php

namespace App\Models\Pse;

use Illuminate\Database\Eloquent\Model;

class PseAvaliacaoCarie extends Model
{
    protected $table = 'pse_avaliacoes_caries';

    protected $fillable = [

        'pse_avaliacao_id',

        'a',
        'bd',
        'bp',
        'cd',
        'cp',
        'dd',
        'dp',
        'ed',
        'ep',
        'fd',
        'fp',
        'gd',
        'gp',

        'risco'

    ];

    public function avaliacao()
    {
        return $this->belongsTo(PseAvaliacao::class, 'pse_avaliacao_id');
    }
}