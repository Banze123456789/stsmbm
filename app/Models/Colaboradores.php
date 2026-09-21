<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Colaboradores extends Model
{
    public $timestamps = true;

    protected $table = 'colaboradores';

    protected $primaryKey = 'id_colab';

    public $incrementing = true;

    protected $fillable = [
        'id_colab',
        'nome',
        'id_unidade_exercicio',
        'ativo',
        'codigo',
        'id_situacao',
        'cpf',
        'rg',
        'cartao_sus',
        'nr_conselho',
        'datanasc',
        'endereco',
        'complemento',
        'bairro',
        'cep',
        'telefone',
        'id_profissioao',
        'idcbo',
        'created_by',
        'updated_by',
        'id_funcao',
    ];

    protected $casts = [
        'ativo' => 'boolean',
        'datanasc' => 'date',
    ];

    // Relacionamento com Unidade
    public function unidade()
    {
        return $this->belongsTo(Unidade::class, 'id_unidade_exercicio');
    }

    // Relacionamento com CBO
    public function cbo()
    {
        return $this->belongsTo(Cbo::class, 'descricao');
    }

    // Relacionamento com Função
    public function funcao()
    {
        return $this->belongsTo(
            FuncaoColaborador::class,
            'id_funcao',
            'id_funcao'
        );
    }
}

