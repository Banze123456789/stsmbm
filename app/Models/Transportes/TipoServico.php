<?php

namespace App\Models\Transportes;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoServico extends Model
{
    use HasFactory;

    protected $table = 'transportes_tipos_servicos';

    protected $fillable = [
        'descricao',
        'ativo',
    ];

    protected $casts = [
        'ativo' => 'boolean',
    ];

    public function solicitacoes()
    {
        return $this->hasMany(Solicitacao::class, 'tipo_servico_id');
    }
}