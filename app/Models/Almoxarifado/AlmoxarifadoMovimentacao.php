<?php

namespace App\Models\Almoxarifado;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Unidade;

class AlmoxarifadoMovimentacao extends Model
{

    protected $table = 'almoxarifado_movimentacoes';


    protected $fillable = [

        'lote_id',
        'usuario_id',
        'idunidade',
        'tipo',
        'quantidade',
        'saldo_anterior',
        'saldo_posterior',
        'origem',
        'origem_id',
        'observacao',

    ];



    public function lote()
    {
        return $this->belongsTo(
            AlmoxarifadoLote::class,
            'lote_id'
        );
    }



    public function usuario()
    {
        return $this->belongsTo(
            User::class,
            'usuario_id'
        );
    }



    public function unidade()
    {
        return $this->belongsTo(
            Unidade::class,
            'idunidade',
            'idunidade'
        );
    }

}