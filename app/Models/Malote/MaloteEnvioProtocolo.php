<?php

namespace App\Models\Malote;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class MaloteEnvioProtocolo extends Pivot
{
    protected $table = 'malote_envio_protocolos';

    public $incrementing = true;

    public $timestamps = true;

    protected $fillable = [
        'malote_id',
        'protocolo_id',
    ];

    public function malote(): BelongsTo
    {
        return $this->belongsTo(MaloteEnvio::class, 'malote_id');
    }

    public function protocolo(): BelongsTo
    {
        return $this->belongsTo(ProtocoloEnvio::class, 'protocolo_id');
    }
}
