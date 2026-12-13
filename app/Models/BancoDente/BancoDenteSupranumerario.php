<?php

namespace App\Models\BancoDente;

use Illuminate\Database\Eloquent\Model;

class BancoDenteSupranumerario extends Model
{
    protected $table = 'banco_dentes_supranumerarios';

    protected $fillable = [
        'banco_dente_id',
        'quadrante',
        'quantidade',
    ];

    protected $casts = [
        'quadrante' => 'integer',
        'quantidade' => 'integer',
    ];

    public function bancoDente()
    {
        return $this->belongsTo(BancoDente::class, 'banco_dente_id', 'id');
    }
}
