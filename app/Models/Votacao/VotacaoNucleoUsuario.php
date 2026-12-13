<?php

namespace App\Models\Votacao;

use Illuminate\Database\Eloquent\Model;

class VotacaoNucleoUsuario extends Model
{
    protected $table = 'votacao_nucleo_usuarios';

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