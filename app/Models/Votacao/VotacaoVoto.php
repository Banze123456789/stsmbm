<?php

namespace App\Models\Votacao;
use App\Models\User;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VotacaoVoto extends Model
{
    use HasFactory;

    protected $table = 'votacao_votos';

    protected $fillable = [
        'evento_id',
        'candidato_id',
        'tipo_voto',
        'usuario_id',
        'idunidade',
        'ip',
        'dispositivo',
        'sistema_operacional',
        'navegador',
        'email',
        'protocolo',
        'ativo',
    ];

    protected $casts = [
        'ativo' => 'boolean'
    ];

    public function evento()
    {
        return $this->belongsTo(VotacaoEvento::class, 'evento_id');
    }

    public function candidato()
    {
        return $this->belongsTo(VotacaoCandidato::class, 'candidato_id');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
    public function comprovante()
    {
        return $this->hasOne(
            VotacaoComprovante::class,
            'voto_id'
        );
    }
    
}