<?php

namespace App\Models\Votacao;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;
class VotacaoEvento extends Model
{
    use HasFactory;
    // use SoftDeletes;


    protected $table = 'votacao_eventos';



protected $fillable = [

    'titulo',
    'descricao',
    'inicio',
    'fim',
    'ativo',
    'foto',
    'validar_unidade',
    'validar_cbo',
    'resultado_em',
   

];


    protected $casts = [

        'inicio' => 'datetime',

        'fim' => 'datetime',

        'resultado_em' => 'datetime',

        'resultado_publicado_em' => 'datetime',

        'ativo' => 'boolean',

        'validar_unidade' => 'boolean',

        'validar_cbo' => 'boolean',

    ];






    /**
     * Candidatos vinculados ao evento
     */
    public function candidatos()
    {
        return $this->hasMany(
            VotacaoCandidato::class,
            'evento_id'
        );
    }







    /**
     * Votos registrados no evento
     *
     * Usado para:
     * - impedir alteração da data inicial
     * - impedir exclusão após votação
     */
    public function votos()
    {
        return $this->hasMany(
            VotacaoVoto::class,
            'evento_id'
        );
    }







    /**
     * Unidades autorizadas para votar
     *
     * Se não existir registro:
     * todos podem votar
     */
    public function unidadesPermitidas()
    {
        return $this->hasMany(
            VotacaoEventoUnidade::class,
            'evento_id'
        );
    }







    /**
     * CBOs autorizados para votar
     *
     * Se não existir registro:
     * todos podem votar
     */
    public function cbosPermitidos()
    {
        return $this->hasMany(
            VotacaoEventoCbo::class,
            'evento_id'
        );
    }

}