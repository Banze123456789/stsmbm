<?php

namespace App\Models\ReservaSalas;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class ReservaSalaPermissao extends Model
{
    protected $table = 'reserva_sala_permissoes';

    protected $fillable = [
        'idusuario',
        'ativo',
    ];

    protected $casts = [
        'ativo' => 'boolean',
    ];

    public function usuario()
    {
        return $this->belongsTo(
            User::class,
            'idusuario',
            'id'
        );
    }
}