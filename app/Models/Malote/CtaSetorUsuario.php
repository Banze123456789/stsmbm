<?php

namespace App\Models\Malote;

use App\Models\User;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class CtaSetorUsuario extends Pivot
{
    protected $table = 'malote_cta_setores_usuarios';

    protected $primaryKey = null;

    public $incrementing = false;

    public $timestamps = true;

    protected $fillable = [
        'setor_id',
        'usuario_id',
    ];

    public function setor(): BelongsTo
    {
        return $this->belongsTo(CtaSetorRecebimento::class, 'setor_id');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id', 'id');
    }
}
