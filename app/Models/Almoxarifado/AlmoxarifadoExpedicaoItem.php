<?php

namespace App\Models\Almoxarifado;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlmoxarifadoExpedicaoItem extends Model
{
    use HasFactory;

    protected $table = 'almoxarifado_expedicao_itens';

    protected $fillable = [
        'expedicao_id',
        'solicitacao_item_id',
        'material_id',
        'quantidade_separada',
        'quantidade_entregue',
        'observacao',
    ];

    protected $casts = [
        'quantidade_separada' => 'integer',
        'quantidade_entregue' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELACIONAMENTOS
    |--------------------------------------------------------------------------
    */

    public function expedicao()
    {
        return $this->belongsTo(
            AlmoxarifadoExpedicao::class,
            'expedicao_id'
        );
    }

    public function solicitacaoItem()
    {
        return $this->belongsTo(
            AlmoxarifadoSolicitacaoItem::class,
            'solicitacao_item_id'
        );
    }

    public function material()
    {
        return $this->belongsTo(
            AlmoxarifadoMaterial::class,
            'material_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */

    public function getQuantidadePendenteAttribute()
    {
        return max(
            0,
            $this->quantidade_separada - $this->quantidade_entregue
        );
    }

    public function getFoiEntregueAttribute()
    {
        return $this->quantidade_entregue >= $this->quantidade_separada;
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopePendentes($query)
    {
        return $query->whereColumn(
            'quantidade_entregue',
            '<',
            'quantidade_separada'
        );
    }

    public function scopeEntregues($query)
    {
        return $query->whereColumn(
            'quantidade_entregue',
            '>=',
            'quantidade_separada'
        );
    }
}