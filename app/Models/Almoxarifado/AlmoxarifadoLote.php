<?php

namespace App\Models\Almoxarifado;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class AlmoxarifadoLote extends Model
{
    use HasFactory;

    protected $table = 'almoxarifado_lotes';

    protected $fillable = [
        'material_id',
        'fornecedor_id',
        'nota_fiscal',
        'pedido_compra',
        'data_entrada',
        'quantidade',
        'saldo',
        'valor_unitario',
        'observacao',
        'usuario_id',
    ];

    protected $casts = [
        'data_entrada'   => 'date',
        'valor_unitario' => 'decimal:2',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELACIONAMENTOS
    |--------------------------------------------------------------------------
    */

    public function material()
    {
        return $this->belongsTo(AlmoxarifadoMaterial::class, 'material_id');
    }

    public function fornecedor()
    {
        return $this->belongsTo(AlmoxarifadoFornecedor::class, 'fornecedor_id');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function movimentacoes()
    {
        return $this->hasMany(AlmoxarifadoMovimentacao::class, 'lote_id');
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopeComSaldo($query)
    {
        return $query->where('saldo', '>', 0);
    }

    public function scopeDoMaterial($query, $materialId)
    {
        if ($materialId) {
            $query->where('material_id', $materialId);
        }

        return $query;
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */

    public function getValorTotalAttribute()
    {
        if (!$this->valor_unitario) {
            return 0;
        }

        return $this->quantidade * $this->valor_unitario;
    }
}