<?php

namespace App\Models\PainelChamador;

use Illuminate\Database\Eloquent\Model;

class PainelSetorEspecialidade extends Model
{
   // public $timestamps = false;
    protected $table = 'painel_setoresespecialidades';
    //protected $primaryKey = 'id_protese_plano';
 //   public $incrementing = true;
    protected $fillable = ['idunidade', 'nome'
    
    ];
}
