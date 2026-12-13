<?php
namespace App\Models\Kanban;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comentario extends Model
{
    use SoftDeletes;

    protected $table = 'kanban_comentarios';

    protected $fillable = [
        'cartao_id',
        'usuario_id',
        'comentario',
        'editado_em',
    ];

    protected function casts(): array
    {
        return [
            'editado_em' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    /**
     * Cartão relacionado ao comentário.
     */
    public function cartao(): BelongsTo
    {
        return $this->belongsTo(
            Cartao::class,
            'cartao_id'
        );
    }

    /**
     * Usuário que escreveu o comentário.
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'usuario_id'
        );
    }
}
