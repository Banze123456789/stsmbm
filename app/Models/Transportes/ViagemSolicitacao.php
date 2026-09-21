<?php

namespace App\Models\Transportes;

use Illuminate\Database\Eloquent\Model;

class ViagemSolicitacao extends Model
{

    protected $table = 'transportes_viagem_solicitacoes';



    protected $fillable = [

        'viagem_id',

        'trecho_id',

        'solicitacao_id',

        'quantidade_passageiros',

    ];





    public function viagem()
    {

        return $this->belongsTo(

            Viagem::class,

            'viagem_id'

        );

    }






    public function trecho()
    {

        return $this->belongsTo(

            ViagemTrecho::class,

            'trecho_id'

        );

    }






    public function solicitacao()
    {

        return $this->belongsTo(

            Solicitacao::class,

            'solicitacao_id'

        );

    }


}