<?php

namespace App\Models\Escala;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EscalaFolga extends Model
{
    protected $table = 'escala_12x36_folgas';

    protected $fillable = [
        'escala_colaborador_id',
        'data',
        'status',
        'confirmada_em',
        'confirmada_por',
    ];

    protected $casts = [
        'data' => 'date',
        'confirmada_em' => 'datetime',
    ];

    public function escalaColaborador(): BelongsTo
    {
        return $this->belongsTo(EscalaColaborador::class, 'escala_colaborador_id');
    }
}
