<?php

namespace App\Models\Protocolos\Tireoide;

use App\Models\Paciente;
use App\Models\Colaboradores;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProtocoloTireoideAcompanhamento extends Model
{
    protected $table = 'protocolo_tireoide_acompanhamento';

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
        'observacao_resultado_biopsia',
        'observacao_acompanhamento',
        'status_paciente',
        'justificativa',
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
    ];

    public function paciente(): BelongsTo
    {
        return $this->belongsTo(Paciente::class, 'idpaciente', 'idpaciente');
    }

    public function profissional(): BelongsTo
    {
        return $this->belongsTo(Colaboradores::class, 'id_colab', 'id_colab');
    }

    public function contatosRegulacao(): HasMany
    {
        return $this->hasMany(
            ProtocoloTireoideRegulacaoContato::class,
            'id_protocolo_tireoide_acompanhamento'
        );
    }

    public function biopsias(): HasMany
    {
        return $this->hasMany(
            ProtocoloTireoideBiopsia::class,
            'id_protocolo_tireoide_acompanhamento'
        );
    }

    public function historicos(): HasMany
    {
        return $this->hasMany(
            ProtocoloTireoideHistorico::class,
            'id_protocolo_tireoide_acompanhamento'
        );
    }

    public function evolucoes(): HasMany
    {
        return $this->hasMany(
            ProtocoloTireoideEvolucao::class,
            'id_protocolo_tireoide_acompanhamento'
        );
    }
}
