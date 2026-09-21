<?php

namespace App\Models\Almoxarifado;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AlmoxarifadoFornecedor extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'almoxarifado_fornecedores';

    protected $fillable = [
        'razao_social',
        'nome_fantasia',
        'cnpj',
        'contato',
        'telefone',
        'email',
        'observacao',
        'ativo',
    ];

    protected $casts = [
        'ativo' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopeAtivos($query)
    {
        return $query->where('ativo', true);
    }

    public function scopePesquisar($query, $pesquisa)
    {
        if (!$pesquisa) {
            return $query;
        }

        return $query->where(function ($q) use ($pesquisa) {

            $q->where('razao_social', 'ILIKE', "%{$pesquisa}%")
              ->orWhere('nome_fantasia', 'ILIKE', "%{$pesquisa}%")
              ->orWhere('cnpj', 'ILIKE', "%{$pesquisa}%");

        });
    }
}