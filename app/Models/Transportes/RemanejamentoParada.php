<?php

namespace App\Models\Transportes;

use Illuminate\Database\Eloquent\Model;
use App\Models\Unidade;

class RemanejamentoParada extends Model
{
    protected $table = 'transportes_remanejamento_paradas';

    protected $fillable = [
        'solicitacao_id',
        'ordem',
        'idunidade',
        'local',
    ];

    protected $casts = [
        'ordem' => 'integer',
        'idunidade' => 'integer',
    ];

    /**
     * Solicitação de Remanejamento à qual a parada pertence.
     */
    public function solicitacao()
    {
        return $this->belongsTo(
            Solicitacao::class,
            'solicitacao_id'
        );
    }

    /**
     * Unidade da parada, quando cadastrada no sistema.
     */
    public function unidade()
    {
        return $this->belongsTo(
            Unidade::class,
            'idunidade',
            'idunidade'
        );
    }
}