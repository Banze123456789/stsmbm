<?php

namespace App\Models\Malote;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProtocoloEnvioItem extends Model
{
    use HasFactory;

    protected $table = 'malote_protocolo_itens';

    protected $fillable = [
        'protocolo_id',
        'descricao',
        'categoria_id',
        'tipo_item_id',
        'observacao_catalogo',
        'conforme',
        'observacao_conferencia',
        'usuario_conferencia_id',
        'data_conferencia',
        'conforme_cta',
        'observacao_conferencia_cta',
        'usuario_conferencia_cta_id',
        'data_conferencia_cta',
    ];

    protected function casts(): array
    {
        return [
            'conforme' => 'boolean',
            'data_conferencia' => 'datetime',
            'conforme_cta' => 'boolean',
            'data_conferencia_cta' => 'datetime',
        ];
    }

    public function protocolo(): BelongsTo
    {
        return $this->belongsTo(ProtocoloEnvio::class, 'protocolo_id');
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(MaloteCategoriaItem::class, 'categoria_id');
    }

    public function tipoItem(): BelongsTo
    {
        return $this->belongsTo(MaloteTipoItem::class, 'tipo_item_id');
    }

    public function usuarioConferencia(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_conferencia_id', 'id');
    }

    public function usuarioConferenciaCta(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_conferencia_cta_id', 'id');
    }

    public function naoConformidades(): HasMany 
    {
        return $this->hasMany(ProtocoloEnvioNaoConformidade::class, 'item_id');
    }
}
