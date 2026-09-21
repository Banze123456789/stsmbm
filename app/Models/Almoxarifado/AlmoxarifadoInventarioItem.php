<?php

namespace App\Models\Almoxarifado;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class AlmoxarifadoInventarioItem extends Model
{
    use HasFactory;


    protected $table = 'almoxarifado_inventario_itens';



    protected $fillable = [

        'inventario_id',

        'material_id',

        'lote_id',

        'saldo_sistema',

        'quantidade_contada',

        'diferenca',

        'observacao',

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



    public function material()
    {

        return $this->belongsTo(
            AlmoxarifadoMaterial::class,
            'material_id'
        );

    }



    public function lote()
    {

        return $this->belongsTo(
            AlmoxarifadoLote::class,
            'lote_id'
        );

    }



}