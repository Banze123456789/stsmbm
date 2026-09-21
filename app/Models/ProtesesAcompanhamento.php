<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProtesesAcompanhamento extends Model
{
    public $timestamps = false;
    protected $table = 'proteses_acompanhamento';
    protected $primaryKey = 'id_protese_acompanhamento';
    public $incrementing = true;
    protected $fillable = ['id_protese_acompanhamento', 'id_protese_plano', 'id_protese_servico','id_protese_ocorrencia',
    'data_retirada', 'data_entrega','acontento','observacao','ativo','id_colab','data_cadastro','cod_protese_lab','data_update','id_sisusuario_update', 
    'id_protese_ocorrencia_repeticao'
    
    ];
}
