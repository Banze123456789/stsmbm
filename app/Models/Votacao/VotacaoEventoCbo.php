<?php

namespace App\Models\Votacao;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
class VotacaoEventoCbo extends Model
{
    protected $table = 'votacao_evento_cbos';

    protected $fillable = [
        'evento_id',
        'cbo'
    ];

    
    public function evento()
    {
        return $this->belongsTo(VotacaoEvento::class, 'evento_id');
    }
    public function unidadesPermitidas()
    {
        return $this->hasMany(
            VotacaoEventoUnidade::class,
            'evento_id'
        );
    }

    public function cbosPermitidos()
    {
        return $this->hasMany(
            VotacaoEventoCbo::class,
            'evento_id'
        );
    }
}