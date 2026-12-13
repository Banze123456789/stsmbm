<?php

namespace App\Models\AtividadesExternas;

use App\Models\Colaboradores;
use Illuminate\Database\Eloquent\Model;

class AtividadeExternaColaborador extends Model
{
    protected $table = 'atividade_externa_colaboradores';

    protected $fillable = [
        'atividade_externa_id',
        'colaborador_id',
    ];

    /**
     * Atividade externa.
     */
    public function atividade()
    { 
        return $this->belongsTo(
            AtividadeExterna::class,
            'atividade_externa_id',
            'id'
        );
    }

    /**
     * Colaborador participante.
     */
    public function colaborador()
    {
        return $this->belongsTo(
            Colaboradores::class,
            'colaborador_id',
            'id_colab'
        );
    }
}