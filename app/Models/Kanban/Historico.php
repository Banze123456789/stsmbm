<?php
namespace App\Models\Kanban;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Historico extends Model
{
    protected $table = 'kanban_historicos';

    protected $fillable = [
        'cartao_id',
        'usuario_id',
        'acao',
        'descricao',
        'dados_anteriores',
        'dados_novos',
    ];

    protected function casts(): array
    {
        return [
            'dados_anteriores' => 'array',
            'dados_novos' => 'array',
        ];
    }

    /**
     * Cartão relacionado ao histórico.
     */
    public function cartao(): BelongsTo
    {
        return $this->belongsTo(
            Cartao::class,
            'cartao_id'
        );
    }

    /**
     * Usuário que realizou a ação.
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'usuario_id'
        );
    }
}
