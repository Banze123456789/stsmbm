<?php

namespace App\Models\Transportes;

use Illuminate\Database\Eloquent\Model;
use App\Models\Transportes\Agendamento;
use App\Models\Unidade;
use App\Models\Transportes\TipoServico;
use App\Models\User;
use App\Models\Transportes\RemanejamentoParada;
use App\Models\Transportes\SolicitacaoAnexo;

class Solicitacao extends Model
{
    protected $table = 'transportes_solicitacoes';

    protected $fillable = [
        'tipo_servico_id',
        'idunidade_solicitante',
        'idsisusuario_solicitante',
        'passageiros',
        'quantidade_passageiros',
        'motivo',
        'origem',
        'destino',
        'data_saida',
        'hora_saida',
        'necessita_retorno',
        'data_retorno',
        'hora_retorno',
        'tipo_motoboy',
        'descricao_documento',
        'unidade_origem_id',
        'unidade_destino_id',
        'observacao',
        'status',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'necessita_retorno' => 'boolean',
        'data_saida' => 'date',
        'data_retorno' => 'date',
    ];

    public function agendamentos()
    {
        return $this->hasMany(
            Agendamento::class,
            'solicitacao_id'
        );
    }

    public function unidade()
    {
        return $this->belongsTo(
            Unidade::class,
            'idunidade_solicitante'
        );
    }

    public function tipoServico()
    {
        return $this->belongsTo(
            TipoServico::class,
            'tipo_servico_id'
        );
    }

    public function usuarioSolicitante()
    {
        return $this->belongsTo(
            User::class,
            'id_usuario_solicitante',
            'id'
        );
    }

    public function paradas()
    {
        return $this->hasMany(
            RemanejamentoParada::class,
            'solicitacao_id'
        )->orderBy('ordem');
    }

    public function anexos()
    {
        return $this->hasMany(
            SolicitacaoAnexo::class,
            'solicitacao_id'
        )->orderBy('created_at');
    }
}
