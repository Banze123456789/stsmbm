<?php

namespace App\Models\BancoDente;

use Illuminate\Database\Eloquent\Model;

class BancoDentePermissao extends Model
{
    protected $table = 'banco_dentes_permissoes';

    protected $fillable = [
        'idusuario',
        'ativo',
    ];

    protected $casts = [
        'ativo' => 'boolean',
    ];
}
