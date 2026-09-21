<?php

namespace App\Models\Equipamento;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Unidade;

class EquipamentoMovimentacao extends Model
{

    use HasFactory;



    protected $table = 'equipamento_movimentacoes';




    protected $fillable = [


        'equipamento_atendimento_id',

        'equipamento_status_id',
        
        'equipamento_empresa_id',

        'usuarios_id',

        'observacao',

        'foto',

        'data_movimentacao',

        'ativo',

        'created_by',

        'updated_by'


    ];







    protected $casts = [


        'ativo' => 'boolean',


        'data_movimentacao' => 'datetime',


    ];










    /**
     * Atendimento relacionado
     */
    public function atendimento()
    {

        return $this->belongsTo(

            EquipamentoAtendimento::class,

            'equipamento_atendimento_id'

        );

    }









    /**
     * Status da movimentação
     */
    public function status()
    {

        return $this->belongsTo(

            EquipamentoStatus::class,

            'equipamento_status_id'

        );

    }









    /**
     * Usuário que realizou a movimentação
     */
    public function usuario()
    {

        return $this->belongsTo(

            User::class,

            'usuarios_id'

        );

    }
    public function empresa()
    {
        return $this->belongsTo(
            EquipamentoEmpresa::class,
            'equipamento_empresa_id'
        );
    }
    public function unidadeDestino()
    {
        return $this->belongsTo(
            Unidade::class,
            'unidade_destino_id',
            'idunidade'
        );
    }


}