<?php

namespace App\Models\Malote;

use Illuminate\Database\Eloquent\Model;

class ConfiguracaoBloqueioNaoConformidade extends Model
{
    protected $table = 'malote_configuracoes_bloqueio_nao_conformidades';

    protected $fillable = [
        'ativo',
        'prazo_dias',
        'tipo_contagem',
    ];

    protected $casts = [
        'ativo' => 'boolean',
        'prazo_dias' => 'integer',
    ];
}
