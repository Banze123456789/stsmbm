<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Escola extends Model
{
    protected $table = 'escolas';

    protected $primaryKey = 'id'; // explícito (opcional, mas bom deixar claro)

    protected $fillable = [
        'descricao',
        'ativo',
        'inep',
        'tipo',
        'alunos_infantil',
        'alunos_fundamental',
        'alunos_medio',
        'alunos_eja',
        'alunos_total',
    ];

    protected $casts = [
        'ativo' => 'boolean',
    ];

    /**
     * Relacionamento com Unidade
     */
    // public function unidade()
    // {
    //     return $this->belongsTo(Unidade::class, 'idunidade');
    // }
}