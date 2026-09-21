<?php

namespace App\Http\Controllers\Transportes;

use App\Http\Controllers\Controller;
use App\Models\Transportes\Agendamento;
use App\Models\Transportes\RemanejamentoParada;
use App\Models\Transportes\SolicitacaoAnexo;
use App\Models\Transportes\Motorista;
use App\Models\Transportes\Solicitacao;
use App\Models\Transportes\Veiculo;
use App\Models\Transportes\TransportesMotoristaVeiculo;
use App\Models\Transportes\Viagem;
use App\Models\Transportes\ViagemTrecho;
use App\Models\Unidade;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Services\Transportes\AgendamentoEmailService;
use App\Services\NotificacaoSistemaService;
use App\Jobs\EnviarConfirmacaoAgendamento;
use App\Jobs\EnviarCancelamento;

class ViagemController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $request->validate([
            'data_inicial' => [
                'nullable',
                'date',
            ],
            'data_final' => [
                'nullable',
                'date',
                'after_or_equal:data_inicial',
            ],
        ]);

        $dataInicial = $request->input('data_inicial');
        $dataFinal = $request->input('data_final');

        $query = Viagem::with([
            'solicitacoes' => function ($query) {
                $query->where(
                    'transportes_solicitacoes.status',
                    '!=',
                    'CANCELADO'
                );
            },
            'solicitacoes.usuarioSolicitante',
            'solicitacoes.tipoServico',
            'solicitacoes.unidade',
            'solicitacoes.paradas.unidade',
            'trechos.veiculo',
            'trechos.motorista',
            'trechos.motoboy',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Filtro por data da viagem
        |--------------------------------------------------------------------------
        |
        | O filtro considera a data gravada em data_viagem.
        | Quando informado, permite consultar somente o período selecionado.
        | Sem filtro, exibe somente as viagens de hoje e futuras.
        |
        */

        if (!$dataInicial && !$dataFinal) {
            $query->whereDate(
                'data_viagem',
                '>=',
                Carbon::today()
            );
        }

        if ($dataInicial) {
            $query->whereDate(
                'data_viagem',
                '>=',
                $dataInicial
            );
        }

        if ($dataFinal) {
            $query->whereDate(
                'data_viagem',
                '<=',
                $dataFinal
            );
        }

        $viagens = $query
            ->orderByDesc('id')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Horário final dos trechos
        |--------------------------------------------------------------------------
        |
        | O horário de saída pertence ao trecho, mas o horário final é gravado
        | no agendamento. Como o agendamento possui a solicitação e o vínculo
        | da solicitação com o trecho está no pivot, fazemos a ligação aqui.
        |
        */

        $solicitacaoIds = $viagens
            ->flatMap(function ($viagem) {
                return $viagem->solicitacoes;
            })
            ->pluck('id')
            ->unique()
            ->values();

        $agendamentosPorSolicitacao = Agendamento::whereIn(
            'solicitacao_id',
            $solicitacaoIds
        )
            ->where('ativo', true)
            ->orderByDesc('id')
            ->get()
            ->groupBy('solicitacao_id');

        foreach ($viagens as $viagem) {

            /*
            |--------------------------------------------------------------------------
            | Origem e destino por solicitação
            |--------------------------------------------------------------------------
            |
            | Para Motoboy e Remanejamento, quando a origem/destino foi
            | selecionada por unidade, os campos origem/destino ficam NULL
            | e os IDs são gravados em id_unidade_origem/destino.
            |
            | A viagem pode possuir várias solicitações e cada uma pode ter
            | uma origem/destino diferente. Resolvemos os nomes aqui para
            | que a View consiga exibir a rota individual de cada solicitação.
            |
            */
            foreach ($viagem->solicitacoes as $solicitacao) {

                if ($solicitacao->id_unidade_origem) {
                    $solicitacao->origem = Unidade::where(
                        'idunidade',
                        $solicitacao->id_unidade_origem
                    )->value('unidade');
                }

                if ($solicitacao->id_unidade_destino) {
                    $solicitacao->destino = Unidade::where(
                        'idunidade',
                        $solicitacao->id_unidade_destino
                    )->value('unidade');
                }
            }

            foreach ($viagem->trechos as $trecho) {

                $fim = null;

                /*
                | As solicitações já estão carregadas e possuem o trecho_id
                | no pivot. Assim conseguimos pegar somente os agendamentos
                | pertencentes a este trecho.
                */
                foreach ($viagem->solicitacoes as $solicitacao) {

                    if (
                        (int) ($solicitacao->pivot->trecho_id ?? 0)
                        !==
                        (int) $trecho->id
                    ) {
                        continue;
                    }

                    $agendamento = optional(
                        $agendamentosPorSolicitacao
                            ->get($solicitacao->id)
                    )->first();

                    if ($agendamento && $agendamento->fim) {
                        $fim = $agendamento->fim;
                        break;
                    }
                }

                /*
                | Disponibiliza diretamente na View:
                |
                | $trecho->hora_fim
                */
                $trecho->hora_fim = $fim;
            }
        }

        return view(
            'transportes.viagens.index',
            compact('viagens')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | SHOW
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        /*
        |--------------------------------------------------------------------------
        | Carrega somente solicitações ATIVAS
        |--------------------------------------------------------------------------
        |
        | Solicitação cancelada ou excluída não pode aparecer na viagem,
        | nem participar do cálculo de passageiros.
        |
        */

        $viagem = Viagem::with([
            'solicitacoes' => function ($query) {
                $query->where(
                    'transportes_solicitacoes.status',
                    '!=',
                    'CANCELADO'
                )
                    ->where(
                        'transportes_solicitacoes.excluido',
                        false
                    );
            },
            'solicitacoes.usuarioSolicitante',
            'solicitacoes.tipoServico',
            'solicitacoes.unidade',
            'trechos.veiculo',
            'trechos.motorista',
            'trechos.motoboy',
        ])->findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | Calcula ocupação e organiza solicitações por trecho
        |--------------------------------------------------------------------------
        |
        | Uma mesma solicitação pode possuir IDA e RETORNO na mesma viagem.
        | Por isso o filtro é feito pelo trecho_id.
        |
        | O unique('id') também protege a tela contra eventual duplicidade
        | existente no pivot transportes_viagem_solicitacoes.
        |
        */

        foreach ($viagem->trechos as $trecho) {

            $solicitacoesDoTrecho = $viagem->solicitacoes
                ->where(
                    'pivot.trecho_id',
                    $trecho->id
                )
                ->unique('id')
                ->values();

            /*
            |--------------------------------------------------------------------------
            | Solicitações exibidas no trecho
            |--------------------------------------------------------------------------
            */

            $trecho->solicitacoes = $solicitacoesDoTrecho;

            /*
            |--------------------------------------------------------------------------
            | Total de passageiros
            |--------------------------------------------------------------------------
            */

            $trecho->total_passageiros =
                $solicitacoesDoTrecho->sum(
                    function ($solicitacao) {
                        return (int) (
                            $solicitacao->pivot->quantidade_passageiros
                            ?? $solicitacao->quantidade_passageiros
                            ?? 1
                        );
                    }
                );

            /*
            |--------------------------------------------------------------------------
            | Lugares disponíveis
            |--------------------------------------------------------------------------
            */

            if ($trecho->veiculo) {

                $trecho->lugares_disponiveis =
                    $trecho->veiculo->capacidade
                    - $trecho->total_passageiros;

            } else {

                $trecho->lugares_disponiveis = null;
            }
        }

        return view(
            'transportes.viagens.show',
            compact('viagem')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */

    public function create($id)
    {
        $solicitacao = Solicitacao::with([
            'tipoServico',
            'usuarioSolicitante',
            'paradas.unidade',
        ])->findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | Origem e destino para Motoboy e Remanejamento de Vacinas
        |--------------------------------------------------------------------------
        |
        | Nos tipos 2 e 3, quando o usuário seleciona uma unidade, os campos
        | origem/destino ficam NULL e os IDs são gravados em:
        | id_unidade_origem / id_unidade_destino.
        | A tela de criação de viagem utiliza origem/destino para exibição.
        | Portanto, aqui resolvemos os IDs para o nome da unidade.
        |
        */
        if (in_array(
            (int) $solicitacao->tipo_servico_id,
            [2, 3],
            true
        )) {

            if ($solicitacao->id_unidade_origem) {
                $solicitacao->origem = Unidade::where(
                    'idunidade',
                    $solicitacao->id_unidade_origem
                )->value('unidade');
            }

            if ($solicitacao->id_unidade_destino) {
                $solicitacao->destino = Unidade::where(
                    'idunidade',
                    $solicitacao->id_unidade_destino
                )->value('unidade');
            }
        }

        $isMotoboy = $this->solicitacaoEhMotoboy(
            $solicitacao
        );

        /*
        |--------------------------------------------------------------------------
        | Tipos de serviço permitidos na mesma viagem
        |--------------------------------------------------------------------------
        |
        | Transporte (1) e Remanejamento (3) podem compartilhar a viagem.
        | Motoboy (2) continua exclusivo.
        |--------------------------------------------------------------------------
        */
        $tiposServicoPermitidos = $isMotoboy
            ? [2]
            : [1, 3];


        /*
        |--------------------------------------------------------------------------
        | Verifica o que já foi agendado
        |--------------------------------------------------------------------------
        */

        $temIdaAgendada = $this->solicitacaoTemTrecho(
            $solicitacao->id,
            'IDA'
        );

        $temRetornoAgendado = $this->solicitacaoTemTrecho(
            $solicitacao->id,
            'RETORNO'
        );


        if (
            $temIdaAgendada
            &&
            $temRetornoAgendado
        ) {

            return redirect()
                ->route(
                    'transportes.viagens.index'
                )
                ->with(
                    'error',
                    'A ida e o retorno desta solicitação já estão agendados.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | Modo retorno
        |--------------------------------------------------------------------------
        */

        $modoRetorno =
            $temIdaAgendada
            &&
            !$temRetornoAgendado
            &&
            (bool) $solicitacao->necessita_retorno;


        /*
        |--------------------------------------------------------------------------
        | Solicitações disponíveis para IDA
        |--------------------------------------------------------------------------
        */

        $solicitacoesIda = collect();


        if (!$modoRetorno) {

            /*
            |--------------------------------------------------------------------------
            | Horário da solicitação principal
            |--------------------------------------------------------------------------
            |
            | As solicitações adicionais da IDA devem:
            |
            | - ser do mesmo dia;
            | - estar dentro de uma janela de 3 horas para mais ou para menos;
            | - continuar obedecendo todos os filtros existentes.
            |
            */

            $horaSolicitacao =
                Carbon::parse(
                    $solicitacao->hora_saida
                );


            $horaMinima =
                $horaSolicitacao
                    ->copy()
                    ->subHours(3)
                    ->format('H:i:s');


            $horaMaxima =
                $horaSolicitacao
                    ->copy()
                    ->addHours(3)
                    ->format('H:i:s');


            $solicitacoesIda = Solicitacao::with([
                'tipoServico',
                'usuarioSolicitante',
            ])
                ->where(
                    'status',
                    'APROVADO'
                )
                ->whereDate(
                    'data_saida',
                    $solicitacao->data_saida
                )
                ->whereBetween(
                    'hora_saida',
                    [
                        $horaMinima,
                        $horaMaxima,
                    ]
                )
                ->where(
                    'id',
                    '!=',
                    $solicitacao->id
                )
                ->whereIn(
                    'tipo_servico_id',
                    $tiposServicoPermitidos
                )
                ->whereNotExists(function ($query) {

                    $query->select(
                        DB::raw(1)
                    )
                        ->from(
                            'transportes_viagem_solicitacoes as vs'
                        )
                        ->join(
                            'transportes_viagem_trechos as vt',
                            'vt.id',
                            '=',
                            'vs.trecho_id'
                        )
                        ->whereColumn(
                            'vs.solicitacao_id',
                            'transportes_solicitacoes.id'
                        )
                        ->where(
                            'vt.tipo',
                            'IDA'
                        );
                })
                ->orderBy(
                    'hora_saida'
                )
                ->get();

            $solicitacoesIda->each(function ($item) {

                if (!in_array(
                    (int) $item->tipo_servico_id,
                    [2, 3],
                    true
                )) {
                    return;
                }

                if ($item->id_unidade_origem) {
                    $item->origem = Unidade::where(
                        'idunidade',
                        $item->id_unidade_origem
                    )->value('unidade');
                }

                if ($item->id_unidade_destino) {
                    $item->destino = Unidade::where(
                        'idunidade',
                        $item->id_unidade_destino
                    )->value('unidade');
                }
            });
        }


        /*
        |--------------------------------------------------------------------------
        | Solicitações disponíveis para RETORNO
        |--------------------------------------------------------------------------
        */

        $solicitacoesRetorno = collect();


        if ($solicitacao->necessita_retorno) {

            $solicitacoesRetorno = Solicitacao::with([
                'tipoServico',
                'usuarioSolicitante',
            ])
                ->whereIn(
                    'status',
                    [
                        'APROVADO',
                        'AGENDADO'
                    ]
                )
                ->where(
                    'necessita_retorno',
                    true
                )
                ->whereDate(
                    'data_retorno',
                    $solicitacao->data_retorno
                )
                ->where(
                    'id',
                    '!=',
                    $solicitacao->id
                )
                ->whereIn(
                    'tipo_servico_id',
                    $tiposServicoPermitidos
                )
                ->whereNotExists(function ($query) {

                    $query->select(
                        DB::raw(1)
                    )
                        ->from(
                            'transportes_viagem_solicitacoes as vs'
                        )
                        ->join(
                            'transportes_viagem_trechos as vt',
                            'vt.id',
                            '=',
                            'vs.trecho_id'
                        )
                        ->whereColumn(
                            'vs.solicitacao_id',
                            'transportes_solicitacoes.id'
                        )
                        ->where(
                            'vt.tipo',
                            'RETORNO'
                        );
                })
                ->orderBy(
                    'hora_retorno'
                )
                ->get();

            $solicitacoesRetorno->each(function ($item) {

                if (!in_array(
                    (int) $item->tipo_servico_id,
                    [2, 3],
                    true
                )) {
                    return;
                }

                if ($item->id_unidade_origem) {
                    $item->origem = Unidade::where(
                        'idunidade',
                        $item->id_unidade_origem
                    )->value('unidade');
                }

                if ($item->id_unidade_destino) {
                    $item->destino = Unidade::where(
                        'idunidade',
                        $item->id_unidade_destino
                    )->value('unidade');
                }
            });
        }


        /*
        |--------------------------------------------------------------------------
        | Veículos
        |--------------------------------------------------------------------------
        */

        $veiculos = collect();


        if (!$isMotoboy) {

            $veiculos = Veiculo::where(
                'ativo',
                true
            )
                ->orderBy(
                    'descricao'
                )
                ->get();
        }


        /*
        |--------------------------------------------------------------------------
        | Motoristas
        |--------------------------------------------------------------------------
        */

        $motoristas = Motorista::where(
            'ativo',
            true
        )
            ->where(
                'tipo',
                'MOTORISTA'
            )
            ->orderBy(
                'nome'
            )
            ->get();


        /*
        |--------------------------------------------------------------------------
        | Vínculos Motorista / Veículo
        |--------------------------------------------------------------------------
        */

        $vinculosMotoristaVeiculo = collect();

        if (!$isMotoboy) {
            $vinculosMotoristaVeiculo = TransportesMotoristaVeiculo::with([
                'motorista',
                'veiculo',
            ])
                ->where('ativo', true)
                ->orderBy('data_inicio')
                ->get();
        }


        /*
        |--------------------------------------------------------------------------
        | Motoboys
        |--------------------------------------------------------------------------
        */

        $motoboys = Motorista::where(
            'ativo',
            true
        )
            ->where(
                'tipo',
                'MOTOBOY'
            )
            ->orderBy(
                'nome'
            )
            ->get();


        return view(
            'transportes.viagens.create',
            compact(
                'solicitacao',
                'solicitacoesIda',
                'solicitacoesRetorno',
                'veiculos',
                'motoristas',
                'vinculosMotoristaVeiculo',
                'motoboys',
                'isMotoboy',
                'modoRetorno',
                'temIdaAgendada',
                'temRetornoAgendado'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Solicitação principal
        |--------------------------------------------------------------------------
        */

        $solicitacaoPrincipal = Solicitacao::with([
            'tipoServico',
            'usuarioSolicitante',
        ])->findOrFail(
            $request->solicitacao_id
        );


        $isMotoboy = $this->solicitacaoEhMotoboy(
            $solicitacaoPrincipal
        );


        /*
        |--------------------------------------------------------------------------
        | Verifica ida / retorno
        |--------------------------------------------------------------------------
        */

        $temIdaAgendada = $this->solicitacaoTemTrecho(
            $solicitacaoPrincipal->id,
            'IDA'
        );


        $temRetornoAgendado = $this->solicitacaoTemTrecho(
            $solicitacaoPrincipal->id,
            'RETORNO'
        );


        if (
            $temIdaAgendada
            &&
            $temRetornoAgendado
        ) {

            return back()
                ->withInput()
                ->with(
                    'error',
                    'A ida e o retorno desta solicitação já estão agendados.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | Modo retorno
        |--------------------------------------------------------------------------
        */

        $modoRetorno =
            $temIdaAgendada
            &&
            !$temRetornoAgendado
            &&
            (bool) $solicitacaoPrincipal->necessita_retorno;


        /*
        |--------------------------------------------------------------------------
        | Solicitações selecionadas para IDA
        |--------------------------------------------------------------------------
        */

        $solicitacoesIda = collect(
            $request->input(
                'solicitacoes_ida',
                []
            )
        )
            ->map(
                fn ($id) => (int) $id
            )
            ->unique()
            ->values();


        /*
        |--------------------------------------------------------------------------
        | Solicitações selecionadas para RETORNO
        |--------------------------------------------------------------------------
        */

        $solicitacoesRetorno = collect(
            $request->input(
                'solicitacoes_retorno',
                []
            )
        )
            ->map(
                fn ($id) => (int) $id
            )
            ->unique()
            ->values();


        /*
        |--------------------------------------------------------------------------
        | VÍNCULO MOTORISTA / VEÍCULO
        |--------------------------------------------------------------------------
        | O formulário seleciona um único vínculo. Mantemos os IDs separados
        | que o restante deste Controller já utiliza.
        |--------------------------------------------------------------------------
        */

        if (!$isMotoboy) {

            $dataViagemVinculo = $request->input('data_viagem');

            if ($dataViagemVinculo) {
                try {
                    $dataViagemVinculo = Carbon::parse($dataViagemVinculo)->toDateString();
                } catch (\Throwable $e) {
                    $dataViagemVinculo = null;
                }
            }

            if ($dataViagemVinculo) {

                $vinculoIda = $request->input('ida_motorista_veiculo_id');

                if ($vinculoIda) {
                    $vinculo = TransportesMotoristaVeiculo::query()
                        ->where('id', $vinculoIda)
                        ->where('ativo', true)
                        ->whereDate('data_inicio', '<=', $dataViagemVinculo)
                        ->where(function ($query) use ($dataViagemVinculo) {
                            $query->whereNull('data_fim')
                                ->orWhereDate('data_fim', '>=', $dataViagemVinculo);
                        })
                        ->first();

                    if ($vinculo) {
                        $request->merge([
                            'ida_veiculo_id' => $vinculo->veiculo_id,
                            'ida_motorista_id' => $vinculo->motorista_id,
                        ]);
                    }
                }

                $vinculoRetorno = $request->input('retorno_motorista_veiculo_id');

                if ($vinculoRetorno) {
                    $vinculo = TransportesMotoristaVeiculo::query()
                        ->where('id', $vinculoRetorno)
                        ->where('ativo', true)
                        ->whereDate('data_inicio', '<=', $dataViagemVinculo)
                        ->where(function ($query) use ($dataViagemVinculo) {
                            $query->whereNull('data_fim')
                                ->orWhereDate('data_fim', '>=', $dataViagemVinculo);
                        })
                        ->first();

                    if ($vinculo) {
                        $request->merge([
                            'retorno_veiculo_id' => $vinculo->veiculo_id,
                            'retorno_motorista_id' => $vinculo->motorista_id,
                        ]);
                    }
                }
            }
        }


        /*
        |--------------------------------------------------------------------------
        | Validação
        |--------------------------------------------------------------------------
        */

        $regras = [

            'solicitacao_id' => [
                'required',
                'exists:transportes_solicitacoes,id',
            ],

            'data_viagem' => [
                'required',
                'date',
            ],

            'observacao' => [
                'nullable',
                'string',
            ],

        ];


        /*
        |--------------------------------------------------------------------------
        | REGRAS DO RETORNO
        |--------------------------------------------------------------------------
        */

        if ($modoRetorno) {

            $regras['solicitacoes_retorno'] = [
                'required',
                'array',
                'min:1',
            ];

            $regras['solicitacoes_retorno.*'] = [
                'exists:transportes_solicitacoes,id',
            ];

            $regras['retorno_origem'] = [
                'required',
            ];

            $regras['retorno_destino'] = [
                'required',
            ];

            $regras['retorno_hora_saida'] = [
                'required',
                'date_format:H:i',
            ];

            $regras['retorno_hora_fim'] = [
                'required',
                'date_format:H:i',
                'after:retorno_hora_saida',
            ];


            if ($isMotoboy) {

                $regras['retorno_motoboy_id'] = [
                    'required',
                    'exists:transportes_motoristas,id',
                ];

            } else {

                $regras['retorno_veiculo_id'] = [
                    'required',
                    'exists:transportes_veiculos,id',
                ];

                $regras['retorno_motorista_id'] = [
                    'required',
                    'exists:transportes_motoristas,id',
                ];
            }

        } else {

            /*
            |--------------------------------------------------------------------------
            | REGRAS DA IDA
            |--------------------------------------------------------------------------
            */

            $regras['solicitacoes_ida'] = [
                'required',
                'array',
                'min:1',
            ];

            $regras['solicitacoes_ida.*'] = [
                'exists:transportes_solicitacoes,id',
            ];

            $regras['ida_origem'] = [
                'required',
            ];

            $regras['ida_destino'] = [
                'required',
            ];

            $regras['ida_hora_saida'] = [
                'required',
                'date_format:H:i',
            ];

            $regras['ida_hora_fim'] = [
                'required',
                'date_format:H:i',
                'after:ida_hora_saida',
            ];


            if ($isMotoboy) {

                $regras['ida_motoboy_id'] = [
                    'required',
                    'exists:transportes_motoristas,id',
                ];

            } else {

                $regras['ida_veiculo_id'] = [
                    'required',
                    'exists:transportes_veiculos,id',
                ];

                $regras['ida_motorista_id'] = [
                    'required',
                    'exists:transportes_motoristas,id',
                ];
            }


            /*
            |--------------------------------------------------------------------------
            | Se a criação da IDA já tiver retorno selecionado
            |--------------------------------------------------------------------------
            */

            if ($solicitacoesRetorno->isNotEmpty()) {

                if (
                    !$solicitacaoPrincipal->necessita_retorno
                ) {

                    return back()
                        ->withInput()
                        ->with(
                            'error',
                            'Uma solicitação sem retorno não pode ser incluída em um trecho de retorno.'
                        );
                }


                $regras['retorno_origem'] = [
                    'required',
                ];

                $regras['retorno_destino'] = [
                    'required',
                ];

                $regras['retorno_hora_saida'] = [
                    'required',
                    'date_format:H:i',
                ];

                $regras['retorno_hora_fim'] = [
                    'required',
                    'date_format:H:i',
                    'after:retorno_hora_saida',
                ];


                if ($isMotoboy) {

                    $regras['retorno_motoboy_id'] = [
                        'required',
                        'exists:transportes_motoristas,id',
                    ];

                } else {

                    $regras['retorno_veiculo_id'] = [
                        'required',
                        'exists:transportes_veiculos,id',
                    ];

                    $regras['retorno_motorista_id'] = [
                        'required',
                        'exists:transportes_motoristas,id',
                    ];
                }
            }
        }


        $request->validate(
            $regras
        );


        /*
        |--------------------------------------------------------------------------
        | Solicitação principal precisa estar selecionada
        |--------------------------------------------------------------------------
        */

        if ($modoRetorno) {

            if (
                !$solicitacoesRetorno->contains(
                    $solicitacaoPrincipal->id
                )
            ) {

                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'A solicitação principal deve ser selecionada no retorno.'
                    );
            }

        } else {

            if (
                !$solicitacoesIda->contains(
                    $solicitacaoPrincipal->id
                )
            ) {

                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'A solicitação principal deve ser selecionada na ida.'
                    );
            }
        }


        /*
        |--------------------------------------------------------------------------
        | IDs selecionados
        |--------------------------------------------------------------------------
        */

        $idsSelecionados = $solicitacoesIda
            ->merge(
                $solicitacoesRetorno
            )
            ->unique()
            ->values();


        /*
        |--------------------------------------------------------------------------
        | Carrega solicitações
        |--------------------------------------------------------------------------
        */

        $solicitacoesSelecionadas =
            Solicitacao::with([
                'tipoServico',
                'usuarioSolicitante',
            ])
                ->whereIn(
                    'id',
                    $idsSelecionados
                )
                ->get()
                ->keyBy('id');


        if (
            $solicitacoesSelecionadas->count()
            !==
            $idsSelecionados->count()
        ) {

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Uma ou mais solicitações selecionadas não foram encontradas.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | Tipos de serviço permitidos na mesma viagem
        |--------------------------------------------------------------------------
        |
        | Transporte (1) e Remanejamento (3) podem compartilhar a viagem.
        | Motoboy (2) continua exclusivo.
        |--------------------------------------------------------------------------
        */

        $tiposServicoPermitidos =
            (int) $solicitacaoPrincipal->tipo_servico_id === 2
                ? [2]
                : [1, 3];

        foreach (
            $solicitacoesSelecionadas
            as $item
        ) {

            if (
                !in_array(
                    (int) $item->tipo_servico_id,
                    $tiposServicoPermitidos,
                    true
                )
            ) {

                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'Não é permitido incluir Motoboy em viagem de Transporte ou Remanejamento.'
                    );
            }
        }


        /*
        |--------------------------------------------------------------------------
        | Verifica IDA
        |--------------------------------------------------------------------------
        */

        foreach (
            $solicitacoesIda
            as $idSolicitacao
        ) {

            if (
                $this->solicitacaoTemTrecho(
                    $idSolicitacao,
                    'IDA'
                )
            ) {

                return back()
                    ->withInput()
                    ->with(
                        'error',
                        "A solicitação {$idSolicitacao} já possui a ida agendada."
                    );
            }
        }


        /*
        |--------------------------------------------------------------------------
        | Verifica RETORNO
        |--------------------------------------------------------------------------
        */

        foreach (
            $solicitacoesRetorno
            as $idSolicitacao
        ) {

            if (
                $this->solicitacaoTemTrecho(
                    $idSolicitacao,
                    'RETORNO'
                )
            ) {

                return back()
                    ->withInput()
                    ->with(
                        'error',
                        "A solicitação {$idSolicitacao} já possui o retorno agendado."
                    );
            }


            if (
                !$solicitacoesSelecionadas[
                    $idSolicitacao
                ]->necessita_retorno
            ) {

                return back()
                    ->withInput()
                    ->with(
                        'error',
                        "A solicitação {$idSolicitacao} não possui retorno solicitado."
                    );
            }
        }


        /*
        |--------------------------------------------------------------------------
        | Se for retorno, todas as solicitações precisam pertencer
        | à mesma viagem da IDA
        |--------------------------------------------------------------------------
        */

        $viagemExistente = null;


        if ($modoRetorno) {

            /*
            |--------------------------------------------------------------------------
            | Localiza a viagem onde a solicitação principal possui IDA
            |--------------------------------------------------------------------------
            */

            $viagemIdRetorno =
                DB::table(
                    'transportes_viagem_solicitacoes as vs'
                )
                    ->join(
                        'transportes_viagem_trechos as vt',
                        'vt.id',
                        '=',
                        'vs.trecho_id'
                    )
                    ->where(
                        'vs.solicitacao_id',
                        $solicitacaoPrincipal->id
                    )
                    ->where(
                        'vt.tipo',
                        'IDA'
                    )
                    ->orderByDesc(
                        'vs.id'
                    )
                    ->value(
                        'vs.viagem_id'
                    );


            if (!$viagemIdRetorno) {

                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'Não foi encontrada a viagem da ida desta solicitação.'
                    );
            }


            $viagemExistente =
                Viagem::find(
                    $viagemIdRetorno
                );


            if (!$viagemExistente) {

                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'A viagem da ida não foi encontrada.'
                    );
            }


            /*
            |--------------------------------------------------------------------------
            | Todas as solicitações do retorno precisam estar
            | na mesma viagem da IDA
            |--------------------------------------------------------------------------
            */

            foreach (
                $solicitacoesRetorno
                as $idSolicitacao
            ) {

                $pertenceAmesmaViagem =
                    DB::table(
                        'transportes_viagem_solicitacoes as vs'
                    )
                        ->join(
                            'transportes_viagem_trechos as vt',
                            'vt.id',
                            '=',
                            'vs.trecho_id'
                        )
                        ->where(
                            'vs.viagem_id',
                            $viagemExistente->id
                        )
                        ->where(
                            'vs.solicitacao_id',
                            $idSolicitacao
                        )
                        ->where(
                            'vt.tipo',
                            'IDA'
                        )
                        ->exists();


                if (!$pertenceAmesmaViagem) {

                    return back()
                        ->withInput()
                        ->with(
                            'error',
                            "A solicitação {$idSolicitacao} não pertence à mesma viagem da ida."
                        );
                }
            }
        }


        /*
        |--------------------------------------------------------------------------
        | Data da IDA
        |--------------------------------------------------------------------------
        */

        $dataIda =
            $request->data_viagem;


        /*
        |--------------------------------------------------------------------------
        | Data do RETORNO
        |--------------------------------------------------------------------------
        */

        $dataRetorno = null;


        if (
            $solicitacoesRetorno->isNotEmpty()
        ) {

            $datasRetorno =
                $solicitacoesRetorno
                    ->map(
                        function ($id) use (
                            $solicitacoesSelecionadas
                        ) {

                            return optional(
                                $solicitacoesSelecionadas[$id]
                            )->data_retorno
                                ?->format(
                                    'Y-m-d'
                                );
                        }
                    )
                    ->filter()
                    ->unique()
                    ->values();


            if (
                $datasRetorno->count()
                !==
                1
            ) {

                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'Todas as solicitações de retorno da mesma viagem devem possuir a mesma data de retorno.'
                    );
            }


            $dataRetorno =
                $datasRetorno->first();
        }


        /*
        |--------------------------------------------------------------------------
        | Quando for somente retorno
        |--------------------------------------------------------------------------
        */

        if ($modoRetorno) {

            $dataRetorno =
                $solicitacaoPrincipal->data_retorno
                    ? Carbon::parse(
                        $solicitacaoPrincipal->data_retorno
                    )->format(
                        'Y-m-d'
                    )
                    : null;


            if (!$dataRetorno) {

                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'A solicitação não possui uma data de retorno informada.'
                    );
            }
        }


        /*
        |--------------------------------------------------------------------------
        | CAPACIDADE DA IDA
        |--------------------------------------------------------------------------
        */

        $veiculoIda = null;


        if (
            !$modoRetorno
            &&
            !$isMotoboy
        ) {

            $veiculoIda =
                Veiculo::findOrFail(
                    $request->ida_veiculo_id
                );


            $totalIda =
                $solicitacoesIda
                    ->sum(
                        function ($id)
                        use (
                            $solicitacoesSelecionadas
                        ) {

                            return (int) (
                                $solicitacoesSelecionadas[$id]
                                    ->quantidade_passageiros
                                ?? 1
                            );
                        }
                    );


            if (
                $totalIda
                >
                $veiculoIda->capacidade
            ) {

                return back()
                    ->withInput()
                    ->with(
                        'error',
                        "O veículo {$veiculoIda->descricao} não comporta {$totalIda} passageiros."
                    );
            }
        }


        /*
        |--------------------------------------------------------------------------
        | HORÁRIO DA IDA
        |--------------------------------------------------------------------------
        */

        $inicioIda = null;
        $fimIda = null;


        if (!$modoRetorno) {

            $inicioIda =
                Carbon::createFromFormat(
                    'Y-m-d H:i',
                    $dataIda
                    . ' '
                    . $request->ida_hora_saida
                );


            $fimIda =
                Carbon::createFromFormat(
                    'Y-m-d H:i',
                    $dataIda
                    . ' '
                    . $request->ida_hora_fim
                );


            $disponibilidadeIda =
                $this->verificarDisponibilidade(
                    $isMotoboy
                        ? null
                        : $request->ida_veiculo_id,

                    $isMotoboy
                        ? null
                        : $request->ida_motorista_id,

                    $isMotoboy
                        ? $request->ida_motoboy_id
                        : null,

                    $inicioIda,
                    $fimIda
                );


            if (
                $disponibilidadeIda['erro']
            ) {

                return back()
                    ->withInput()
                    ->with(
                        'error',
                        '[Trecho Ida] '
                        . $disponibilidadeIda['mensagem']
                    );
            }
        }


        /*
        |--------------------------------------------------------------------------
        | CAPACIDADE DO RETORNO
        |--------------------------------------------------------------------------
        */

        $veiculoRetorno = null;


        if (
            $solicitacoesRetorno->isNotEmpty()
            &&
            !$isMotoboy
        ) {

            $veiculoRetorno =
                Veiculo::findOrFail(
                    $request->retorno_veiculo_id
                );


            $totalRetorno =
                $solicitacoesRetorno
                    ->sum(
                        function ($id)
                        use (
                            $solicitacoesSelecionadas
                        ) {

                            return (int) (
                                $solicitacoesSelecionadas[$id]
                                    ->quantidade_passageiros
                                ?? 1
                            );
                        }
                    );


            if (
                $totalRetorno
                >
                $veiculoRetorno->capacidade
            ) {

                return back()
                    ->withInput()
                    ->with(
                        'error',
                        "O veículo {$veiculoRetorno->descricao} não comporta {$totalRetorno} passageiros no retorno."
                    );
            }
        }


        /*
        |--------------------------------------------------------------------------
        | HORÁRIO DO RETORNO
        |--------------------------------------------------------------------------
        */

        $inicioRetorno = null;
        $fimRetorno = null;


        if (
            $solicitacoesRetorno->isNotEmpty()
        ) {

            $inicioRetorno =
                Carbon::createFromFormat(
                    'Y-m-d H:i',
                    $dataRetorno
                    . ' '
                    . $request->retorno_hora_saida
                );


            $fimRetorno =
                Carbon::createFromFormat(
                    'Y-m-d H:i',
                    $dataRetorno
                    . ' '
                    . $request->retorno_hora_fim
                );


            $disponibilidadeRetorno =
                $this->verificarDisponibilidade(
                    $isMotoboy
                        ? null
                        : $request->retorno_veiculo_id,

                    $isMotoboy
                        ? null
                        : $request->retorno_motorista_id,

                    $isMotoboy
                        ? $request->retorno_motoboy_id
                        : null,

                    $inicioRetorno,
                    $fimRetorno
                );


            if (
                $disponibilidadeRetorno['erro']
            ) {

                return back()
                    ->withInput()
                    ->with(
                        'error',
                        '[Trecho Retorno] '
                        . $disponibilidadeRetorno['mensagem']
                    );
            }
        }


        /*
        |--------------------------------------------------------------------------
        | TRANSAÇÃO
        |--------------------------------------------------------------------------
        */

        DB::beginTransaction();

        try {

            /*
            |--------------------------------------------------------------------------
            | VIAGEM
            |--------------------------------------------------------------------------
            |
            | IDA:
            |   cria uma nova viagem.
            |
            | RETORNO:
            |   usa a viagem existente da IDA.
            |
            */

            if ($modoRetorno) {

                $viagem =
                    $viagemExistente;

            } else {

                $viagem =
                    Viagem::create([

                        'data_viagem' =>
                            $dataIda,

                        'status' =>
                            'AGENDADA',

                        'observacao' =>
                            $request->observacao,

                        'usuario_criacao' =>
                            auth()->id(),

                    ]);
            }


            /*
            |--------------------------------------------------------------------------
            | TRECHO IDA
            |--------------------------------------------------------------------------
            */

            if (!$modoRetorno) {

                $trechoIda =
                    ViagemTrecho::create([

                        'viagem_id' =>
                            $viagem->id,

                        'tipo' =>
                            'IDA',

                        'origem' =>
                            $request->ida_origem,

                        'destino' =>
                            $request->ida_destino,

                        'hora_saida' =>
                            $request->ida_hora_saida,

                        'veiculo_id' =>
                            $isMotoboy
                                ? null
                                : $request->ida_veiculo_id,

                        'motorista_id' =>
                            $isMotoboy
                                ? null
                                : $request->ida_motorista_id,

                        'motoboy_id' =>
                            $isMotoboy
                                ? $request->ida_motoboy_id
                                : null,

                    ]);


                /*
                |--------------------------------------------------------------------------
                | Solicitações da IDA
                |--------------------------------------------------------------------------
                */

                foreach (
                    $solicitacoesIda
                    as $idSolicitacao
                ) {

                    $solicitacao =
                        $solicitacoesSelecionadas[
                            $idSolicitacao
                        ];


                    $quantidadePassageiros =
                        $solicitacao
                            ->quantidade_passageiros
                        ?? 1;


                    $viagem
                        ->solicitacoes()
                        ->attach(
                            $idSolicitacao,
                            [

                                'trecho_id' =>
                                    $trechoIda->id,

                                'quantidade_passageiros' =>
                                    $quantidadePassageiros,

                            ]
                        );


                    /*
                    |--------------------------------------------------------------------------
                    | Agendamento da IDA
                    |--------------------------------------------------------------------------
                    */

                    $agendamentoIda = Agendamento::create([

                        'solicitacao_id' =>
                            $solicitacao->id,

                        'veiculo_id' =>
                            $isMotoboy
                                ? null
                                : $trechoIda->veiculo_id,

                        'motorista_id' =>
                            $isMotoboy
                                ? null
                                : $trechoIda->motorista_id,

                        'motoboy_id' =>
                            $isMotoboy
                                ? $trechoIda->motoboy_id
                                : null,

                        'id_usuario_agendou' =>
                            auth()->id(),

                        'inicio' =>
                            $inicioIda,

                        'fim' =>
                            $fimIda,

                        'ativo' =>
                            true,
                        'observacao' =>
                            $request->observacao,

                        'status' =>
                            'AGENDADO',

                    ]);


                    $agendamentosCriados[] =
                        $agendamentoIda;


                    $solicitacao->update([

                        'status' =>
                            'AGENDADO',

                    ]);
                }
            }


            /*
            |--------------------------------------------------------------------------
            | TRECHO RETORNO
            |--------------------------------------------------------------------------
            */

            if (
                $solicitacoesRetorno->isNotEmpty()
            ) {

                $trechoRetorno =
                    ViagemTrecho::create([

                        'viagem_id' =>
                            $viagem->id,

                        'tipo' =>
                            'RETORNO',

                        'origem' =>
                            $request->retorno_origem,

                        'destino' =>
                            $request->retorno_destino,

                        'hora_saida' =>
                            $request->retorno_hora_saida,

                        'veiculo_id' =>
                            $isMotoboy
                                ? null
                                : $request->retorno_veiculo_id,

                        'motorista_id' =>
                            $isMotoboy
                                ? null
                                : $request->retorno_motorista_id,

                        'motoboy_id' =>
                            $isMotoboy
                                ? $request->retorno_motoboy_id
                                : null,

                    ]);


                /*
                |--------------------------------------------------------------------------
                | Vincula cada solicitação ao RETORNO
                |--------------------------------------------------------------------------
                |
                | IMPORTANTE:
                |
                | Uma mesma solicitação pode possuir:
                |
                |   IDA
                |   RETORNO
                |
                | dentro da mesma viagem.
                |
                | Por isso a tabela de vínculo não pode possuir
                | UNIQUE somente em:
                |
                |   viagem_id + solicitacao_id
                |
                | O trecho diferencia os dois vínculos.
                |
                */

                foreach (
                    $solicitacoesRetorno
                    as $idSolicitacao
                ) {

                    $solicitacao =
                        $solicitacoesSelecionadas[
                            $idSolicitacao
                        ];


                    $quantidadePassageiros =
                        $solicitacao
                            ->quantidade_passageiros
                        ?? 1;


                    $viagem
                        ->solicitacoes()
                        ->attach(
                            $idSolicitacao,
                            [

                                'trecho_id' =>
                                    $trechoRetorno->id,

                                'quantidade_passageiros' =>
                                    $quantidadePassageiros,

                            ]
                        );


                    /*
                    |--------------------------------------------------------------------------
                    | Agendamento do RETORNO
                    |--------------------------------------------------------------------------
                    */

                    $agendamentoRetorno = Agendamento::create([

                        'solicitacao_id' =>
                            $solicitacao->id,

                        'veiculo_id' =>
                            $isMotoboy
                                ? null
                                : $trechoRetorno->veiculo_id,

                        'motorista_id' =>
                            $isMotoboy
                                ? null
                                : $trechoRetorno->motorista_id,

                        'motoboy_id' =>
                            $isMotoboy
                                ? $trechoRetorno->motoboy_id
                                : null,

                        'id_usuario_agendou' =>
                            auth()->id(),

                        'inicio' =>
                            $inicioRetorno,

                        'fim' =>
                            $fimRetorno,

                        'ativo' =>
                            true,
                        'observacao' =>
                            $request->observacao,

                        'status' =>
                            'AGENDADO',

                    ]);


                    $agendamentosCriados[] =
                        $agendamentoRetorno;


                    /*
                    |--------------------------------------------------------------------------
                    | Atualiza solicitação
                    |--------------------------------------------------------------------------
                    */

                    $solicitacao->update([

                        'status' =>
                            'AGENDADO',

                    ]);
                }
            }


            /*
            |--------------------------------------------------------------------------
            | Commit
            |--------------------------------------------------------------------------
            */

            DB::commit();


            /*
            |--------------------------------------------------------------------------
            | NOTIFICA OS SOLICITANTES
            |--------------------------------------------------------------------------
            |
            | Somente após o COMMIT, cada usuário que solicitou um
            | transporte recebe a notificação de que sua solicitação
            | foi agendada.
            |
            | O fluxo de criação da viagem não depende da notificação:
            | qualquer falha na notificação é registrada no log e não
            | interfere na viagem/agendamento já gravado.
            |--------------------------------------------------------------------------
            */

            try {

                foreach (
                    $solicitacoesSelecionadas
                    as $solicitacaoNotificacao
                ) {

                    if (
                        empty(
                            $solicitacaoNotificacao
                                ->id_usuario_solicitante
                        )
                    ) {
                        continue;
                    }

                    Log::info(
                        'TRANSPORTES - CRIANDO NOTIFICAÇÃO DE VIAGEM PARA SOLICITANTE.',
                        [
                            'viagem_id' =>
                                $viagem->id,

                            'solicitacao_id' =>
                                $solicitacaoNotificacao->id,

                            'usuario_id' =>
                                $solicitacaoNotificacao
                                    ->id_usuario_solicitante,
                        ]
                    );

                    app(NotificacaoSistemaService::class)->criar(
                        usuarioId: (int)
                            $solicitacaoNotificacao
                                ->id_usuario_solicitante,

                        modulo: 'transportes',

                        tipo: 'transporte_agendado',

                        titulo: 'Transporte agendado',

                        mensagem:
                            'Sua solicitação de transporte #'
                            . $solicitacaoNotificacao->id
                            . ' foi agendada.',

                        url: route(
                            'transportes.solicitacoes.show',
                            $solicitacaoNotificacao->id
                        ),

                        registroId:
                            (int) $solicitacaoNotificacao->id,

                        usuarioOrigemId:
                            (int) auth()->id()
                    );
                }

            } catch (\Throwable $e) {

                Log::error(
                    'TRANSPORTES - ERRO AO CRIAR NOTIFICAÇÃO PARA SOLICITANTE.',
                    [
                        'viagem_id' =>
                            $viagem->id,

                        'mensagem' =>
                            $e->getMessage(),

                        'arquivo' =>
                            $e->getFile(),

                        'linha' =>
                            $e->getLine(),
                    ]
                );
            }


            /*
            |--------------------------------------------------------------------------
            | E-mail de confirmação do agendamento
            |--------------------------------------------------------------------------
            |
            | O envio ocorre somente após o commit para não interferir
            | na gravação da viagem/agendamento.
            |--------------------------------------------------------------------------
            */

            try {

                foreach (
                    $agendamentosCriados
                    as $agendamentoCriado
                ) {

                    Log::info(
                        'TRANSPORTES - CHEGOU NO ENVIO DO EMAIL NO CONTROLLER.',
                        [
                            'agendamento_id' =>
                                $agendamentoCriado->id,

                            'solicitacao_id' =>
                                $agendamentoCriado->solicitacao_id,
                        ]
                    );


                    EnviarConfirmacaoAgendamento::dispatch(
                        $agendamentoCriado
                    );
                }

            } catch (\Throwable $e) {

                Log::error(
                    'TRANSPORTES - ERRO AO CHAMAR AGENDAMENTO EMAIL SERVICE.',
                    [
                        'mensagem' =>
                            $e->getMessage(),

                        'arquivo' =>
                            $e->getFile(),

                        'linha' =>
                            $e->getLine(),
                    ]
                );
            }


            /*
            |--------------------------------------------------------------------------
            | Retorno
            |--------------------------------------------------------------------------
            */

            return redirect()
                ->route(
                    'transportes.viagens.index'
                )
                ->with(
                    'success',
                    $modoRetorno
                        ? 'Retorno agendado com sucesso na viagem existente.'
                        : 'Viagem criada com sucesso.'
                );


        } catch (\Exception $e) {

            DB::rollBack();

            throw $e;
        }
    }


    /*
    |--------------------------------------------------------------------------
    | ADICIONAR SOLICITAÇÃO EM VIAGEM EXISTENTE
    |--------------------------------------------------------------------------
    */

    public function adicionarSolicitacao($id)
    {
        $viagem = Viagem::with([
            'trechos.veiculo',
            'trechos.motorista',
            'trechos.motoboy',
            'solicitacoes.tipoServico',
            'solicitacoes.usuarioSolicitante',
            'solicitacoes.unidade',
        ])->findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | Trecho de IDA
        |--------------------------------------------------------------------------
        */

        $trechoIda = $viagem->trechos
            ->where('tipo', 'IDA')
            ->first();

        if (!$trechoIda) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    'A viagem não possui trecho de ida cadastrado.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Solicitações já vinculadas à IDA
        |--------------------------------------------------------------------------
        */

        $solicitacoesIda = $viagem->solicitacoes
            ->filter(function ($solicitacao) use ($trechoIda) {
                return (int) ($solicitacao->pivot->trecho_id ?? 0)
                    === (int) $trechoIda->id;
            })
            ->unique('id')
            ->values();

        $solicitacoesVinculadas = $solicitacoesIda
            ->pluck('id')
            ->values();

        /*
        |--------------------------------------------------------------------------
        | Tipo de serviço da viagem
        |--------------------------------------------------------------------------
        |
        | A criação da viagem não permite misturar tipos de serviço.
        | A mesma regra deve ser mantida ao adicionar uma nova solicitação.
        |--------------------------------------------------------------------------
        */

        $tipoServicoId = optional(
            $solicitacoesIda->first()
        )->tipo_servico_id;

        $tiposServicoPermitidos =
            (int) $tipoServicoId === 2
                ? [2]
                : [1, 3];

        /*
        |--------------------------------------------------------------------------
        | Ocupação atual
        |--------------------------------------------------------------------------
        */

        $ocupacaoAtual = $solicitacoesIda->sum(function ($solicitacao) {
            return (int) (
                $solicitacao->pivot->quantidade_passageiros
                ?? $solicitacao->quantidade_passageiros
                ?? 1
            );
        });

        /*
        |--------------------------------------------------------------------------
        | Vagas disponíveis
        |--------------------------------------------------------------------------
        */

        if ($trechoIda->motoboy) {
            $vagasDisponiveis = null;
        } elseif ($trechoIda->veiculo) {
            $vagasDisponiveis =
                $trechoIda->veiculo->capacidade
                - $ocupacaoAtual;
        } else {
            $vagasDisponiveis = null;
        }

        /*
        |--------------------------------------------------------------------------
        | Solicitações disponíveis
        |--------------------------------------------------------------------------
        */

        $solicitacoesQuery = Solicitacao::with([
            'tipoServico',
            'usuarioSolicitante',
            'unidade',
        ])
            ->where(
                'status',
                'APROVADO'
            )
            ->whereDate(
                'data_saida',
                $viagem->data_viagem
            )
            ->whereNotIn(
                'id',
                $solicitacoesVinculadas
            );

        /*
        |--------------------------------------------------------------------------
        | Janela de horário de ±3 horas
        |--------------------------------------------------------------------------
        |
        | A referência é o horário de saída do trecho de IDA da viagem.
        | Somente solicitações com horário de saída até 3 horas antes
        | ou até 3 horas depois serão disponibilizadas para inclusão.
        |--------------------------------------------------------------------------
        */

        $horaViagem =
            Carbon::parse(
                $trechoIda->hora_saida
            );

        $horaMinima =
            $horaViagem
                ->copy()
                ->subHours(3)
                ->format('H:i:s');

        $horaMaxima =
            $horaViagem
                ->copy()
                ->addHours(3)
                ->format('H:i:s');

        $solicitacoesQuery->whereBetween(
            'hora_saida',
            [
                $horaMinima,
                $horaMaxima,
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Mantém o mesmo tipo de serviço
        |--------------------------------------------------------------------------
        */

        if ($tipoServicoId !== null) {
            $solicitacoesQuery->whereIn(
                'tipo_servico_id',
                $tiposServicoPermitidos
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Não permite solicitação que já possua IDA em outra viagem
        |--------------------------------------------------------------------------
        */

        $solicitacoesQuery->whereNotExists(function ($query) {
            $query->select(
                DB::raw(1)
            )
                ->from(
                    'transportes_viagem_solicitacoes as vs'
                )
                ->join(
                    'transportes_viagem_trechos as vt',
                    'vt.id',
                    '=',
                    'vs.trecho_id'
                )
                ->whereColumn(
                    'vs.solicitacao_id',
                    'transportes_solicitacoes.id'
                )
                ->where(
                    'vt.tipo',
                    'IDA'
                );
        });

        $solicitacoes = $solicitacoesQuery
            ->orderBy('hora_saida')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Resolve origem/destino para tipos que utilizam unidade
        |--------------------------------------------------------------------------
        */

        $solicitacoes->each(function ($item) {
            if (!in_array(
                (int) $item->tipo_servico_id,
                [2, 3],
                true
            )) {
                return;
            }

            if ($item->id_unidade_origem) {
                $item->origem = Unidade::where(
                    'idunidade',
                    $item->id_unidade_origem
                )->value('unidade');
            }

            if ($item->id_unidade_destino) {
                $item->destino = Unidade::where(
                    'idunidade',
                    $item->id_unidade_destino
                )->value('unidade');
            }
        });

        /*
        |--------------------------------------------------------------------------
        | PARADAS E ANEXOS DAS SOLICITAÇÕES
        |--------------------------------------------------------------------------
        |
        | Cada solicitação exibida na tela recebe somente suas próprias
        | paradas e seus próprios anexos.
        |
        */
        $solicitacaoIds = $solicitacoes
            ->pluck('id')
            ->values();

        $paradasPorSolicitacao = RemanejamentoParada::query()
            ->leftJoin(
                'unidades as unidade_parada',
                'unidade_parada.idunidade',
                '=',
                'transportes_remanejamento_paradas.idunidade'
            )
            ->whereIn(
                'transportes_remanejamento_paradas.solicitacao_id',
                $solicitacaoIds
            )
            ->orderBy(
                'transportes_remanejamento_paradas.ordem'
            )
            ->select(
                'transportes_remanejamento_paradas.*',
                'unidade_parada.unidade as unidade_parada'
            )
            ->get()
            ->groupBy('solicitacao_id');

        $anexosPorSolicitacao = SolicitacaoAnexo::query()
            ->whereIn(
                'solicitacao_id',
                $solicitacaoIds
            )
            ->orderBy('created_at')
            ->get()
            ->groupBy('solicitacao_id');

        $solicitacoes->each(function ($solicitacao) use (
            $paradasPorSolicitacao,
            $anexosPorSolicitacao
        ) {
            $paradas = $paradasPorSolicitacao->get(
                $solicitacao->id,
                collect()
            )->values();

            /*
            |--------------------------------------------------------------------------
            | Normaliza o nome da unidade da parada
            |--------------------------------------------------------------------------
            |
            | Em algumas instalações o campo unidade pode chegar serializado
            | como JSON. A View deve receber somente o nome da unidade.
            |
            */
            $paradas->each(function ($parada) {
                $valor = $parada->unidade_parada ?? null;

                if (is_string($valor)) {
                    $json = json_decode($valor, true);

                    if (
                        json_last_error() === JSON_ERROR_NONE
                        && is_array($json)
                    ) {
                        $parada->unidade_parada =
                            $json['unidade']
                            ?? $json['descricao']
                            ?? null;
                    }
                }
            });

            $solicitacao->paradas = $paradas;

            $solicitacao->anexos =
                $anexosPorSolicitacao->get(
                    $solicitacao->id,
                    collect()
                )->values();
        });

        return view(
            'transportes.viagens.adicionar',
            compact(
                'viagem',
                'trechoIda',
                'solicitacoes',
                'ocupacaoAtual',
                'vagasDisponiveis'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | GRAVA ADIÇÃO DE SOLICITAÇÃO EM VIAGEM EXISTENTE
    |--------------------------------------------------------------------------
    */

    public function adicionarSolicitacaoStore(
        Request $request,
        $id
    ) {
        $request->validate([
            'solicitacoes_ids' => [
                'required',
                'array',
                'min:1',
            ],
            'solicitacoes_ids.*' => [
                'integer',
                'exists:transportes_solicitacoes,id',
            ],
        ]);

        DB::beginTransaction();

        try {
            $viagem = Viagem::with([
                'trechos.veiculo',
                'trechos.motorista',
                'trechos.motoboy',
                'solicitacoes.tipoServico',
            ])->findOrFail($id);

            /*
            |--------------------------------------------------------------------------
            | Trecho de IDA
            |--------------------------------------------------------------------------
            */

            $trechoIda = $viagem->trechos
                ->where('tipo', 'IDA')
                ->first();

            if (!$trechoIda) {
                DB::rollBack();

                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'Trecho de ida não encontrado.'
                    );
            }

            /*
            |--------------------------------------------------------------------------
            | Solicitações já vinculadas à IDA
            |--------------------------------------------------------------------------
            */

            $solicitacoesIda = $viagem->solicitacoes
                ->filter(function ($solicitacao) use ($trechoIda) {
                    return (int) ($solicitacao->pivot->trecho_id ?? 0)
                        === (int) $trechoIda->id;
                })
                ->unique('id')
                ->values();

            $idsVinculados = $solicitacoesIda
                ->pluck('id')
                ->values();

            /*
            |--------------------------------------------------------------------------
            | Não permite adicionar novamente uma solicitação
            |--------------------------------------------------------------------------
            */

            $idsSelecionados = collect(
                $request->input('solicitacoes_ids', [])
            )
                ->map(
                    fn ($idSolicitacao) => (int) $idSolicitacao
                )
                ->unique()
                ->values();

            $duplicados = $idsSelecionados
                ->intersect($idsVinculados);

            if ($duplicados->isNotEmpty()) {
                DB::rollBack();

                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'Uma ou mais solicitações selecionadas já estão vinculadas à viagem.'
                    );
            }

            /*
            |--------------------------------------------------------------------------
            | Carrega solicitações selecionadas
            |--------------------------------------------------------------------------
            */

            $solicitacoes = Solicitacao::with([
                'tipoServico',
                'usuarioSolicitante',
            ])
                ->whereIn(
                    'id',
                    $idsSelecionados
                )
                ->get()
                ->keyBy('id');

            if (
                $solicitacoes->count()
                !==
                $idsSelecionados->count()
            ) {
                DB::rollBack();

                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'Uma ou mais solicitações selecionadas não foram encontradas.'
                    );
            }

            /*
            |--------------------------------------------------------------------------
            | Valida status, data e tipo de serviço
            |--------------------------------------------------------------------------
            */

            $tipoServicoId = optional(
                $solicitacoesIda->first()
            )->tipo_servico_id;

            foreach ($solicitacoes as $solicitacao) {
                if ($solicitacao->status !== 'APROVADO') {
                    DB::rollBack();

                    return back()
                        ->withInput()
                        ->with(
                            'error',
                            "A solicitação #{$solicitacao->id} não está com status APROVADO."
                        );
                }

                if (
                    Carbon::parse(
                        $solicitacao->data_saida
                    )->format('Y-m-d')
                    !==
                    Carbon::parse(
                        $viagem->data_viagem
                    )->format('Y-m-d')
                ) {
                    DB::rollBack();

                    return back()
                        ->withInput()
                        ->with(
                            'error',
                            "A solicitação #{$solicitacao->id} possui uma data diferente da viagem."
                        );
                }

                if (
                    $tipoServicoId !== null
                    &&
                    !in_array(
                        (int) $solicitacao->tipo_servico_id,
                        (
                            (int) $tipoServicoId === 2
                                ? [2]
                                : [1, 3]
                        ),
                        true
                    )
                ) {
                    DB::rollBack();

                    return back()
                        ->withInput()
                        ->with(
                            'error',
                            'Não é permitido incluir Motoboy em viagem de Transporte ou Remanejamento.'
                        );
                }

                if (
                    $this->solicitacaoTemTrecho(
                        $solicitacao->id,
                        'IDA'
                    )
                ) {
                    DB::rollBack();

                    return back()
                        ->withInput()
                        ->with(
                            'error',
                            "A solicitação #{$solicitacao->id} já possui a ida agendada."
                        );
                }
            }

            /*
            |--------------------------------------------------------------------------
            | Capacidade
            |--------------------------------------------------------------------------
            */

            $ocupacaoAtual = $solicitacoesIda->sum(
                function ($solicitacao) {
                    return (int) (
                        $solicitacao->pivot->quantidade_passageiros
                        ?? $solicitacao->quantidade_passageiros
                        ?? 1
                    );
                }
            );

            $novosPassageiros = $solicitacoes->sum(
                function ($solicitacao) {
                    return (int) (
                        $solicitacao->quantidade_passageiros
                        ?? 1
                    );
                }
            );

            $isMotoboy = (bool) $trechoIda->motoboy;

            if (!$isMotoboy) {
                if (!$trechoIda->veiculo) {
                    DB::rollBack();

                    return back()
                        ->withInput()
                        ->with(
                            'error',
                            'O trecho de ida não possui veículo cadastrado.'
                        );
                }

                $capacidade =
                    (int) $trechoIda->veiculo->capacidade;

                if (
                    $ocupacaoAtual + $novosPassageiros
                    >
                    $capacidade
                ) {
                    DB::rollBack();

                    return back()
                        ->withInput()
                        ->with(
                            'error',
                            "Não é possível adicionar. Capacidade {$capacidade} lugares. Ocupação atual {$ocupacaoAtual}. Novos passageiros {$novosPassageiros}."
                        );
                }
            }

            /*
            |--------------------------------------------------------------------------
            | Recupera o intervalo real do agendamento da IDA
            |--------------------------------------------------------------------------
            |
            | O horário final não pertence ao trecho. Ele está no agendamento.
            | Para uma nova solicitação da mesma viagem, reutilizamos exatamente
            | o mesmo início e fim do trecho.
            |--------------------------------------------------------------------------
            */

            $agendamentoModelo = null;

            foreach ($solicitacoesIda as $solicitacaoExistente) {
                $agendamentoModelo = Agendamento::where(
                    'solicitacao_id',
                    $solicitacaoExistente->id
                )
                    ->where('ativo', true)
                    ->whereNotNull('inicio')
                    ->whereNotNull('fim')
                    ->orderByDesc('id')
                    ->first();

                if ($agendamentoModelo) {
                    break;
                }
            }

            if (!$agendamentoModelo) {
                $inicio = Carbon::createFromFormat(
                    'Y-m-d H:i',
                    Carbon::parse(
                        $viagem->data_viagem
                    )->format('Y-m-d')
                    . ' '
                    . substr(
                        $trechoIda->hora_saida,
                        0,
                        5
                    )
                );

                $fim = $inicio->copy()->addHour();
            } else {
                $inicio = Carbon::parse(
                    $agendamentoModelo->inicio
                );

                $fim = Carbon::parse(
                    $agendamentoModelo->fim
                );
            }

            /*
            |--------------------------------------------------------------------------
            | Cria os vínculos e os agendamentos
            |--------------------------------------------------------------------------
            */

            $agendamentosCriados = [];

            foreach ($solicitacoes as $solicitacao) {
                $quantidadePassageiros =
                    (int) (
                        $solicitacao->quantidade_passageiros
                        ?? 1
                    );

                $viagem->solicitacoes()->attach(
                    $solicitacao->id,
                    [
                        'trecho_id' =>
                            $trechoIda->id,
                        'quantidade_passageiros' =>
                            $quantidadePassageiros,
                    ]
                );

                $agendamentoCriado = Agendamento::create([
                    'solicitacao_id' =>
                        $solicitacao->id,
                    'veiculo_id' =>
                        $isMotoboy
                            ? null
                            : $trechoIda->veiculo_id,
                    'motorista_id' =>
                        $isMotoboy
                            ? null
                            : $trechoIda->motorista_id,
                    'motoboy_id' =>
                        $isMotoboy
                            ? $trechoIda->motoboy_id
                            : null,
                    'id_usuario_agendou' =>
                        auth()->id(),
                    'inicio' =>
                        $inicio,
                    'fim' =>
                        $fim,
                    'ativo' =>
                        true,
                    'observacao' =>
                        $request->observacao,

                    'status' =>
                        'AGENDADO',
                ]);

                $agendamentosCriados[] =
                    $agendamentoCriado;

                $solicitacao->update([
                    'status' =>
                        'AGENDADO',
                ]);
            }

            DB::commit();

            /*
            |--------------------------------------------------------------------------
            | E-mail
            |--------------------------------------------------------------------------
            */

            try {
                foreach (
                    $agendamentosCriados
                    as $agendamentoCriado
                ) {
                    EnviarConfirmacaoAgendamento::dispatch(
                        $agendamentoCriado
                    );
                }
            } catch (\Throwable $e) {
                Log::error(
                    'TRANSPORTES - ERRO AO ENVIAR EMAIL AO ADICIONAR SOLICITAÇÃO.',
                    [
                        'mensagem' =>
                            $e->getMessage(),
                        'arquivo' =>
                            $e->getFile(),
                        'linha' =>
                            $e->getLine(),
                    ]
                );
            }

            return redirect()
                ->route(
                    'transportes.viagens.show',
                    $viagem->id
                )
                ->with(
                    'success',
                    'Solicitação adicionada na viagem com sucesso.'
                );

        } catch (\Exception $e) {
            DB::rollBack();

            throw $e;
        }
    }


    /*
    |--------------------------------------------------------------------------
    | VERIFICAR DISPONIBILIDADE
    |--------------------------------------------------------------------------
    */

    private function verificarDisponibilidade(
        $veiculoId,
        $motoristaId,
        $motoboyId,
        $inicio,
        $fim
    ) {

        /*
        |--------------------------------------------------------------------------
        | Veículo
        |--------------------------------------------------------------------------
        */

        if ($veiculoId) {

            $conflitoVeiculo =
                Agendamento::where(
                    'veiculo_id',
                    $veiculoId
                )
                    ->where(
                        'ativo',
                        true
                    )
                    ->where(
                        function ($query)
                        use (
                            $inicio,
                            $fim
                        ) {

                            $query
                                ->where(
                                    'inicio',
                                    '<',
                                    $fim
                                )
                                ->where(
                                    'fim',
                                    '>',
                                    $inicio
                                );
                        }
                    )
                    ->exists();


            if ($conflitoVeiculo) {

                return [

                    'erro' =>
                        true,

                    'mensagem' =>
                        'O veículo já possui uma viagem agendada neste horário.',

                ];
            }
        }


        /*
        |--------------------------------------------------------------------------
        | Motorista
        |--------------------------------------------------------------------------
        */

        if ($motoristaId) {

            $conflitoMotorista =
                Agendamento::where(
                    'motorista_id',
                    $motoristaId
                )
                    ->where(
                        'ativo',
                        true
                    )
                    ->where(
                        function ($query)
                        use (
                            $inicio,
                            $fim
                        ) {

                            $query
                                ->where(
                                    'inicio',
                                    '<',
                                    $fim
                                )
                                ->where(
                                    'fim',
                                    '>',
                                    $inicio
                                );
                        }
                    )
                    ->exists();


            if ($conflitoMotorista) {

                return [

                    'erro' =>
                        true,

                    'mensagem' =>
                        'O motorista já possui uma viagem agendada neste horário.',

                ];
            }
        }


        /*
        |--------------------------------------------------------------------------
        | Motoboy
        |--------------------------------------------------------------------------
        */

        if ($motoboyId) {

            $conflitoMotoboy =
                Agendamento::where(
                    'motoboy_id',
                    $motoboyId
                )
                    ->where(
                        'ativo',
                        true
                    )
                    ->where(
                        function ($query)
                        use (
                            $inicio,
                            $fim
                        ) {

                            $query
                                ->where(
                                    'inicio',
                                    '<',
                                    $fim
                                )
                                ->where(
                                    'fim',
                                    '>',
                                    $inicio
                                );
                        }
                    )
                    ->exists();


            if ($conflitoMotoboy) {

                return [

                    'erro' =>
                        true,

                    'mensagem' =>
                        'O motoboy já possui uma viagem agendada neste horário.',

                ];
            }
        }


        return [

            'erro' =>
                false,

        ];
    }


    /*
    |--------------------------------------------------------------------------
    | VERIFICA SE A SOLICITAÇÃO JÁ POSSUI DETERMINADO TRECHO
    |--------------------------------------------------------------------------
    */

    private function solicitacaoTemTrecho(
        int $solicitacaoId,
        string $tipo
    ): bool {

        return DB::table(
            'transportes_viagem_solicitacoes as vs'
        )
            ->join(
                'transportes_viagem_trechos as vt',
                'vt.id',
                '=',
                'vs.trecho_id'
            )
            ->join(
                'transportes_solicitacoes as s',
                's.id',
                '=',
                'vs.solicitacao_id'
            )
            ->where(
                'vs.solicitacao_id',
                $solicitacaoId
            )
            ->where(
                'vt.tipo',
                $tipo
            )
            ->where(
                's.status',
                '!=',
                'CANCELADO'
            )
            ->where(
                's.excluido',
                false
            )
            ->exists();
    }


    /*
    |--------------------------------------------------------------------------
    | IDENTIFICA MOTOBOY
    |--------------------------------------------------------------------------
    */

    private function solicitacaoEhMotoboy(
        Solicitacao $solicitacao
    ): bool {

        $descricao =
            $solicitacao
                ->tipoServico
                ->descricao
            ?? '';


        return strtoupper(
            trim($descricao)
        ) === 'MOTOBOY';
    }


    /*
    |--------------------------------------------------------------------------
    | REMOVER SOLICITAÇÃO
    |--------------------------------------------------------------------------
    */

    public function removerSolicitacao(
        Request $request,
        $viagemId,
        $solicitacaoId
    ) {

        DB::beginTransaction();


        try {

            $viagem =
                Viagem::with([
                    'solicitacoes' => function ($query) {
                        $query->where(
                            'transportes_solicitacoes.status',
                            '!=',
                            'CANCELADO'
                        )
                            ->where(
                                'transportes_solicitacoes.excluido',
                                false
                            );
                    }
                ])
                    ->findOrFail(
                        $viagemId
                    );


            $solicitacao =
                Solicitacao::findOrFail(
                    $solicitacaoId
                );


            /*
            |--------------------------------------------------------------------------
            | Confirma que a solicitação pertence à viagem
            |--------------------------------------------------------------------------
            */

            $vinculoExiste =
                $viagem->solicitacoes
                    ->contains(
                        'id',
                        $solicitacaoId
                    );


            if (!$vinculoExiste) {

                DB::rollBack();

                return redirect()
                    ->back()
                    ->with(
                        'error',
                        'A solicitação não está vinculada a esta viagem.'
                    );
            }


            /*
            |--------------------------------------------------------------------------
            | Conta somente solicitações ativas
            |--------------------------------------------------------------------------
            */

            $totalSolicitacoes =
                $viagem
                    ->solicitacoes
                    ->unique('id')
                    ->count();


            /*
            |--------------------------------------------------------------------------
            | Última solicitação
            |--------------------------------------------------------------------------
            */

            if ($request->boolean('cancelar_viagem')) {

                $motivoCancelamento = trim(
                    (string) $request->input('motivo_cancelamento')
                );


                if ($motivoCancelamento === '') {

                    DB::rollBack();

                    return redirect()
                        ->back()
                        ->with(
                            'error',
                            'Informe o motivo do cancelamento da viagem.'
                        );
                }


                if (mb_strlen($motivoCancelamento) > 1000) {

                    DB::rollBack();

                    return redirect()
                        ->back()
                        ->with(
                            'error',
                            'O motivo do cancelamento pode ter no máximo 1000 caracteres.'
                        );
                }


                Agendamento::where(
                    'solicitacao_id',
                    $solicitacao->id
                )
                    ->update([

                        'status' =>
                            'CANCELADO',

                        'ativo' =>
                            false,

                        'motivo_cancelamento' =>
                            $motivoCancelamento,

                        'cancelado_por' =>
                            auth()->id(),

                        'cancelado_em' =>
                            now(),

                    ]);


                $solicitacao->update([

                    'status' =>
                        'CANCELADO',

                ]);


                $viagem->update([

                    'status' =>
                        'CANCELADA',

                ]);


                DB::commit();


                /*
                |--------------------------------------------------------------------------
                | E-mail de cancelamento
                |--------------------------------------------------------------------------
                |
                | O cancelamento já foi confirmado no banco. Somente agora
                | colocamos o envio do e-mail na fila.
                |
                */

                try {

                    EnviarCancelamento::dispatch(
                        $solicitacao
                    );

                } catch (\Throwable $e) {

                    Log::error(
                        'TRANSPORTES - ERRO AO ENFILEIRAR EMAIL DE CANCELAMENTO DA VIAGEM.',
                        [
                            'mensagem' =>
                                $e->getMessage(),

                            'arquivo' =>
                                $e->getFile(),

                            'linha' =>
                                $e->getLine(),

                            'solicitacao_id' =>
                                $solicitacao->id,

                            'viagem_id' =>
                                $viagem->id,
                        ]
                    );
                }


                return redirect()
                    ->route(
                        'transportes.viagens.index'
                    )
                    ->with(
                        'success',
                        'Viagem cancelada com sucesso.'
                    );
            }


            /*
            |--------------------------------------------------------------------------
            | Remove somente a solicitação
            |--------------------------------------------------------------------------
            */

            Agendamento::where(
                'solicitacao_id',
                $solicitacao->id
            )
                ->update([

                    'status' =>
                        'CANCELADO',

                    'ativo' =>
                        false,

                    'motivo_cancelamento' =>
                        'Removido da viagem',

                    'cancelado_por' =>
                        auth()->id(),

                    'cancelado_em' =>
                        now(),

                ]);


            $viagem->solicitacoes()
                ->detach(
                    $solicitacaoId
                );


            $solicitacao->update([

                'status' =>
                    'CANCELADO',

            ]);


            DB::commit();


            return redirect()
                ->back()
                ->with(
                    'success',
                    'Solicitação removida da viagem.'
                );


        } catch (\Exception $e) {

            DB::rollBack();

            throw $e;
        }
    }
}