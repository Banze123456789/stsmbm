<?php

namespace App\Models\Transportes;

use Illuminate\Database\Eloquent\Model;

class ViagemTrecho extends Model
{
    protected $table = 'transportes_viagem_trechos';


    protected $fillable = [

        'viagem_id',

        'tipo',

        'origem',

        'destino',

        'hora_saida',

        'hora_chegada',

        'veiculo_id',

        'motorista_id',

        'motoboy_id',

        'observacao',

    ];


    /*
    |--------------------------------------------------------------------------
    | Viagem
    |--------------------------------------------------------------------------
    */

    public function viagem()
    {
        return $this->belongsTo(
            Viagem::class,
            'viagem_id'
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
}