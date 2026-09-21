<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProtesesPlano extends Model
{
    public $timestamps = false;
    protected $table = 'proteses_plano';
    protected $primaryKey = 'id_protese_plano';
    public $incrementing = true;
    protected $fillable = ['id_protese_plano', 'id_paciente', 'id_unidade','id_protese_tipo',
    'id_protese_arcada', 'quantidade','ativo','datacadastro','plano_concluido','data_update','id_sisusuario_update'
    
    ];
}
