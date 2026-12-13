<?php

namespace App\Models\AtividadesExternas;

use Illuminate\Database\Eloquent\Model;

class AtividadeExternaConfiguracao extends Model
{
    protected $table = 'atividades_externas_configuracoes';
 
    protected $fillable = [ 
        'dias_cadastro_retroativo',
        'dias_edicao',
        'dias_exclusao',
    ];

    public static function atual(): self
    {
        return static::firstOrCreate(
            ['id' => 1],
            [
                'dias_cadastro_retroativo' => 7,
                'dias_edicao' => 7,
                'dias_exclusao' => 7,
            ] 
        );
    }
}
