<?php

namespace App\Models\Almoxarifado;

use App\Models\Unidade;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlmoxarifadoSolicitacao extends Model
{
    use HasFactory;

    protected $table = 'almoxarifado_solicitacoes';

    protected $fillable = [
        'numero',
        'usuario_id',
        'idunidade',
        'status',
        'observacao',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELACIONAMENTOS
    |--------------------------------------------------------------------------
    */

    public function unidade()
    {
        return $this->belongsTo(
            Unidade::class,
            'idunidade',
            'idunidade'
        );
    }

        public function solicitante()
        {
            return $this->belongsTo(
                User::class,
                'usuario_id'
            );
        }

    public function itens()
    {
        return $this->hasMany(
            AlmoxarifadoSolicitacaoItem::class,
            'solicitacao_id'
        );
    }
  

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopePendentes($query)
    {
        return $query->where('status', 'PENDENTE');
    }

    public function scopeAprovadas($query)
    {
        return $query->where('status', 'APROVADA');
    }

    public function scopeAtendidas($query)
    {
        return $query->where('status', 'EXPEDIDA');
    }

    public function scopePesquisar($query, $pesquisa)
    {
        if (!$pesquisa) {
            return $query;
        }

        return $query->where(function ($q) use ($pesquisa) {

            $q->where('numero', 'ILIKE', "%{$pesquisa}%")
              ->orWhereHas('unidade', function ($u) use ($pesquisa) {

                    $u->where('unidade', 'ILIKE', "%{$pesquisa}%");

              });

        });
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */

    public function getTotalItensAttribute()
    {
        return $this->itens->count();
    }

    public function getTotalSolicitadoAttribute()
    {
        return $this->itens->sum('quantidade_solicitada');
    }

    public function expedicao()
    {
        return $this->hasOne(
            AlmoxarifadoExpedicao::class,
            'solicitacao_id'
        );
    }
}