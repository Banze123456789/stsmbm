<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProteseOcorrenciaRepeticao extends Model
{
    public $timestamps = false;
    protected $table = 'proteses_ocorrencia_repeticao';
    protected $primaryKey = 'id_protese_ocorrencia_repeticao';
    public $incrementing = true;
    protected $fillable = ['id_protese_ocorrencia_repeticao', 'descricao', 'ativo'
    
    ];
}
