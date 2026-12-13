<?php

namespace App\Models\BancoDente;

use Illuminate\Database\Eloquent\Model;

class BancoDenteItem extends Model
{
    protected $table = 'banco_dentes_itens';

    protected $fillable = [
        'banco_dente_id',
        'numero_dente',
        'tipo_dente',
        'quadrante',
    ];

    protected $casts = [
        'numero_dente' => 'integer',
        'quadrante' => 'integer',
    ];

    public function bancoDente()
    {
        return $this->belongsTo(BancoDente::class, 'banco_dente_id', 'id');
    }
}
