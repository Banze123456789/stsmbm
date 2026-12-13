<?php
namespace App\Models\Escala;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EscalaUsuarioAcesso extends Model
{
    protected $table = 'escala_usuario_acessos';

    protected $fillable = [
        'usuario_id',
        'perfil',
    ];

    public const PERFIL_SUPER_ADMIN = 'super-admin';
    public const PERFIL_ANALISTA = 'analista';
    public const PERFIL_SEM_ACESSO = 'sem-acesso';

    public const PERFIS = [
        self::PERFIL_SUPER_ADMIN,
        self::PERFIL_ANALISTA,
        self::PERFIL_SEM_ACESSO,
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id', 'id');
    }

    public function temAcesso(): bool
    {
        return in_array($this->perfil, [
            self::PERFIL_SUPER_ADMIN,
            self::PERFIL_ANALISTA,
        ], true);
    }

    public function podeGerir(): bool
    {
        return $this->perfil === self::PERFIL_SUPER_ADMIN;
    }
}
