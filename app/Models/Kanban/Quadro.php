<?php

namespace App\Models\Kanban;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quadro extends Model
{
    protected $table = 'kanban_quadros';

    protected $fillable = [
        'equipe_id',
        'nome',
        'descricao',
        'cor',
        'ordem',
        'ativo',
        'criado_por',
        'alterado_por',
    ];

    protected function casts(): array
    {
        return [
            'ordem' => 'integer',
            'ativo' => 'boolean',
        ];
    }

    public function equipe(): BelongsTo
    {
        return $this->belongsTo(Equipe::class, 'equipe_id');
    }

    public function colunas(): HasMany
    {
        return $this->hasMany(Coluna::class, 'quadro_id')->orderBy('ordem');
    }

    public function cartoes(): HasMany
    {
        return $this->hasMany(Cartao::class, 'quadro_id');
    }

    public function acessosUsuarios(): HasMany
    {
        return $this->hasMany(QuadroUsuario::class, 'quadro_id');
    }

    public function criador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'criado_por');
    }

    public function alteradoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'alterado_por');
    }
}
