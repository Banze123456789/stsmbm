<?php

namespace App\Models\Escala;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EscalaCobertura extends Model
{
    protected $table = 'escala_12x36_coberturas';

    protected $fillable = [
        'folguista_id',
        'substituido_id',
        'folga_id',
        'data',
        'equipe',
        'motivo',
        'created_by',
    ];

    protected $casts = [
        'data' => 'date',
    ];

    public function folguista(): BelongsTo
    {
        return $this->belongsTo(EscalaColaborador::class, 'folguista_id');
    }

    public function substituido(): BelongsTo
    {
        return $this->belongsTo(EscalaColaborador::class, 'substituido_id');
    }

    public function folga(): BelongsTo
    {
        return $this->belongsTo(EscalaFolga::class, 'folga_id');
    }
}
