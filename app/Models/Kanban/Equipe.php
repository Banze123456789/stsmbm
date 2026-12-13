<?php
namespace App\Models\Kanban;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Equipe extends Model
{
    protected $table = 'kanban_equipes';

    protected $fillable = [
        'nome',
        'descricao',
        'ativo',
        'criado_por',
        'alterado_por',
    ];

    protected function casts(): array
    {
        return [
            'ativo' => 'boolean',
        ];
    }

    /**
     * Usuários vinculados à equipe.
     */
    public function usuarios(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'kanban_equipe_usuarios',
            'equipe_id',
            'usuario_id'
        )
            ->withPivot([
                'perfil',
                'ativo',
                'adicionado_por',
            ])
            ->withTimestamps();
    }

    /**
     * Usuários com vínculo ativo na equipe.
     */
    public function usuariosAtivos(): BelongsToMany
    {
        return $this->usuarios()
            ->wherePivot('ativo', true);
    }

    /**
     * Quadros pertencentes à equipe.
     */
    public function quadros(): HasMany
    {
        return $this->hasMany(
            Quadro::class,
            'equipe_id'
        );
    }

    /**
     * Usuário que criou a equipe.
     */
    public function criador(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'criado_por'
        );
    }

    /**
     * Usuário que realizou a última alteração.
     */
    public function alteradoPor(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'alterado_por'
        );
    }
}
