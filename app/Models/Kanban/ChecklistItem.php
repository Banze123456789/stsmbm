<?php
namespace App\Models\Kanban;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChecklistItem extends Model
{
    protected $table = 'kanban_checklist_itens';

    protected $fillable = [
        'checklist_id',
        'descricao',
        'ordem',
        'concluido',
        'concluido_por',
        'concluido_em',
        'criado_por',
    ];

    protected function casts(): array
    {
        return [
            'ordem' => 'integer',
            'concluido' => 'boolean',
            'concluido_em' => 'datetime',
        ];
    }

    /**
     * Checklist à qual o item pertence.
     */
    public function checklist(): BelongsTo
    {
        return $this->belongsTo(
            Checklist::class,
            'checklist_id'
        );
    }

    /**
     * Usuário que concluiu o item.
     */
    public function concluidoPor(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'concluido_por'
        );
    }

    /**
     * Usuário que criou o item.
     */
    public function criador(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'criado_por'
        );
    }
}
