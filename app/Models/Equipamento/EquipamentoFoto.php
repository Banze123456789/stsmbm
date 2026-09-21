<?php

namespace App\Models\Equipamento;

use Illuminate\Database\Eloquent\Model;
use App\Models\Equipamento\EquipamentoAtendimento;

class EquipamentoFoto extends Model
{

    protected $table = 'equipamento_fotos';


    protected $fillable = [

        'equipamento_atendimentos_id',
        'arquivo',
        'ativo',
        'created_by',
        'updated_by',

    ];


    public function atendimento()
    {
        return $this->belongsTo(
            EquipamentoAtendimento::class,
            'equipamento_atendimentos_id',
            'id'
        );
    }
}