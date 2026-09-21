<?php

namespace App\Models\PainelChamador;

use Illuminate\Database\Eloquent\Model;

class PainelGuiche extends Model
{
     // public $timestamps = false;
    protected $table = 'painel_guiches';
    //protected $primaryKey = 'id_protese_plano';
 //   public $incrementing = true;
    protected $fillable = ['painel_setoresespecialidades_id', 'nome', 'ativo'
    
    ];

}
