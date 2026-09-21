<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unidade extends Model
{
       public $timestamps = false;
       protected $table = 'unidades';
       protected $primaryKey = 'idunidade';
       public $incrementing = true;
       protected $fillable = ['unidade', 'cnes', 'endereco','cep', 
       'telefone', 'email','responsavel','idundiade','idservico',
       'coordenadoria','supervisao','id_sts', 'os', 'centro_custo'
       
       ];
}
