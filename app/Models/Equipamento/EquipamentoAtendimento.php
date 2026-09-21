<?php

namespace App\Models\Equipamento;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Unidade;


class EquipamentoAtendimento extends Model
{

    use HasFactory;



    protected $table = 'equipamento_atendimentos';




    protected $fillable = [

        'equipamento_id',

        'unidade_origem_id',

        'unidade_destino_id',

        'equipamento_empresa_id',

        'usuarios_id',

        'patrimonio',

        'numero_serie',

        'data_entrada',

        'data_finalizacao',

        'problema',

        'solucao',

        'observacao',

        'ativo',

        'created_by',

        'updated_by'

    ];







    /**
     * Equipamento
     */
    public function equipamento()
    {

        return $this->belongsTo(

            Equipamento::class,

            'equipamento_id'

        );

    }







    /**
     * Empresa responsável
     */
    public function empresa()
    {

        return $this->belongsTo(

            EquipamentoEmpresa::class,

            'equipamento_empresa_id'

        );

    }








    /**
     * Histórico de movimentações
     */
    public function movimentacoes()
    {

        return $this->hasMany(

            EquipamentoMovimentacao::class,

            'equipamento_atendimento_id'

        );

    }








    /**
     * Fotos do atendimento
     */
    public function fotos()
    {
        return $this->hasMany(
            EquipamentoFoto::class,
            'equipamento_atendimentos_id',
            'id'
        );
    }






    /**
     * Usuário responsável
     */
    public function usuario()
    {

        return $this->belongsTo(

            User::class,

            'usuarios_id'

        );

    }








    /**
     * Unidade origem
     */
    public function unidadeOrigem()
    {

        return $this->belongsTo(

            Unidade::class,

            'unidade_origem_id',

            'idunidade'

        );

    }








    /**
     * Unidade destino
     */
    public function unidadeDestino()
    {

        return $this->belongsTo(

            Unidade::class,

            'unidade_destino_id',

            'idunidade'

        );

    }








    /**
     * Última movimentação
     */
    public function ultimaMovimentacao()
    {

        return $this->hasOne(

            EquipamentoMovimentacao::class,

            'equipamento_atendimento_id'

        )
        ->latestOfMany();

    }








    /**
     * Entrega para unidade
     */
    public function entrega()
    {

        return $this->hasOne(

                EquipamentoMovimentacao::class,

                'equipamento_atendimento_id',

                'id'

            )

            ->where(

                'equipamento_status_id',

                8

            )

            ->orderBy(

                'data_movimentacao',

                'desc'

            );

    }


}