<?php

namespace App\Models\Pse;

use App\Models\Colaboradores;
use App\Models\Escola;
use App\Models\Paciente;
use App\Models\Unidade;
use Illuminate\Database\Eloquent\Model;

class PseAvaliacao extends Model
{
    protected $table = 'pse_avaliacoes';

    protected $fillable = [

        'idunidade',
        'idescola',
        'idcolaborador',
        'idpaciente',
        'id_esb',

        'tipo',
        'turma',
        'periodo',

        'tcle',
        'realizou_triagem',

        'sangramento',
        'pd',
        'pp',
        'todos_permanentes_perdidos',

        'ca_boca',
        'condicao_oclusal',
        'necessidade_protese',

        'risco',
        'tecido_mole',

        'verniz_fluor',
        'recebeu_art',

        'qtd_art',
        'qtd_cariostatico',
        'qtd_selante',

        'encaminhado_ubs',
        'ti_tc_escolar',

        'data_avaliacao',
        'observacao',
        'id_sisusuario',
        'ativo',
        'idade_avaliacao'

    ];

    protected $casts = [

        'tcle' => 'boolean',
        'realizou_triagem' => 'boolean',
        'sangramento' => 'boolean',
        'todos_permanentes_perdidos' => 'boolean',
        'verniz_fluor' => 'boolean',
        'recebeu_art' => 'boolean',
        'encaminhado_ubs' => 'boolean',
        'ti_tc_escolar' => 'boolean',
        'ativo' => 'boolean',

        'data_avaliacao' => 'date',

    ];

    /*
    |--------------------------------------------------------------------------
    | Relacionamentos
    |--------------------------------------------------------------------------
    */

    public function unidade()
    {
        return $this->belongsTo(Unidade::class, 'idunidade', 'idunidade');
    }

    public function escola()
    {
        return $this->belongsTo(Escola::class, 'idescola');
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'idpaciente', 'idpaciente');
    }

    public function colaborador()
    {
        return $this->belongsTo(Colaboradores::class, 'idcolaborador', 'id_colab');
    }


    public function carie()
    {
        return $this->hasOne(PseAvaliacaoCarie::class, 'pse_avaliacao_id');
    }

    public function periodontal()
    {
        return $this->hasOne(PseAvaliacaoPeriodontal::class, 'pse_avaliacao_id');
    }

}