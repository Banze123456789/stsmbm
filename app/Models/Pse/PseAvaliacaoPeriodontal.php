<?php

namespace App\Models\Pse;

use Illuminate\Database\Eloquent\Model;

class PseAvaliacaoPeriodontal extends Model
{
    protected $table = 'pse_avaliacoes_periodontal';

    protected $fillable = [

        'pse_avaliacao_id',

        'dp16',
        'dp11',
        'dp24',
        'dp44',
        'dp31',
        'dp36',

        'p_perio'

    ];

    public function avaliacao()
    {
        return $this->belongsTo(PseAvaliacao::class, 'pse_avaliacao_id');
    }
}