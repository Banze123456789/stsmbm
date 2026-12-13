<?php
namespace App\Models\Kanban;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cartao extends Model
{
    use SoftDeletes;

    protected $table = 'kanban_cartoes';

    protected $fillable = [
        'quadro_id',
        'coluna_id',
        'titulo',
        'descricao',
        'prioridade',
        'status',
        'ordem',
        'data_inicio',
        'data_vencimento',
        'concluido_em',
        'criado_por',
        'alterado_por',
    ];

    protected function casts(): array
    {
        return [
            'ordem' => 'integer',
            'data_inicio' => 'datetime',
            'data_vencimento' => 'datetime',
            'concluido_em' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    /**
     * Quadro ao qual o cartão pertence.
     */
    public function quadro(): BelongsTo
    {
        return $this->belongsTo(
            Quadro::class,
            'quadro_id'
        );
    }

    /**
     * Coluna atual do cartão.
     */
    public function coluna(): BelongsTo
    {
        return $this->belongsTo(
            Coluna::class,
            'coluna_id'
        );
    }

    /**
     * Usuários responsáveis pelo cartão.
     */
    public function responsaveis(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'kanban_cartao_responsaveis',
            'cartao_id',
            'usuario_id'
        )
            ->withPivot('atribuido_por')
            ->withTimestamps();
    }

    /**
     * Comentários do cartão.
     */
    public function comentarios(): HasMany
    {
        return $this->hasMany(
            Comentario::class,
            'cartao_id'
        );
    }

    /**
     * Checklists do cartão.
     */
    public function checklists(): HasMany
    {
        return $this->hasMany(
            Checklist::class,
            'cartao_id'
        )->orderBy('ordem');
    }

    /**
     * Anexos do cartão.
     */
    public function anexos(): HasMany
    {
        return $this->hasMany(
            Anexo::class,
            'cartao_id'
        );
    }

    /**
     * Histórico de movimentações e alterações.
     */
    public function historicos(): HasMany
    {
        return $this->hasMany(
            Historico::class,
            'cartao_id'
        )->latest();
    }

    /**
     * Usuário que criou o cartão.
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
