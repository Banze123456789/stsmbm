<?php

namespace App\Models\Malote;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MaloteCategoriaItem extends Model
{
    protected $table = 'malote_categorias_itens';

    protected $fillable = ['nome', 'ativo'];

    protected $casts = ['ativo' => 'boolean'];

    public function itens(): HasMany
    {
        return $this->hasMany(MaloteTipoItem::class, 'categoria_id');
    }
}
