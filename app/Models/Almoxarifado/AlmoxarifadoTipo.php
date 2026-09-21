<?php

namespace App\Models\Almoxarifado;



use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AlmoxarifadoTipo extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'almoxarifado_tipos';

    protected $fillable = [
        'nome',
        'descricao',
        'ativo',
    ];

    protected $casts = [
        'ativo' => 'boolean',
    ];

    public function materiais()
    {
        return $this->hasMany(AlmoxarifadoMaterial::class, 'tipo_id');
    }
    public function scopeAtivos($query)
    {
        return $query->where('ativo', true);
    }

    public function scopePesquisar($query, $pesquisa)
    {
        if (!$pesquisa) {
            return $query;
        }

        return $query->where('nome', 'ILIKE', "%{$pesquisa}%");
    }
}