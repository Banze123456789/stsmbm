<?php

namespace App\Models\Malote;

use App\Models\User;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CtaSetorRecebimento extends Model
{
    use HasFactory;

    protected $table = 'malote_cta_setores_recebimento';

    protected $fillable = [
        'nome',
        'email',
        'descricao',
        'ativo',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'ativo' => 'boolean',
        ];
    }

    public function usuarios(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'malote_cta_setores_usuarios',
            'setor_id',
            'usuario_id'
        )->withTimestamps();
    }

    public function protocolos(): HasMany
    {
        return $this->hasMany(ProtocoloEnvio::class, 'setor_cta_id');
    }

    public function malotes(): HasMany
    {
        return $this->hasMany(MaloteEnvio::class, 'setor_cta_id');
    }

    public function criador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function atualizador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }
}
