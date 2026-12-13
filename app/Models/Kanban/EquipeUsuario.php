<?php
namespace App\Models\Kanban;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EquipeUsuario extends Model
{
    protected $table = 'kanban_equipe_usuarios';

    protected $fillable = [
        'equipe_id',
        'usuario_id',
        'perfil',
        'ativo',
        'adicionado_por',
    ];

    protected function casts(): array
    {
        return [
            'ativo' => 'boolean',
        ];
    }

    /**
     * Equipe à qual o usuário pertence.
     */
    public function equipe(): BelongsTo
    {
        return $this->belongsTo(
            Equipe::class,
            'equipe_id'
        );
    }

    /**
     * Usuário vinculado à equipe.
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'usuario_id'
        );
    }

    /**
     * Usuário que realizou o vínculo.
     */
    public function adicionadoPor(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'adicionado_por'
        );
    }
}
