<?php

namespace App\Models\Almoxarifado;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\User;


class AlmoxarifadoSolicitacaoCompra extends Model
{

    use HasFactory;


    protected $table = 'almoxarifado_solicitacoes_compra';



    protected $fillable = [

        'mes',

        'ano',

        'usuario_id',

        'status',

        'observacao',
        'aprovado_por',
        'aprovado_em',
        'reprovado_por',
        'reprovado_em',
        'motivo_reprovacao',

    ];



    protected $casts = [

        'mes' => 'integer',

        'ano' => 'integer',

        'aprovado_em' => 'datetime',

        'reprovado_em' => 'datetime',

    ];



    /*
    |--------------------------------------------------------------------------
    | Relacionamentos
    |--------------------------------------------------------------------------
    */


    public function usuario()
    {

        return $this->belongsTo(
            User::class,
            'usuario_id'
        );

    }



    public function itens()
    {

        return $this->hasMany(

            AlmoxarifadoSolicitacaoCompraItem::class,

            'solicitacao_compra_id'

        );

    }
    public function aprovador()
    {
        return $this->belongsTo(
            \App\Models\User::class,
            'aprovado_por'
        );
    }



    public function reprovador()
    {
        return $this->belongsTo(
            \App\Models\User::class,
            'reprovado_por'
        );
    }


}