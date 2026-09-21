<?php

namespace App\Models\Votacao;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class VotacaoComissaoUsuario extends Model
{
    use HasFactory;

    protected $table = 'votacao_comissao_usuarios';

    protected $fillable = [
        'usuarios_id',
        'ativo',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'ativo' => 'boolean',
    ];
}