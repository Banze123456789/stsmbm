<?php

namespace App\Models\Almoxarifado;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Models\Almoxarifado\AlmoxarifadoTipo;
use App\Models\Almoxarifado\AlmoxarifadoLote;
use App\Models\Almoxarifado\AlmoxarifadoSolicitacaoItem;


class AlmoxarifadoMaterial extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'almoxarifado_materiais';

    protected $fillable = [
        'tipo_id',
        'codigo',
        'nome',
        'marca',
        'modelo',
        'part_number',
        'unidade_medida',
        'estoque_minimo',
        'estoque_maximo',
        'descricao',
        'controla_estoque',
        'ativo',
    ];

    protected $casts = [
        'controla_estoque' => 'boolean',
        'ativo'             => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELACIONAMENTOS
    |--------------------------------------------------------------------------
    */

    public function tipo()
    {
        return $this->belongsTo(AlmoxarifadoTipo::class, 'tipo_id');
    }

    public function lotes()
    {
        return $this->hasMany(AlmoxarifadoLote::class, 'material_id');
    }

    public function solicitacaoItens()
    {
        return $this->hasMany(AlmoxarifadoSolicitacaoItem::class, 'material_id');
    }

 

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopeAtivos($query)
    {
        return $query->where('ativo', true);
    }

    public function scopeControlaEstoque($query)
    {
        return $query->where('controla_estoque', true);
    }

    public function scopePesquisar($query, $pesquisa)
    {
        if (!$pesquisa) {
            return $query;
        }

        return $query->where(function ($q) use ($pesquisa) {

            $q->where('nome', 'ILIKE', "%{$pesquisa}%")
              ->orWhere('marca', 'ILIKE', "%{$pesquisa}%")
              ->orWhere('modelo', 'ILIKE', "%{$pesquisa}%")
              ->orWhere('codigo', 'ILIKE', "%{$pesquisa}%")
              ->orWhere('part_number', 'ILIKE', "%{$pesquisa}%");

        });
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */

    public function getDescricaoCompletaAttribute()
    {
        return collect([
            $this->nome,
            $this->marca,
            $this->modelo,
        ])
        ->filter()
        ->implode(' - ');
    }

    public function getNomeCompletoAttribute()
    {
        return $this->descricao_completa;
    }

    /*
    |--------------------------------------------------------------------------
    | MÉTODOS
    |--------------------------------------------------------------------------
    */

    public function saldoAtual()
    {
        return (int) $this->lotes()->sum('saldo');
    }

    public function estoqueAbaixoMinimo()
    {
        return $this->saldoAtual() < $this->estoque_minimo;
    }
}