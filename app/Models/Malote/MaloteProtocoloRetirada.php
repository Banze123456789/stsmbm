<?php

namespace App\Models\Malote;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaloteProtocoloRetirada extends Model
{
    protected $table = 'malote_protocolo_retiradas';

    protected $fillable = [
        'protocolo_id',
        'setor_id',
        'cpf_retirada',
        'nome_retirada',
        'usuario_registro_id',
        'data_retirada',
    ];

    protected function casts(): array
    {
        return [
            'protocolo_id' => 'integer',
            'setor_id' => 'integer',
            'usuario_registro_id' => 'integer',
            'data_retirada' => 'datetime',
        ];
    }

    public function protocolo(): BelongsTo
    {
        return $this->belongsTo(ProtocoloEnvio::class, 'protocolo_id');
    }

    public function setor(): BelongsTo
    {
        return $this->belongsTo(CtaSetorRecebimento::class, 'setor_id');
    }

    public function usuarioRegistro(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_registro_id', 'id');
    }
}