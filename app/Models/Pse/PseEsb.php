<?php

namespace App\Models\Pse;

use Illuminate\Database\Eloquent\Model;

class PseEsb extends Model
{
    protected $table = 'pse_esb';

    protected $fillable = [
        'descricao',
        'ativo'
    ];

    protected $casts = [
        'ativo' => 'boolean',
    ];

    public function avaliacoes()
    {
        return $this->hasMany(PseAvaliacao::class, 'id_esb');
    }
}