<?php

namespace App\Models\PainelChamador;

use Illuminate\Database\Eloquent\Model;

class PainelFilaAtendimento extends Model
{
     // public $timestamps = false;
    protected $table = 'painel_fila_atendimentos';
    //protected $primaryKey = 'id_protese_plano';
    //   public $incrementing = true;
    protected $fillable = ['paciente', 'idunidade', 'painel_setoresespecialidades_id','painel_fila_id', 'painel_status_id', 'entrada_em'
    
    ];
}
