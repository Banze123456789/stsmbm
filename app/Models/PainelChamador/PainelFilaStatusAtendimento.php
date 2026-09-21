<?php

namespace App\Models\PainelChamador;

use Illuminate\Database\Eloquent\Model;

class PainelFilaStatusAtendimento extends Model
{
     // public $timestamps = false;
    protected $table = 'painel_fila_status_atendimento';
    //protected $primaryKey = 'id_protese_plano';
    //   public $incrementing = true;
    protected $fillable = [
        'painel_fila_atendimentos_id', 
        'painel_status_atendimento_id', 
        'chamado_em',
        'fim_atendimento', 
        'ativo',
        'painel_guiche_id',
        'usuarios_id'
    
    ];
}
