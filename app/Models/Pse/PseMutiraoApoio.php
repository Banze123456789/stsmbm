<?php

namespace App\Models\Pse;

use Illuminate\Database\Eloquent\Model;

class PseMutiraoApoio extends Model
{

    protected $table = 'pse_mutirao_apoio';


    protected $fillable = [

        'ano',

        'mes',

        'idunidade',

        'idcolaborador',

        'dentista',

        'quantidade_horas_mutirao',

        'alunos_escovacao_supervisionada',

        'alunos_fluorterapia_gel',

        'usuario_id',

    ];

}