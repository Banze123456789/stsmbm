<?php

namespace App\Models\Transportes;

use Illuminate\Database\Eloquent\Model;

class Viagem extends Model
{

    protected $table = 'transportes_viagens';


    protected $fillable = [

        'data_viagem',
        'status',
        'observacao',
        'usuario_criacao',

    ];



    /*
    |--------------------------------------------------------------------------
    | Solicitações vinculadas
    |--------------------------------------------------------------------------
    */

   public function solicitacoes()
{

    return $this->belongsToMany(

        Solicitacao::class,

        'transportes_viagem_solicitacoes',

        'viagem_id',

        'solicitacao_id'

    )

    ->withPivot(

        'quantidade_passageiros',

        'trecho_id'

    )

    ->withTimestamps();

}

    /*
    |--------------------------------------------------------------------------
    | Trechos da viagem
    |--------------------------------------------------------------------------
    */

    public function trechos()
    {

        return $this->hasMany(

            ViagemTrecho::class,

            'viagem_id'

        );

    }


}