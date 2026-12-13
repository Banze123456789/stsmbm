<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unidade extends Model
{
       public $timestamps = false;
       protected $table = 'unidades';
       protected $primaryKey = 'idunidade';
       public $incrementing = true;

       protected $casts = [
           'is_cta' => 'boolean',
           'apagado' => 'boolean',
       ];
       protected $fillable = ['idunidade', 'unidade', 'cnes', 
       'apagado','coordenadoria', 'supervisao', 'endereco', 
       'cep',  'telefone', 'email','idservico','id_sts',
        'os','responsavel',
       'is_cta', 'centro_custo', 'cod_servico'
       ];
}
