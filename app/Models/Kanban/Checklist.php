<?php
namespace App\Models\Kanban;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Checklist extends Model
{
    protected $table = 'kanban_checklists';

    protected $fillable = [
        'cartao_id',
        'titulo',
        'ordem',
        'criado_por',
    ];

    protected function casts(): array
    {
        return [
            'ordem' => 'integer',
        ];
    }

    /**
     * Cartão ao qual a checklist pertence.
     */
    public function cartao(): BelongsTo
    {
        return $this->belongsTo(
            Cartao::class,
            'cartao_id'
        );
    }

    /**
     * Itens da checklist.
     */
    public function itens(): HasMany
    {
        return $this->hasMany(
            ChecklistItem::class,
            'checklist_id'
        )->orderBy('ordem');
    }

    /**
     * Usuário que criou a checklist.
     */
    public function criador(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'criado_por'
        );
    }
}
