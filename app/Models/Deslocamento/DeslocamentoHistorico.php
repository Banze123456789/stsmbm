<?php
namespace App\Models\Deslocamento;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeslocamentoHistorico extends Model
{
    protected $table = 'deslocamento_historicos';

    protected $primaryKey = 'id';

    public const UPDATED_AT = null;

    protected $fillable = [
        'deslocamento_id',
        'usuario_id',
        'acao',
        'descricao',
        'dados',
    ];

    protected $casts = [
        'dados' => 'array',
        'created_at' => 'datetime',
    ];

    public function deslocamento(): BelongsTo
    {
        return $this->belongsTo(
            DeslocamentoRegistro::class,
            'deslocamento_id',
            'id'
        );
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'usuario_id',
            'id'
        );
    }
}
