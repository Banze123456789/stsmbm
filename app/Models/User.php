<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use App\Models\Kanban\Equipe;
use App\Models\ReservaSalas\ReservaSalaPermissao;


class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * O nome da tabela associada ao modelo.
     */
    protected $table = 'usuarios';

    /**
     * Chave primária.
     */
    protected $primaryKey = 'id';

    /**
     * Configurações da chave.
     */
    public $incrementing = true;

    protected $keyType = 'int';

    /**
     * Atributos que podem ser preenchidos em massa.
     */
    protected $fillable = [
        'nome',
        'login',
        'password',
        'idunidade',
        'id_colab',
        'foto',
        'last_login_at',
        'senha_padrao',
        'email',
        'email_copia',
    ];

    /**
     * Atributos ocultos.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Conversões de tipos.
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
          
        ];
    }

    /**
     * Unidades às quais o usuário tem acesso.
     * A unidade de lotação (usuarios.idunidade) continua sendo a padrão.
     */
    public function unidadesPermitidas(): BelongsToMany
    {
        return $this->belongsToMany(
            Unidade::class,
            'usuario_unidades',
            'usuario_id',
            'idunidade',
            'id',
            'idunidade'
        );
    }

    /**
     * Unidade do usuário.
     */
    public function unidade(): BelongsTo
    {
        return $this->belongsTo(
            Unidade::class,
            'idunidade',
            'idunidade'
        );
    }

/**
 * Permissão do usuário para administrar a Reserva de Salas.
 */
public function reservaSalaPermissao(): HasOne
{
    return $this->hasOne(
        ReservaSalaPermissao::class,
        'idusuario',
        'id'
    );
}


    /**
     * Dashboards / visões liberadas para o usuário.
     *
     * Um usuário pode possuir várias visões.
     */
    public function dashboards(): BelongsToMany
    {
        return $this->belongsToMany(
            Dashboard::class,
            'dashboard_usuario',
            'usuario_id',
            'dashboard_id'
        )->withTimestamps();
    }

    /**
     * Acessor e mutador do nome.
     *
     * Mantém o comportamento atual do sistema.
     */
    protected function nome(): \Illuminate\Database\Eloquent\Casts\Attribute
    {
        return \Illuminate\Database\Eloquent\Casts\Attribute::make(
            set: fn (string $value) => mb_convert_case(
                $value,
                MB_CASE_TITLE,
                'UTF-8'
            ),
        );
    }

    /**
     * Nome da unidade do usuário.
     */
    public function getUnidadeNomeAttribute(): string
    {
        return $this->unidade->unidade ?? 'Unidade não definida';
    }

    /**
     * Colaborador relacionado ao usuário.
     */
    public function colaborador()
    {
        return $this->belongsTo(
            Colaboradores::class,
            'id_colab',
            'id_colab'
        );
    }

    public function equipesKanban(): BelongsToMany
{
    return $this->belongsToMany(
        Equipe::class,
        'kanban_equipe_usuarios',
        'usuario_id',
        'equipe_id'
    )
        ->withPivot([
            'perfil',
            'ativo',
            'adicionado_por',
        ])
        ->withTimestamps();
}
    
}