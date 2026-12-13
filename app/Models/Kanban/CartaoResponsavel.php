<?php
namespace App\Models\Kanban;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartaoResponsavel extends Model
{
    protected $table = 'kanban_cartao_responsaveis';

    protected $fillable = [
        'cartao_id',
        'usuario_id',
        'atribuido_por',
    ];

    /**
     * Cartão ao qual o responsável está vinculado.
     */
    public function cartao(): BelongsTo
    {
        return $this->belongsTo(
            Cartao::class,
            'cartao_id'
        );
    }

    /**
     * Profissional responsável pelo cartão.
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'usuario_id'
        );
    }

    /**
     * Usuário que atribuiu a responsabilidade.
     */
    public function atribuidoPor(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'atribuido_por'
        );
    }
}
