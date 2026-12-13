<?php
namespace App\Models\Kanban;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Coluna extends Model
{
    protected $table = 'kanban_colunas';

    protected $fillable = [
        'quadro_id',
        'nome',
        'cor',
        'ordem',
        'concluida',
        'ativo',
    ];

    protected function casts(): array
    {
        return [
            'ordem' => 'integer',
            'concluida' => 'boolean',
            'ativo' => 'boolean',
        ];
    }

    /**
     * Quadro ao qual a coluna pertence.
     */
    public function quadro(): BelongsTo
    {
        return $this->belongsTo(
            Quadro::class,
            'quadro_id'
        );
    }

    /**
     * Cartões pertencentes à coluna.
     */
    public function cartoes(): HasMany
    {
        return $this->hasMany(
            Cartao::class,
            'coluna_id'
        )->orderBy('ordem');
    }
}
