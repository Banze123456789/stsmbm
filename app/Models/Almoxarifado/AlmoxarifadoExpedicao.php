<?php

namespace App\Models\Almoxarifado;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlmoxarifadoExpedicao extends Model
{
    use HasFactory;

    protected $table = 'almoxarifado_expedicoes';

    protected $fillable = [
        'solicitacao_id',
        'usuario_id',
        'status',
        'data_separacao',
        'data_entrega',
        'observacao',
    ];

    protected $casts = [
        'data_separacao' => 'datetime',
        'data_entrega'   => 'datetime',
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
            AlmoxarifadoExpedicaoItem::class,
            'expedicao_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopePendentes($query)
    {
        return $query->where('status', 'Pendente');
    }

    public function scopeSeparando($query)
    {
        return $query->where('status', 'Separando');
    }

    public function scopeSeparadas($query)
    {
        return $query->where('status', 'Separada');
    }

    public function scopeEntregues($query)
    {
        return $query->where('status', 'Entregue');
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */

    public function getTotalSeparadoAttribute()
    {
        return $this->itens->sum('quantidade_separada');
    }

    public function getTotalEntregueAttribute()
    {
        return $this->itens->sum('quantidade_entregue');
    }

}