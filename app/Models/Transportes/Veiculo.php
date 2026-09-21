<?php

namespace App\Models\Transportes;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Veiculo extends Model
{
    use HasFactory;

    protected $table = 'transportes_veiculos';

    protected $fillable = [
        'descricao',
        'modelo',
        'placa',
        'capacidade',
        'observacao',
        'ativo',
    ];

    protected $casts = [
        'ativo' => 'boolean',
    ];

    public function agendamentos()
    {
        return $this->hasMany(Agendamento::class, 'veiculo_id');
    }
}