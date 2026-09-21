<?php

namespace App\Models\Transportes;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Motorista extends Model
{
    use HasFactory;

    protected $table = 'transportes_motoristas';

    protected $fillable = [
        'nome',
        'telefone',
        'cnh',
        'validade_cnh',
        'tipo',
        'ativo',
    ];

    protected $casts = [
        'ativo' => 'boolean',
        'validade_cnh' => 'date',
    ];

    public function agendamentos()
    {
        return $this->hasMany(Agendamento::class, 'motorista_id');
    }
}