<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FuncaoColaborador extends Model
{
    protected $table = 'funcoes_colaboradores';

    protected $primaryKey = 'id_funcao';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'descricao',
        'ativo',
    ];

    protected $casts = [
        'ativo' => 'boolean',
    ];
}