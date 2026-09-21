<?php

namespace App\Models\Almoxarifado;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlmoxarifadoSolicitacaoItem extends Model
{
    use HasFactory;

    protected $table = 'almoxarifado_solicitacao_itens';

    protected $fillable = [
        'solicitacao_id',
        'material_id',
        'quantidade_solicitada',
        'quantidade_aprovada',
        'quantidade_expedida',
        'quantidade_estornada',
        'observacao',
    ];

    protected $casts = [
        'quantidade_solicitada' => 'integer',
        'quantidade_aprovada'   => 'integer',
        'quantidade_expedida'   => 'integer',
        'quantidade_estornada'  => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELACIONAMENTOS
    |--------------------------------------------------------------------------
    */

    public function solicitacao()
    {
        return $this->belongsTo(
            AlmoxarifadoSolicitacao::class,
            'solicitacao_id'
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
            $this->quantidade_aprovada - $this->quantidade_expedida
        );
    }

    public function getFoiAtendidoAttribute()
    {
        return $this->quantidade_expedida >= $this->quantidade_aprovada;
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopePendentes($query)
    {
        return $query->whereColumn(
            'quantidade_expedida',
            '<',
            'quantidade_aprovada'
        );
    }
    public function expedicao()
    {
        return $this->hasOne(
            AlmoxarifadoExpedicao::class,
            'solicitacao_id'
        );
    }
   

}