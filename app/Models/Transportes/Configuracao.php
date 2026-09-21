<?php

namespace App\Models\Transportes;

use Illuminate\Database\Eloquent\Model;

class Configuracao extends Model
{
    protected $table = 'transportes_configuracoes';


    protected $fillable = [
        'chave',
        'valor',
        'descricao',
        'ativo'
    ];


    protected $casts = [
        'ativo' => 'boolean'
    ];
}