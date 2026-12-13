<?php

namespace App\Models\AtividadesExternas;

use App\Models\Unidade;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AtividadeExterna extends Model
{
    use SoftDeletes;

    protected $table = 'atividades_externas';

    protected $fillable = [
        'unidade_id',
        'idusuario',
        'tipo_atividade', 
        'descricao_atividade',
        'instituicao_responsavel',
        'outra_instituicao',
        'data',  
        'periodo',
        'hora_inicio',
        'hora_fim',
        'contabiliza_deslocamento',
        'hora_saida_unidade',
        'hora_chegada_local',
        'hora_saida_local',
        'hora_retorno_unidade',
    ];

    protected $casts = [
        'data' => 'date',
        'contabiliza_deslocamento' => 'boolean',
        'deleted_at' => 'datetime',
    ];

    /**
     * Unidade responsável pela atividade.
     */
    public function unidade()
    {
        return $this->belongsTo(
            Unidade::class,
            'unidade_id',
            'idunidade'
        );
    }

    /**
     * Usuário que cadastrou a atividade.
     */
    public function usuario()
    {
        return $this->belongsTo(
            User::class,
            'idusuario',
            'id'
        );
    }

    /**
     * Participantes da atividade.
     */
    public function participantes()
    {
        return $this->hasMany(
            AtividadeExternaColaborador::class,
            'atividade_externa_id',
            'id'
        );
    }
}