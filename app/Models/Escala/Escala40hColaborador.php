<?php

namespace App\Models\Escala;

use App\Models\Colaboradores;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Escala40hColaborador extends Model
{
    protected $table = 'escala_40h_colaboradores';

    protected $fillable = [
        'usuario_id',
        'id_colab',
        'hora_entrada',
        'hora_saida',
        'telefone',
        'ativo',
    ];

    protected $casts = [
        'ativo' => 'boolean',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function colaborador(): BelongsTo
    {
        return $this->belongsTo(Colaboradores::class, 'id_colab', 'id_colab');
    }

    public function eventos(): HasMany
    {
        return $this->hasMany(Escala40hEvento::class, 'escala40h_colaborador_id');
    }
}
