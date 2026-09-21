<?php

namespace App\Models\Transportes;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class SolicitacaoAnexo extends Model
{
    protected $table = 'transportes_solicitacao_anexos';

    protected $fillable = [
        'solicitacao_id',
        'nome_original',
        'caminho',
        'mime_type',
        'tamanho',
        'id_usuario',
    ];

    protected $casts = [
        'tamanho' => 'integer',
    ];

    protected $appends = [
        'tamanho_formatado',
    ];

    public function solicitacao()
    {
        return $this->belongsTo(
            Solicitacao::class,
            'solicitacao_id'
        );
    }

    public function usuario()
    {
        return $this->belongsTo(
            User::class,
            'id_usuario'
        );
    }

    public function getTamanhoFormatadoAttribute(): string
    {
        $bytes = (int) $this->tamanho;

        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2, ',', '.') . ' GB';
        }

        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2, ',', '.') . ' MB';
        }

        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 2, ',', '.') . ' KB';
        }

        return $bytes . ' B';
    }
}
