<?php

namespace App\Models\Almoxarifado;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;


class AlmoxarifadoInventarioHistorico extends Model
{
    use HasFactory;


    protected $table = 'almoxarifado_inventario_historicos';



    protected $fillable = [

        'inventario_id',

        'usuario_id',

        'acao',

        'descricao',

    ];



    /*
    |--------------------------------------------------------------------------
    | RELACIONAMENTOS
    |--------------------------------------------------------------------------
    */


    public function inventario()
    {

        return $this->belongsTo(
            AlmoxarifadoInventario::class,
            'inventario_id'
        );

    }



    public function usuario()
    {

        return $this->belongsTo(
            User::class,
            'usuario_id'
        );

    }

}