<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Dashboard extends Model
{
    use HasFactory;

    /**
     * Tabela utilizada pelo model.
     */
    protected $table = 'dashboards';

    /**
     * Campos permitidos para atribuição em massa.
     */
    protected $fillable = [
        'modulo',
        'nome',
        'chave',
        'descricao',
        'icone',
        'ordem',
        'ativo',
    ];

    /**
     * Conversões dos atributos.
     */
    protected function casts(): array
    {
        return [
            'ordem' => 'integer',
            'ativo' => 'boolean',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Usuários que possuem acesso a esta visão.
     */
    public function usuarios(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'dashboard_usuario',
            'dashboard_id',
            'usuario_id'
        )->withTimestamps();
    }

    /**
     * Scope para dashboards ativos.
     */
    public function scopeAtivos($query)
    {
        return $query->where('ativo', true);
    }

    /**
     * Scope para filtrar por módulo.
     */
    public function scopeDoModulo($query, string $modulo)
    {
        return $query->where('modulo', $modulo);
    }

    /**
     * Scope para buscar pela chave.
     */
    public function scopePorChave($query, string $chave)
    {
        return $query->where('chave', $chave);
    }
}