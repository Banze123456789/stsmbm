<?php

namespace App\Models\Pse;

use Illuminate\Database\Eloquent\Model;

class PseConsolidadoEscola extends Model
{
    protected $table = 'pse_consolidado_escolas';


    protected $fillable = [

        'ano',

        'mes',

        'idescola',

        'idunidade',


        // Equipe Saúde Bucal

        'cd_sem_auxiliar',

        'cd_asb',

        'cd_asb_tsb',


        // Grupos realizados

        'grupo_pais',

        'grupo_professores',

        'grupo_funcionarios',

        'grupo_alunos',


        // Procedimentos coletivos

        'escovacao_supervisionada',

        'aplicacao_fluor_gel',


        // Controle

        'usuario_id'

    ];



    public function escola()
    {
        return $this->belongsTo(
            \App\Models\Escola::class,
            'idescola'
        );
    }


    public function unidade()
    {
        return $this->belongsTo(
            \App\Models\Unidade::class,
            'idunidade',
            'idunidade'
        );
    }
    

}