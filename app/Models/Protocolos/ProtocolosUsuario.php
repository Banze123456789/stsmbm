<?php

namespace App\Models\Protocolos;

use Illuminate\Database\Eloquent\Model;

class ProtocolosUsuario extends Model
{
    protected $table = 'protocolos_usuarios';

    protected $fillable = [
        'usuarios_id',
        'ativo',
        'prostata_nivel',
        'mama_nivel',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'ativo' => 'boolean',
    ];

    /**
     * Acessos aos protocolos deste usuário.
     */
    public function acessos()
    {
        return $this->hasMany(
            ProtocolosUsuarioAcesso::class,
            'protocolos_usuario_id'
        );
    }
}