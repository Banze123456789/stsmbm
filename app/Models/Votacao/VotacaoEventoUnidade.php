<?php

namespace App\Models\Votacao;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
class VotacaoEventoUnidade extends Model
{
    protected $table = 'votacao_evento_unidades';

    protected $fillable = [
        'evento_id',
        'idunidade'
    ];

    public function evento()
    {
        return $this->belongsTo(VotacaoEvento::class, 'evento_id');
    }
}