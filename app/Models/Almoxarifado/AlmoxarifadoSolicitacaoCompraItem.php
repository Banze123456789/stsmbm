<?php

namespace App\Models\Almoxarifado;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class AlmoxarifadoSolicitacaoCompraItem extends Model
{

    use HasFactory;



    protected $table = 'almoxarifado_solicitacao_compra_itens';



    protected $fillable = [

    'solicitacao_compra_id',

    'material_id',

    'quantidade_sugerida',

    'quantidade_solicitada',

    'percentual',

    'observacao',

    'nome_snapshot',

    'marca_snapshot',

    'modelo_snapshot',

    'total_consumo_material',

    'descricao_fornecedor',

    'valor_unitario',

    'valor_total',

    'numero_solicitacao_compra',

    'em_estoque',

    'nota_fiscal',
    
    'unidade_snapshot',

    'centro_custo_snapshot',
    'origem',
    'alteracao_manual',
    'alterado_em',
    'alterado_por',


];



    protected $casts = [

        'quantidade_sugerida' => 'integer',

        'quantidade_solicitada' => 'integer',

        'percentual' => 'decimal:2',

        'alteracao_manual' => 'boolean',

        'alterado_em' => 'datetime',

    ];




    /*
    |--------------------------------------------------------------------------
    | Relacionamentos
    |--------------------------------------------------------------------------
    */


    public function solicitacao()
    {

        return $this->belongsTo(

            AlmoxarifadoSolicitacaoCompra::class,

            'solicitacao_compra_id'

        );

    }





    public function material()
    {

        return $this->belongsTo(

            AlmoxarifadoMaterial::class,

            'material_id'

        );

    }


}