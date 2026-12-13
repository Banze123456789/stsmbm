<?php

namespace App\Models\Protocolos;

use Illuminate\Database\Eloquent\Model;

class ProtocolosUsuarioAcesso extends Model
{
    protected $table = 'protocolos_usuarios_acessos';

    protected $fillable = [
        'protocolos_usuario_id',
        'protocolo',
        'acesso',
    ];

    /**
     * Usuário da permissão.
     */
    public function protocoloUsuario()
    {
        return $this->belongsTo(
            ProtocolosUsuario::class,
            'protocolos_usuario_id'
        );
    }
}