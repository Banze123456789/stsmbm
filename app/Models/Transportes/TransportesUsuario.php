<?php

namespace App\Models\Transportes;

use Illuminate\Database\Eloquent\Model;

class TransportesUsuario extends Model
{
    protected $table = 'transportes_usuarios';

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