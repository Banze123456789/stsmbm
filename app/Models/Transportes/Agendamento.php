<?php

namespace App\Models\Transportes;

use Illuminate\Database\Eloquent\Model;
use App\Models\Transportes\Solicitacao;
use App\Models\Transportes\Veiculo;
use App\Models\Transportes\Motorista;
use App\Models\User;

class Agendamento extends Model
{
    protected $table = 'transportes_agendamentos';


    protected $fillable = [

        'solicitacao_id',

        'veiculo_id',

        'motorista_id',

        'motoboy_id',

        'id_usuario_agendou',

        'inicio',

        'fim',

        'observacao',

        'ativo',

        'status',

        'motivo_cancelamento',

        'cancelado_por',

        'cancelado_em',

    ];


    protected $casts = [

        'inicio' => 'datetime',

        'fim' => 'datetime',

        'ativo' => 'boolean',

    ];


    /*
    |--------------------------------------------------------------------------
    | Solicitação
    |--------------------------------------------------------------------------
    */

    public function solicitacao()
    {
        return $this->belongsTo(
            Solicitacao::class,
            'solicitacao_id'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Veículo
    |--------------------------------------------------------------------------
    */

    public function veiculo()
    {
        return $this->belongsTo(
            Veiculo::class,
            'veiculo_id'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Motorista
    |--------------------------------------------------------------------------
    */

    public function motorista()
    {
        return $this->belongsTo(
            Motorista::class,
            'motorista_id'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Motoboy
    |--------------------------------------------------------------------------
    */

    public function motoboy()
    {
        return $this->belongsTo(
            Motorista::class,
            'motoboy_id'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Usuário que realizou o agendamento
    |--------------------------------------------------------------------------
    */

    public function usuarioAgendou()
    {
        return $this->belongsTo(
            User::class,
            'id_usuario_agendou'
        );
    }
}