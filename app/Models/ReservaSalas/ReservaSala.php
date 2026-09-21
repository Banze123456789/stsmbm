<?php

namespace App\Models\ReservaSalas;

use Illuminate\Database\Eloquent\Model;

class ReservaSala extends Model
{
    protected $table = 'reservas_salas';

    protected $fillable = [
        'data_solicitacao',
        'data_reuniao',
        'hora_inicio',
        'hora_fim',
        'quantidade_pessoas',
        'tema_reuniao',
        'local',
        'local_externo',
        'responsavel_reuniao',
        'cafe',
        'toalha_tnt',
        'necessario_copa',
        'necessario_transporte',
        'hora_saida_transporte',
        'hora_retorno_transporte',
        'observacao',
        'status',
        'idusuario',
        'idadministrador',
        'data_agendamento',
        'data_cancelamento',
        'motivo_cancelamento',
    ];

    protected $casts = [
        'data_solicitacao' => 'datetime',
        'data_reuniao' => 'date',
        'toalha_tnt' => 'boolean',
        'necessario_copa' => 'boolean',
        'necessario_transporte' => 'boolean',
        'data_agendamento' => 'datetime',
        'data_cancelamento' => 'datetime',
    ];
}
