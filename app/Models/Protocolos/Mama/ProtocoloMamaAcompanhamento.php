<?php

namespace App\Models\Protocolos\Mama;

use App\Models\Colaboradores;
use App\Models\Paciente;
use Illuminate\Database\Eloquent\Model;

class ProtocoloMamaAcompanhamento extends Model
{
    protected $table = 'protocolo_mama_acompanhamento';

    protected $fillable = [
        'idpaciente',
        'id_colab_medico_solicitante',
        'data_inicio',
        'usuarios_id',
        'unidades_id',
        'ativo',
        'motivo_inativacao',

        'exames',
        'data_solicitacao_biopsia',
        'data_realizacao_biopsia',
        'tempo_realizacao_biopsia',

        'mamografia_birads',
        'data_resultado_biopsia',
        'tempo_recebimento_resultado',
        'descrever_resultado',

        'data_consulta_masto',
        'tempo_resultado_masto',

        'status',
        'situacao',

        'encaminhado_onco',
        'data_consulta_oncologista',
        'local_agendamento_onco',
        'tempo_consulta_oncologista',

        'tratamento',
        'desfecho',
        'realizado_contato',
        'observacoes',
    ];

    protected $casts = [
        'data_inicio' => 'date',

        'data_solicitacao_biopsia' => 'date',
        'data_realizacao_biopsia' => 'date',
        'data_resultado_biopsia' => 'date',
        'data_consulta_masto' => 'date',
        'data_consulta_oncologista' => 'date',

        'tempo_realizacao_biopsia' => 'integer',
        'tempo_recebimento_resultado' => 'integer',
        'tempo_resultado_masto' => 'integer',
        'tempo_consulta_oncologista' => 'integer',

        'ativo' => 'boolean',
    ];

    public function paciente()
    {
        return $this->belongsTo(
            Paciente::class,
            'idpaciente',
            'idpaciente'
        );
    }

    public function medicoSolicitante()
    {
        return $this->belongsTo(
            Colaboradores::class,
            'id_colab_medico_solicitante',
            'id_colab'
        );
    }

    public function resultadosBiopsia()
    {
        return $this->hasMany(
            ProtocoloMamaResultadoBiopsia::class,
            'protocolo_mama_acompanhamento_id'
        );
    }
}