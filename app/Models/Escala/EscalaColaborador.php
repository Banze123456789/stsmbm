<?php

namespace App\Models\Escala;

use App\Models\Colaboradores;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EscalaColaborador extends Model
{
    protected $table = 'escala_12x36_colaboradores';

    protected $fillable = [
        'usuario_id',
        'id_colab',
        'turno',
        'equipe',
        'tipo_escala',
        'telefone',
        'data_inicio',
        'status_inicio',
        'perfil_acesso',
        'data_fim',
        'ativo',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'data_inicio' => 'date',
        'data_fim' => 'date',
        'ativo' => 'boolean',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id', 'id');
    }

    public function colaborador(): BelongsTo
    {
        return $this->belongsTo(Colaboradores::class, 'id_colab', 'id_colab');
    }

    public function folgas(): HasMany
    {
        return $this->hasMany(EscalaFolga::class, 'escala_colaborador_id');
    }
    // ESCALA12X36_FOLGUISTA_COBERTURA_V1_5_7
    public function isFolguista(): bool
    {
        return $this->tipo_escala === 'folguista';
    }

    public function coberturasComoFolguista(): HasMany
    {
        return $this->hasMany(EscalaCobertura::class, 'folguista_id');
    }

    public function coberturasComoSubstituido(): HasMany
    {
        return $this->hasMany(EscalaCobertura::class, 'substituido_id');
    }

}
