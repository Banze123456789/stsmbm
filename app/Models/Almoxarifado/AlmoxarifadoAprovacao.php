<?php

namespace App\Models\Almoxarifado;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlmoxarifadoAprovacao extends Model
{
    use HasFactory;

    protected $table = 'almoxarifado_aprovacoes';

    protected $fillable = [
        'solicitacao_id',
        'usuario_id',
        'status',
        'observacao',
        'data_aprovacao',
    ];

    protected $casts = [
        'data_aprovacao' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELACIONAMENTOS
    |--------------------------------------------------------------------------
    */

    public function solicitacao()
    {
        return $this->belongsTo(
            AlmoxarifadoSolicitacao::class,
            'solicitacao_id'
        );
    }

    public function usuario()
    {
        return $this->belongsTo(
            User::class,
            'usuario_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopeAprovadas($query)
    {
        return $query->where('status', 'Aprovada');
    }

    public function scopeReprovadas($query)
    {
        return $query->where('status', 'Reprovada');
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */

    public function getStatusBadgeAttribute()
    {
        return match ($this->status) {
            'Aprovada' => 'success',
            'Reprovada' => 'danger',
            default => 'secondary',
        };
    }
}