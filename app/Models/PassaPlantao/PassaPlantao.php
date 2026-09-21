<?php

namespace App\Models\PassaPlantao;

use Illuminate\Database\Eloquent\Model;

class PassaPlantao extends Model
{
    protected $table = 'passaplantao';

    protected $fillable = [
        'usuarios_id',
        'idunidade',
        'descricao',
        'ativo',
        'passaplantao_prioridade_id',
        'foto'
    ];
    public function prioridade()
    {
        return $this->belongsTo(PassaplantaoPrioridade::class, 'passaplantao_prioridade_id');
    }

}