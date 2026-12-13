<?php
namespace App\Models\Kanban;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Anexo extends Model
{
    use SoftDeletes;

    protected $table = 'kanban_anexos';

    protected $fillable = [
        'cartao_id',
        'usuario_id',
        'nome_original',
        'nome_arquivo',
        'caminho',
        'mime_type',
        'tamanho',
    ];

    protected function casts(): array
    {
        return [
            'tamanho' => 'integer',
            'deleted_at' => 'datetime',
        ];
    }

    /**
     * Cartão ao qual o anexo pertence.
     */
    public function cartao(): BelongsTo
    {
        return $this->belongsTo(
            Cartao::class,
            'cartao_id'
        );
    }

    /**
     * Usuário que enviou o arquivo.
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'usuario_id'
        );
    }
}
