<?php

namespace App\Models\Malote;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaloteTipoItem extends Model
{
    protected $table = 'malote_tipos_itens';

    protected $fillable = [
        'categoria_id',
        'descricao',
        'tipo',
        'observacao',
        'ativo',
    ];

    protected $casts = ['ativo' => 'boolean'];

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(MaloteCategoriaItem::class, 'categoria_id');
    }
}
