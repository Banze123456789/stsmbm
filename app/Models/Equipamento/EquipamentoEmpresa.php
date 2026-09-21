<?php

namespace App\Models\Equipamento;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class EquipamentoEmpresa extends Model
{

    use HasFactory;



    protected $table = 'equipamento_empresas';




    protected $fillable = [

        'razao_social',

        'nome_fantasia',

        'cnpj',

        'contato',

        'telefone',

        'email',

        'observacao',

        'ativo',

        'created_by',

        'updated_by'

    ];







    protected $casts = [

        'ativo' => 'boolean',

    ];

}