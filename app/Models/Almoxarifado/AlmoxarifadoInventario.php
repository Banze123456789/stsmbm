<?php

namespace App\Models\Almoxarifado;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class AlmoxarifadoInventario extends Model
{
    use HasFactory;


    protected $table = 'almoxarifado_inventarios';


    protected $fillable = [

        'usuario_id',
        'descricao',
        'status',
        'data_abertura',
        'data_finalizacao',

    ];



    protected $casts = [

        'data_abertura' => 'datetime',

        'data_finalizacao' => 'datetime',

    ];



    /*
    |--------------------------------------------------------------------------
    | RELACIONAMENTOS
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
            AlmoxarifadoInventarioItem::class,
            'inventario_id'
        );

    }



    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */


    public function scopeAbertos($query)
    {

        return $query->whereIn(
            'status',
            [
                'Aberto',
                'Em contagem'
            ]
        );

    }
    public function historicos()
    {

        return $this->hasMany(
            AlmoxarifadoInventarioHistorico::class,
            'inventario_id'
        )
        ->orderByDesc('id');

    }

}