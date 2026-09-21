<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoArcada extends Model
{
    // Define o nome da tabela existente
    protected $table = 'proteses_arcadas';

    // Define a chave primária personalizada
    protected $primaryKey = 'id_protese_arcada';

    // Informe ao Laravel que a chave é autoincremento (serial no Postgres)
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'descricao',
        'quantidade',
        'ativo'
    ];

    // Casts para garantir que os tipos venham tratados
    protected $casts = [
        'ativo' => 'boolean',
        'quantidade' => 'integer',
    ];
}