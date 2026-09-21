<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Unidade extends Model
{
    // Define o nome da tabela (necessário pois o Laravel buscaria 'unidades' no plural, 
    // mas é boa prática declarar explicitamente)
    protected $table = 'unidades';

    // Define a chave primária customizada
    protected $primaryKey = 'idunidade';

    // Se a tabela não possuir as colunas created_at e updated_at, desabilite:
    public $timestamps = false;

    // Campos que podem ser preenchidos em massa
    protected $fillable = [
        'unidade',
        'idsisconfig',
        'apagado',
        'coordenadoria',
        'supervisao',
        'endereco',
        'cep',
        'telefone',
        'gd',
        'email',
        'cnes',
        'idservico',
        'id_unidade_sis_cejam',
        'id_sts',
        'os',
        'ordem_monitoramentocovid',
        'responsavel',
    ];

    // Conversão de tipos de dados (Casting)
    protected $casts = [
        'gd' => 'boolean',
        'apagado' => 'boolean', // O tipo bit(1) do Postgres geralmente é tratado como bool
        'idsisconfig' => 'integer',
        'idservico' => 'integer',
    ];

    /**
     * Relacionamento com Sisconfig
     */
    public function sisconfig(): BelongsTo
    {
        return $this->belongsTo(Sisconfig::class, 'idsisconfig', 'idsisconfig');
    }

    /**
     * Relacionamento com Servico
     */
    public function servico(): BelongsTo
    {
        return $this->belongsTo(Servico::class, 'idservico', 'idservico');
    }
}
