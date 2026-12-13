<?php

namespace App\Models\Protocolos\Prostata;

use App\Models\Paciente;
use App\Models\Colaboradores;
use App\Models\Protocolos\Prostata\ProtocoloProstataHistorico;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProtocoloProstataAcompanhamento extends Model
{
    protected $table = 'protocolo_prostata_acompanhamento';

    protected $fillable = [
        'idpaciente',
        'id_colab',
        'data_inicio',
        'usa_anticoagulante',
        'anticoagulante',
        'observacao_anticoagulante',
        'ativo',
        'data_encerramento',
        'usuarios_id',
        'unidades_id',
        'realizou_biopsia',
        'data_resultado_biopsia',
        'retorno_especialidade',
        'presenca',
        'motivo_presenca',
        'resultado_biopsia',
        'oncologia',
        'solicitado_em',
        'agendado_oncologia',
        'imuno_histoquimico',
        'observacao_resultado_biopsia',
        'observacao_acompanhamento',
        'status_paciente',
        'justificativa',
        'data_imuno_histoquimico',
        'data_resultado_imuno_histoquimico',
        'origem_regulacao',
    ];

    protected $casts = [
        'data_inicio' => 'datetime',
        'data_encerramento' => 'datetime',
        'usa_anticoagulante' => 'boolean',
        'ativo' => 'boolean',
        'realizou_biopsia' => 'boolean',
        'data_resultado_biopsia' => 'date',
        'retorno_especialidade' => 'date',
        'solicitado_em' => 'date',
        'agendado_oncologia' => 'date',
        'imuno_histoquimico' => 'boolean',
        'data_imuno_histoquimico' => 'date',
        'data_resultado_imuno_histoquimico' => 'date',
    ];

    /**
     * Paciente do acompanhamento.
     *
     * protocolo_prostata_acompanhamento.idpaciente
     * -> pacientes.idpaciente
     */
    public function paciente(): BelongsTo
    {
        return $this->belongsTo(
            Paciente::class,
            'idpaciente',
            'idpaciente'
        );
    }

    /**
     * Profissional responsável pela inclusão do paciente no protocolo.
     *
     * protocolo_prostata_acompanhamento.id_colab
     * -> colaboradores.id_colab
     */
    public function profissional(): BelongsTo
    {
        return $this->belongsTo(
            Colaboradores::class,
            'id_colab',
            'id_colab'
        );
    }

    /**
     * Contatos realizados pela Regulação.
     */
    public function contatosRegulacao(): HasMany
    {
        return $this->hasMany(
            ProtocoloProstataRegulacaoContato::class,
            'id_protocolo_prostata_acompanhamento'
        );
    }

    /**
     * Biópsias/agendamentos do paciente.
     */
    public function biopsias(): HasMany
    {
        return $this->hasMany(
            ProtocoloProstataBiopsia::class,
            'id_protocolo_prostata_acompanhamento'
        );
    }

    /**
     * Histórico das etapas do acompanhamento.
     */
    public function historicos(): HasMany
    {
        return $this->hasMany(
            ProtocoloProstataHistorico::class,
            'id_protocolo_prostata_acompanhamento'
        );
    }

    /**
     * Evoluções do paciente no Protocolo de Próstata.
     */
    public function evolucoes(): HasMany
    {
        return $this->hasMany(
            ProtocoloProstataEvolucao::class,
            'id_protocolo_prostata_acompanhamento'
        );
    }
}
