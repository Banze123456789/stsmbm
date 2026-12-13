<?php
namespace App\Models\Deslocamento;
use App\Models\User;
use App\Models\Unidade;
use App\Models\Colaboradores;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DeslocamentoRegistro extends Model
{
    use SoftDeletes;
    protected $table = 'deslocamento_registros';

    protected $primaryKey = 'id';

    protected $fillable = [
        'usuario_id',
        'id_colab',
        'unidade_origem_id',
        'unidade_destino_id',
        'tipo_deslocamento',
        'numero_chamado',
        'motivo',
        'saida_em',
        'chegada_em',
        'chegada_confirmada_por',
        'status',
    ];

    protected $casts = [
        'saida_em' => 'datetime',
        'chegada_em' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id', 'id');
    }

    public function colaborador(): BelongsTo
    {
        return $this->belongsTo(
            Colaboradores::class,
            'id_colab',
            'id_colab'
        );
    }

    public function unidadeOrigem(): BelongsTo
    {
        return $this->belongsTo(
            Unidade::class,
            'unidade_origem_id',
            'idunidade'
        );
    }

    public function unidadeDestino(): BelongsTo
    {
        return $this->belongsTo(
            Unidade::class,
            'unidade_destino_id',
            'idunidade'
        );
    }

    public function chegadaConfirmadaPor(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'chegada_confirmada_por',
            'id'
        );
    }

    public function historicos(): HasMany
    {
        return $this->hasMany(
            DeslocamentoHistorico::class,
            'deslocamento_id',
            'id'
        )->orderBy('created_at', 'desc');
    }
}
