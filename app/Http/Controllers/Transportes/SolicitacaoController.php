<?php

namespace App\Http\Controllers\Transportes;
use App\Events\TransportesAtualizados;
use App\Http\Controllers\Controller;
use App\Models\Transportes\TipoServico;
use App\Models\Transportes\Solicitacao;
use App\Models\Transportes\Agendamento;
use App\Models\Transportes\RemanejamentoParada;
use App\Models\Transportes\SolicitacaoAnexo;
use App\Models\Transportes\TransportesUsuario;
use App\Models\Transportes\Veiculo;
use App\Models\Transportes\Motorista;
use App\Models\Transportes\Viagem;
use App\Models\Unidade;
use App\Models\User;
use App\Services\Transportes\PrazoSolicitacaoService;
use App\Services\Transportes\CancelamentoEmailService;
use App\Services\NotificacaoSistemaService;
use App\Jobs\EnviarCancelamento;
use App\Events\TransportesSolicitacaoCriada;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SolicitacaoController extends Controller
{
    /**
     * ================================================================
     * LISTAGEM DAS SOLICITAÇÕES DO USUÁRIO
     * ================================================================
     *
     * PENDENTE  -> aparece
     * APROVADO  -> aparece
     * AGENDADO  -> NÃO aparece
     * REPROVADO -> NÃO aparece
     * CANCELADO -> NÃO aparece
     */
    public function index()
    {
        $solicitacoes = Solicitacao::query()

            ->where(
                'transportes_solicitacoes.id_usuario_solicitante',
                Auth::id()
            )

            ->where(
                'transportes_solicitacoes.excluido',
                false
            )

            ->leftJoin(
                'transportes_tipos_servicos',
                'transportes_tipos_servicos.id',
                '=',
                'transportes_solicitacoes.tipo_servico_id'
            )

            ->leftJoin(
                'unidades',
                'unidades.idunidade',
                '=',
                'transportes_solicitacoes.idunidade'
            )

            ->leftJoin(
                'unidades as unidade_origem',
                'unidade_origem.idunidade',
                '=',
                'transportes_solicitacoes.id_unidade_origem'
            )

            ->leftJoin(
                'unidades as unidade_destino',
                'unidade_destino.idunidade',
                '=',
                'transportes_solicitacoes.id_unidade_destino'
            )

            ->select(
                'transportes_solicitacoes.*',
                'transportes_tipos_servicos.descricao as tipo_servico',
                'unidades.unidade',
                'unidade_origem.unidade as unidade_origem',
                'unidade_destino.unidade as unidade_destino'
            )
            ->selectSub(
                RemanejamentoParada::selectRaw('COUNT(*)')
                    ->whereColumn(
                        'transportes_remanejamento_paradas.solicitacao_id',
                        'transportes_solicitacoes.id'
                    ),
                'paradas_count'
            )
            ->selectSub(
                SolicitacaoAnexo::selectRaw('COUNT(*)')
                    ->whereColumn(
                        'transportes_solicitacao_anexos.solicitacao_id',
                        'transportes_solicitacoes.id'
                    ),
                'anexos_count'
            )

            ->orderByDesc(
                'transportes_solicitacoes.id'
            )

            ->get();

        /*
        |--------------------------------------------------------------------------
        | PARADAS DO REMANEJAMENTO
        |--------------------------------------------------------------------------
        |
        | Carrega as paradas de uma única vez, incluindo o nome da unidade.
        | Quando a parada foi cadastrada como "Outros", o campo local será
        | utilizado pela View.
        |
        */

        $paradasPorSolicitacao = RemanejamentoParada::query()
            ->leftJoin(
                'unidades as unidade_parada',
                'unidade_parada.idunidade',
                '=',
                'transportes_remanejamento_paradas.idunidade'
            )
            ->whereIn(
                'transportes_remanejamento_paradas.solicitacao_id',
                $solicitacoes->pluck('id')
            )
            ->orderBy('transportes_remanejamento_paradas.ordem')
            ->select(
                'transportes_remanejamento_paradas.*',
                'unidade_parada.unidade as unidade'
            )
            ->get()
            ->groupBy('solicitacao_id');

        /*
        |--------------------------------------------------------------------------
        | ANEXOS
        |--------------------------------------------------------------------------
        |
        | Carrega os anexos das solicitações em uma única consulta.
        | Isso evita uma consulta ao banco para cada linha da listagem.
        |
        */

        $anexosPorSolicitacao = SolicitacaoAnexo::query()
            ->whereIn(
                'solicitacao_id',
                $solicitacoes->pluck('id')
            )
            ->orderBy('created_at')
            ->get()
            ->groupBy('solicitacao_id');

        $solicitacoes->each(function ($solicitacao) use ($paradasPorSolicitacao, $anexosPorSolicitacao) {

            $solicitacao->setRelation(
                'anexos',
                $anexosPorSolicitacao->get(
                    $solicitacao->id,
                    collect()
                )
            );

            $solicitacao->paradas =
                $paradasPorSolicitacao->get(
                    $solicitacao->id,
                    collect()
                );

            $tipoServico =
                (int) $solicitacao->tipo_servico_id;

            if (
                in_array(
                    $tipoServico,
                    [2, 3],
                    true
                )
            ) {

                $solicitacao->origem_exibicao =
                    $solicitacao->unidade_origem
                    ?: ($solicitacao->origem ?? '-');

                $solicitacao->destino_exibicao =
                    $solicitacao->unidade_destino
                    ?: ($solicitacao->destino ?? '-');

            } else {

                $solicitacao->origem_exibicao =
                    $solicitacao->origem ?? '-';

                $solicitacao->destino_exibicao =
                    $solicitacao->destino ?? '-';
            }

        });

        return view(
            'transportes.solicitacoes.index',
            compact('solicitacoes')
        );
    }

    /**
     * ================================================================
     * CREATE
     * ================================================================
     */
    public function create()
    {
        $tipos = TipoServico::where(
            'ativo',
            true
        )
            ->orderBy('descricao')
            ->get();

    $unidades = Unidade::where(
    'apagado',
    0
)
    ->orderBy(
        'unidade'
    )
    ->get();
        $prazoHoras = app(
            PrazoSolicitacaoService::class
        )->getHorasPrazo();

        return view(
            'transportes.solicitacoes.create',
            compact(
                'tipos',
                'unidades',
                'prazoHoras'
            )
        );
    }


    /**
     * ================================================================
     * STORE
     * ================================================================
     */
   /**
 * ================================================================
 * STORE
 * ================================================================
 */
public function store(Request $request)
{
    /*
    |--------------------------------------------------------------------------
    | Validação inicial
    |--------------------------------------------------------------------------
    */

    $request->validate([

        'tipo_servico_id' => [
            'required',
            'exists:transportes_tipos_servicos,id'
        ]

    ]);


    /*
    |--------------------------------------------------------------------------
    | HORÁRIO DE SOLICITAÇÃO - MOTOBOY / REMANEJAMENTO
    |--------------------------------------------------------------------------
    |
    | O fechamento considera o horário em que a solicitação está sendo enviada.
    | A data/hora de utilização do serviço não interfere nesta trava.
    |
    */

    $tipoServico = (int) $request->tipo_servico_id;

    if (in_array($tipoServico, [2, 3], true)) {

        $horaAtual = now();

        $inicioPermitido = Carbon::createFromTime(
            7,
            0,
            0
        );

        $fimPermitido = Carbon::createFromTime(
            17,
            0,
            0
        );

        if (
            $horaAtual->lt($inicioPermitido)
            ||
            $horaAtual->gt($fimPermitido)
        ) {

            return back()
                ->withInput()
                ->with(
                    'error',
                    'O fechamento de transporte já foi finalizado. As solicitações de Motoboy e Remanejamento estão disponíveis somente das 07:00 às 17:00.'
                );
        }
    }


    /*
    |--------------------------------------------------------------------------
    | Criação
    |--------------------------------------------------------------------------
    */

    $solicitacao = new Solicitacao();

    $solicitacao->idunidade =
        Auth::user()->idunidade;

    $solicitacao->id_usuario_solicitante =
        Auth::id();

    $solicitacao->tipo_servico_id =
        $request->tipo_servico_id;


    /*
    |--------------------------------------------------------------------------
    | PASSAGEIROS
    |--------------------------------------------------------------------------
    */

    switch ((int) $request->tipo_servico_id) {

        case 1:

            $request->validate([

                'passageiros' => [
                    'required',
                    'string'
                ],

                'quantidade_passageiros' => [
                    'required',
                    'integer',
                    'min:1',
                    'max:50'
                ],

                'motivo_passageiro' => [
                    'required',
                    'string'
                ],

                'origem_passageiro' => [
                    'required',
                    'string'
                ],

                'destino_passageiro' => [
                    'required',
                    'string'
                ],

                'data_saida_passageiro' => [
                    'required',
                    'date'
                ],

                'hora_saida_passageiro' => [
                    'required'
                ]

            ]);


            $solicitacao->passageiro =
                $request->passageiros;

            $solicitacao->quantidade_passageiros =
                $request->quantidade_passageiros;

            $solicitacao->motivo =
                $request->motivo_passageiro;

            $solicitacao->origem =
                $request->origem_passageiro;

            $solicitacao->destino =
                $request->destino_passageiro;

            $solicitacao->data_saida =
                $request->data_saida_passageiro;

            $solicitacao->hora_saida =
                $request->hora_saida_passageiro;

            $solicitacao->necessita_retorno =
                $request->filled(
                    'necessita_retorno'
                );


            /*
            |--------------------------------------------------------------------------
            | RETORNO PASSAGEIROS
            |--------------------------------------------------------------------------
            */

            if ($solicitacao->necessita_retorno) {

                $request->validate([

                    'data_retorno' => [
                        'required',
                        'date'
                    ],

                    'hora_retorno' => [
                        'required'
                    ]

                ]);


                $solicitacao->data_retorno =
                    $request->data_retorno;

                $solicitacao->hora_retorno =
                    $request->hora_retorno;

            } else {

                $solicitacao->data_retorno =
                    null;

                $solicitacao->hora_retorno =
                    null;
            }


            $solicitacao->observacao =
                $request->observacao_passageiro;

            break;


        /*
        |--------------------------------------------------------------------------
        | MOTOBOY
        |--------------------------------------------------------------------------
        */

        case 2:

            $request->validate([

                'tipo_motoboy' => [
                    'required'
                ],

                'motivo_motoboy' => [
                    'required',
                    'string'
                ],

                'descricao_documento' => [
                    'required',
                    'string'
                ],

                'unidade_origem_motoboy' => [
                    'nullable'
                ],

                'unidade_destino_motoboy' => [
                    'nullable'
                ],

                'origem_motoboy' => [
                    'nullable',
                    'string'
                ],

                'destino_motoboy' => [
                    'nullable',
                    'string'
                ],

                'data_saida_motoboy' => [
                    'required',
                    'date'
                ],

                'hora_saida_motoboy' => [
                    'nullable',
                    'date_format:H:i',
                    'required_without:motoboy_sem_horario'
                ],

                'motoboy_sem_horario' => [
                    'nullable',
                    'boolean'
                ]

            ]);

            switch ($request->tipo_motoboy) {

                case 'RETIRADA':

                    $solicitacao->retirada_documento =
                        true;

                    $solicitacao->entrega_documento =
                        false;

                    break;


                case 'ENTREGA':

                    $solicitacao->retirada_documento =
                        false;

                    $solicitacao->entrega_documento =
                        true;

                    break;


                default:

                    $solicitacao->retirada_documento =
                        true;

                    $solicitacao->entrega_documento =
                        true;

                    break;
            }


            $solicitacao->motivo =
                $request->motivo_motoboy;

            $solicitacao->descricao_documento =
                $request->descricao_documento;


            /*
            |--------------------------------------------------------------------------
            | ORIGEM DO MOTOBOY
            |--------------------------------------------------------------------------
            */

            $unidadeOrigemMotoboy =
                $request->input('unidade_origem_motoboy');

            $origemMotoboy =
                trim((string) $request->input('origem_motoboy'));


            if (
                $unidadeOrigemMotoboy
                &&
                $unidadeOrigemMotoboy !== 'OUTROS'
            ) {

                $request->validate([
                    'unidade_origem_motoboy' => [
                        'exists:unidades,idunidade'
                    ]
                ]);

                $solicitacao->id_unidade_origem =
                    $unidadeOrigemMotoboy;

                $solicitacao->origem = null;

            } elseif (
                $unidadeOrigemMotoboy === 'OUTROS'
            ) {

                if ($origemMotoboy === '') {

                    return back()
                        ->withInput()
                        ->with(
                            'error',
                            'Informe a origem quando selecionar Outros.'
                        );
                }

                $solicitacao->id_unidade_origem = null;

                $solicitacao->origem =
                    $origemMotoboy;

            } else {

                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'Selecione a unidade de origem ou escolha Outros e informe a origem.'
                    );
            }


            /*
            |--------------------------------------------------------------------------
            | DESTINO DO MOTOBOY
            |--------------------------------------------------------------------------
            */

            $unidadeDestinoMotoboy =
                $request->input('unidade_destino_motoboy');

            $destinoMotoboy =
                trim((string) $request->input('destino_motoboy'));


            if (
                $unidadeDestinoMotoboy
                &&
                $unidadeDestinoMotoboy !== 'OUTROS'
            ) {

                $request->validate([
                    'unidade_destino_motoboy' => [
                        'exists:unidades,idunidade'
                    ]
                ]);

                $solicitacao->id_unidade_destino =
                    $unidadeDestinoMotoboy;

                $solicitacao->destino = null;

            } elseif (
                $unidadeDestinoMotoboy === 'OUTROS'
            ) {

                if ($destinoMotoboy === '') {

                    return back()
                        ->withInput()
                        ->with(
                            'error',
                            'Informe o destino quando selecionar Outros.'
                        );
                }

                $solicitacao->id_unidade_destino = null;

                $solicitacao->destino =
                    $destinoMotoboy;

            } else {

                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'Selecione a unidade de destino ou escolha Outros e informe o destino.'
                    );
            }


            /*
            |--------------------------------------------------------------------------
            | HORÁRIO DE UTILIZAÇÃO DO MOTOBOY
            |--------------------------------------------------------------------------
            |
            | A solicitação pode ser feita a qualquer hora.
            | A utilização deve ocorrer entre 09:00 e 17:00.
            |
            */

            $semHorarioMotoboy =
                $request->boolean('motoboy_sem_horario');

            if (!$semHorarioMotoboy) {

                $horaMotoboy =
                    \Carbon\Carbon::parse(
                        $request->hora_saida_motoboy
                    );

                $inicioPermitido =
                    \Carbon\Carbon::createFromTime(
                        9,
                        0,
                        0
                    );

                $fimPermitido =
                    \Carbon\Carbon::createFromTime(
                        17,
                        0,
                        0
                    );

                if (
                    $horaMotoboy->lt($inicioPermitido)
                    ||
                    $horaMotoboy->gt($fimPermitido)
                ) {

                    return back()
                        ->withInput()
                        ->with(
                            'error',
                            'A utilização do Motoboy deve ocorrer entre 09:00 e 17:00.'
                        );
                }
            }

            $solicitacao->data_saida =
                $request->data_saida_motoboy;

            $solicitacao->hora_saida =
                $semHorarioMotoboy
                    ? null
                    : $request->hora_saida_motoboy;

            $solicitacao->necessita_retorno =
                false;

            $solicitacao->data_retorno =
                null;

            $solicitacao->hora_retorno =
                null;

            $solicitacao->observacao =
                $request->observacao_motoboy;

            break;


        /*
        |--------------------------------------------------------------------------
        | REMANEJAMENTO DE VACINAS
        |--------------------------------------------------------------------------
        */

        case 3:

            $request->validate([

                'unidade_origem_id' => [
                    'nullable'
                ],

                'unidade_destino_id' => [
                    'nullable'
                ],

                'motivo' => [
                    'required',
                    'string'
                ],

                'data_saida_vacina' => [
                    'required',
                    'date'
                ],

                'hora_saida_vacina' => [
                    'required'
                ]

            
,
                    'passageiro_remanejamento' => [
                        'required',
                        'boolean'
                    ],

                    'passageiro_remanejamento_1' => [
                        'nullable',
                        'string',
                        'max:255',
                        'required_if:passageiro_remanejamento,1'
                    ],

                    'passageiro_remanejamento_2' => [
                        'nullable',
                        'string',
                        'max:255'
                    ]

            ]);


            /*
            |--------------------------------------------------------------------------
            | IDA
            |--------------------------------------------------------------------------
            */

            $unidadeOrigemVacina =
                $request->input('unidade_origem_id');

            $origemVacina =
                trim((string) $request->input('origem_vacina'));


            if (
                $unidadeOrigemVacina
                &&
                $unidadeOrigemVacina !== 'OUTROS'
            ) {

                $request->validate([
                    'unidade_origem_id' => [
                        'exists:unidades,idunidade'
                    ]
                ]);

                $solicitacao->id_unidade_origem =
                    $unidadeOrigemVacina;

                $solicitacao->origem = null;

            } elseif ($unidadeOrigemVacina === 'OUTROS') {

                if ($origemVacina === '') {
                    return back()
                        ->withInput()
                        ->with('error', 'Informe a origem quando selecionar Outros.');
                }

                $solicitacao->id_unidade_origem = null;
                $solicitacao->origem = $origemVacina;

            } else {

                return back()
                    ->withInput()
                    ->with('error', 'Selecione a unidade de origem ou escolha Outros e informe a origem.');
            }


            $unidadeDestinoVacina =
                $request->input('unidade_destino_id');

            $destinoVacina =
                trim((string) $request->input('destino_vacina'));


            if (
                $unidadeDestinoVacina
                &&
                $unidadeDestinoVacina !== 'OUTROS'
            ) {

                $request->validate([
                    'unidade_destino_id' => [
                        'exists:unidades,idunidade'
                    ]
                ]);

                $solicitacao->id_unidade_destino =
                    $unidadeDestinoVacina;

                $solicitacao->destino = null;

            } elseif ($unidadeDestinoVacina === 'OUTROS') {

                if ($destinoVacina === '') {
                    return back()
                        ->withInput()
                        ->with('error', 'Informe o destino quando selecionar Outros.');
                }

                $solicitacao->id_unidade_destino = null;
                $solicitacao->destino = $destinoVacina;

            } else {

                return back()
                    ->withInput()
                    ->with('error', 'Selecione a unidade de destino ou escolha Outros e informe o destino.');
            }

            $solicitacao->motivo =
                $request->motivo;

            $solicitacao->data_saida =
                $request->data_saida_vacina;

            $solicitacao->hora_saida =
                $request->hora_saida_vacina;

            /*
            |--------------------------------------------------------------------------
            | PASSAGEIROS DO REMANEJAMENTO
            |--------------------------------------------------------------------------
            |
            | Usa os campos existentes "passageiro" e
            | "quantidade_passageiros". Não cria nova coluna.
            |
            */

            if (
                (int) $request->input('passageiro_remanejamento') === 1
            ) {

                $passageirosRemanejamento = array_filter([
                    trim((string) $request->input('passageiro_remanejamento_1')),
                    trim((string) $request->input('passageiro_remanejamento_2')),
                ]);

                $solicitacao->passageiro =
                    implode("\n", $passageirosRemanejamento);

                $solicitacao->quantidade_passageiros =
                    count($passageirosRemanejamento);

            } else {

                $solicitacao->passageiro = null;

                $solicitacao->quantidade_passageiros = 0;
            }



            /*
            |--------------------------------------------------------------------------
            | RETORNO
            |--------------------------------------------------------------------------
            |
            | IMPORTANTE:
            |
            | A tabela não possui:
            |
            | id_unidade_origem_retorno
            | id_unidade_destino_retorno
            |
            | Portanto, o retorno utiliza a rota inversa:
            |
            | DESTINO DA IDA -> ORIGEM DA IDA
            |
            */

            $solicitacao->necessita_retorno =
                $request->filled(
                    'retorno_vacina'
                );


            if ($solicitacao->necessita_retorno) {

                $request->validate([

                    'data_retorno_vacina' => [
                        'required',
                        'date'
                    ],

                    'hora_retorno_vacina' => [
                        'required'
                    ]

                ]);


                $solicitacao->data_retorno =
                    $request->data_retorno_vacina;

                $solicitacao->hora_retorno =
                    $request->hora_retorno_vacina;

            } else {

                $solicitacao->necessita_retorno =
                    false;

                $solicitacao->data_retorno =
                    null;

                $solicitacao->hora_retorno =
                    null;
            }


            $solicitacao->observacao =
                $request->observacao_vacina;

            break;


        /*
        |--------------------------------------------------------------------------
        | TIPO INVÁLIDO
        |--------------------------------------------------------------------------
        */

        default:

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Tipo de serviço inválido.'
                );
    }


    /*
    |--------------------------------------------------------------------------
    | STATUS INICIAL
    |--------------------------------------------------------------------------
    */

    $solicitacao->status =
        'PENDENTE';


    /*
    |--------------------------------------------------------------------------
    | Não existe mais confirmação do solicitante
    |--------------------------------------------------------------------------
    */

    if (
        \Schema::hasColumn(
            'transportes_solicitacoes',
            'confirmado'
        )
    ) {

        $solicitacao->confirmado =
            false;
    }


    if (
        \Schema::hasColumn(
            'transportes_solicitacoes',
            'email_aprovacao_enviado'
        )
    ) {

        $solicitacao->email_aprovacao_enviado =
            false;
    }


    if (
        \Schema::hasColumn(
            'transportes_solicitacoes',
            'email_confirmacao_enviado'
        )
    ) {

        $solicitacao->email_confirmacao_enviado =
            false;
    }


    if (
        \Schema::hasColumn(
            'transportes_solicitacoes',
            'email_cancelamento_enviado'
        )
    ) {

        $solicitacao->email_cancelamento_enviado =
            false;
    }


    /*
    |--------------------------------------------------------------------------
    | Validação da data
    |--------------------------------------------------------------------------
    |
    | Esta validação vale para os três tipos.
    |
    */

    $dataSaida =
        Carbon::parse(
            $solicitacao->data_saida
        );


    if (
        $dataSaida
            ->startOfDay()
            ->lessThan(
                now()->startOfDay()
            )
    ) {

        return back()
            ->withInput()
            ->with(
                'error',
                'A data da solicitação não pode ser anterior à data atual.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | Prazo somente passageiros
    |--------------------------------------------------------------------------
    |
    | IMPORTANTE:
    |
    | Esta regra NÃO é aplicada ao motoboy.
    | Esta regra NÃO é aplicada ao remanejamento de vacinas.
    |
    */

    if (
        (int) $solicitacao->tipo_servico_id === 1
    ) {

        /*
        |--------------------------------------------------------------------------
        | Monta data + hora corretamente
        |--------------------------------------------------------------------------
        |
        | NÃO concatenar diretamente:
        |
        | data_saida . ' ' . hora_saida
        |
        | porque data_saida pode chegar como:
        |
        | 2026-08-18 00:00:00
        |
        | causando:
        |
        | 2026-08-18 00:00:00 15:00
        |
        | O Carbon interpreta isso como duas especificações de horário.
        |
        */

        $saida =
            Carbon::parse(
                $solicitacao->data_saida
            )->setTimeFromTimeString(
                $solicitacao->hora_saida
            );


        $prazo =
            app(
                PrazoSolicitacaoService::class
            );


        if (!$prazo->validar($saida)) {

            return back()
                ->withInput()
                ->with(
                    'error',
                    'A solicitação deve respeitar o prazo mínimo de '
                    . $prazo->getHorasPrazo()
                    . ' horas.'
                );
        }
    }


    /*
    |--------------------------------------------------------------------------
    | SALVAR
    |--------------------------------------------------------------------------
    */

    $solicitacao->save();

    /*
    |--------------------------------------------------------------------------
    | Atualização em tempo real da tela de Aprovações
    |--------------------------------------------------------------------------
    |
    | Dispara somente após a solicitação ter sido gravada com sucesso.
    | Não altera o evento/notificação já existente e não interfere
    | nas demais funcionalidades do módulo.
    |
    */
    event(
        new TransportesSolicitacaoCriada(
            (int) $solicitacao->id
        )
    );

    if (in_array((int) $solicitacao->tipo_servico_id, [2, 3], true)) {

        $campoParadas = (int) $solicitacao->tipo_servico_id === 2
            ? 'paradas_motoboy_unidade_id'
            : 'paradas_unidade_id';

        $campoLocais = (int) $solicitacao->tipo_servico_id === 2
            ? 'paradas_motoboy_local'
            : 'paradas_local';

        $paradas = $request->input($campoParadas, []);
        $locais = $request->input($campoLocais, []);

        foreach ($paradas as $ordem => $idunidade) {

            $idunidade = $idunidade !== 'OUTROS' ? $idunidade : null;
            $local = $idunidade === null
                ? trim((string) ($locais[$ordem] ?? ''))
                : null;

            if (!$idunidade && $local === '') {
                continue;
            }

            if ($idunidade) {
                $request->validate([
                    $campoParadas . '.' . $ordem => ['exists:unidades,idunidade']
                ]);
            }

            RemanejamentoParada::create([
                'solicitacao_id' => $solicitacao->id,
                'ordem' => $ordem + 1,
                'idunidade' => $idunidade,
                'local' => $local ?: null,
            ]);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | ANEXOS
    |--------------------------------------------------------------------------
    |
    | Permite qualquer tipo de arquivo, limitado a 10 MB por arquivo.
    | Os arquivos são armazenados de forma privada e vinculados à solicitação.
    |
    */

    $request->validate([
        'arquivos' => [
            'nullable',
            'array'
        ],
        'arquivos.*' => [
            'file',
            'max:10240'
        ]
    ]);

    if ($request->hasFile('arquivos')) {

        foreach ($request->file('arquivos') as $arquivo) {

            if (!$arquivo->isValid()) {
                continue;
            }

            $caminho = $arquivo->store(
                'transportes/anexos/' . $solicitacao->id,
                'local'
            );

            SolicitacaoAnexo::create([
                'solicitacao_id' => $solicitacao->id,
                'nome_original' => $arquivo->getClientOriginalName(),
                'caminho' => $caminho,
                'mime_type' => $arquivo->getClientMimeType(),
                'tamanho' => $arquivo->getSize(),
                'id_usuario' => Auth::id(),
            ]);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | NOTIFICA OS ADMINISTRADORES DO TRANSPORTES
    |--------------------------------------------------------------------------
    |
    | Os administradores do módulo são definidos pela tabela
    | transportes_usuarios. Somente usuários com a permissão ativa
    | recebem a notificação.
    |
    */

    $administradores = TransportesUsuario::query()
        ->where('ativo', true)
        ->pluck('usuarios_id')
        ->filter()
        ->unique();

    foreach ($administradores as $administradorId) {
        app(NotificacaoSistemaService::class)->criar(
            usuarioId: (int) $administradorId,
            modulo: 'transportes',
            tipo: 'nova_solicitacao',
            titulo: 'Nova solicitação de transporte',
            mensagem: 'A solicitação de transporte #' . $solicitacao->id . ' está aguardando análise.',
            url: route('transportes.solicitacoes.aprovacoes'),
            registroId: (int) $solicitacao->id,
            usuarioOrigemId: Auth::id()
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Atualiza os dashboards de Transportes em tempo real
    |--------------------------------------------------------------------------
    |
    | Mantém o evento de aprovações já existente e publica a atualização
    | somente depois de concluir a gravação da solicitação e seus dados.
    |
    */
    event(
        new TransportesAtualizados(
            (int) $solicitacao->idunidade
        )
    );


    /*
    |--------------------------------------------------------------------------
    | REDIRECIONAMENTO
    |--------------------------------------------------------------------------
    */

    return redirect()
        ->route(
            'transportes.solicitacoes.index'
        )
        ->with(
            'success',
            'Solicitação cadastrada com sucesso.'
        );
}

    /**
     * ================================================================
     * SHOW
     * ================================================================
     */
    public function show($id)
    {
        $solicitacao = Solicitacao::query()

            ->leftJoin(
                'transportes_tipos_servicos',
                'transportes_tipos_servicos.id',
                '=',
                'transportes_solicitacoes.tipo_servico_id'
            )

            ->leftJoin(
                'unidades',
                'unidades.idunidade',
                '=',
                'transportes_solicitacoes.idunidade'
            )

            ->leftJoin(
                'usuarios',
                'usuarios.id',
                '=',
                'transportes_solicitacoes.id_usuario_solicitante'
            )

            ->leftJoin(
                'unidades as unidade_origem',
                'unidade_origem.idunidade',
                '=',
                'transportes_solicitacoes.id_unidade_origem'
            )

            ->leftJoin(
                'unidades as unidade_destino',
                'unidade_destino.idunidade',
                '=',
                'transportes_solicitacoes.id_unidade_destino'
            )

            ->where(
                'transportes_solicitacoes.id',
                $id
            )

            ->select(
                'transportes_solicitacoes.*',
                'transportes_tipos_servicos.descricao as tipo_servico',
                'unidades.unidade as unidade_solicitante',
                'usuarios.nome as nome_solicitante',
                'unidade_origem.unidade as unidade_origem',
                'unidade_destino.unidade as unidade_destino'
            )

            ->firstOrFail();

        $anexos = SolicitacaoAnexo::where(
            'solicitacao_id',
            $solicitacao->id
        )
            ->orderByDesc('id')
            ->get();


        $paradas = collect();

        if (in_array((int) $solicitacao->tipo_servico_id, [2, 3], true)) {
            $paradas = RemanejamentoParada::query()
                ->leftJoin(
                    'unidades as unidade_parada',
                    'unidade_parada.idunidade',
                    '=',
                    'transportes_remanejamento_paradas.idunidade'
                )
                ->where('transportes_remanejamento_paradas.solicitacao_id', $solicitacao->id)
                ->orderBy('transportes_remanejamento_paradas.ordem')
                ->select(
                    'transportes_remanejamento_paradas.*',
                    'unidade_parada.unidade as unidade'
                )
                ->get();
        }


        /*
        |--------------------------------------------------------------------------
        | Viagens relacionadas à solicitação
        |--------------------------------------------------------------------------
        |
        | A observação do administrador é gravada na viagem
        | (transportes_viagens.observacao), e não na solicitação.
        |
        | Por isso carregamos aqui as viagens relacionadas à solicitação,
        | incluindo seus trechos, veículo e motorista.
        |
        */

        $viagens = Viagem::with([
            'solicitacoes',
            'trechos.veiculo',
            'trechos.motorista',
            'trechos.motoboy',
        ])

            ->whereHas(
                'solicitacoes',
                function ($query) use ($solicitacao) {
                    $query->where(
                        'transportes_solicitacoes.id',
                        $solicitacao->id
                    );
                }
            )

            ->orderByDesc('id')

            ->get();


        /*
        |--------------------------------------------------------------------------
        | Agendamento ativo da solicitação
        |--------------------------------------------------------------------------
        |
        | O botão de cancelamento do solicitante somente deve aparecer
        | enquanto o horário real do agendamento ainda não passou.
        |
        | O horário considerado é o campo "inicio" do agendamento,
        | pois ele representa o horário efetivamente agendado.
        |
        */

        $agendamentoAtivo = Agendamento::where(
            'solicitacao_id',
            $solicitacao->id
        )

            ->where(
                'ativo',
                true
            )

            ->latest('id')

            ->first();


        /*
        |--------------------------------------------------------------------------
        | Não permitir cancelamento após o início da viagem
        |--------------------------------------------------------------------------
        */

        if (
            $agendamentoAtivo
            && $agendamentoAtivo->inicio
        ) {

            $inicioAgendamento =
                Carbon::parse(
                    $agendamentoAtivo->inicio
                );

            if (
                !$inicioAgendamento->isFuture()
            ) {

                $agendamentoAtivo = null;
            }
        }


        /*
        |--------------------------------------------------------------------------
        | Retorno da view
        |--------------------------------------------------------------------------
        */

        return view(
            'transportes.solicitacoes.show',
            compact(
                'solicitacao',
                'viagens',
                'agendamentoAtivo',
                'paradas',
                'anexos'
            )
        );
    }


    /**
     * ================================================================
     * EDIT
     * ================================================================
     */
    public function edit($id)
    {
        $solicitacao =
            Solicitacao::findOrFail($id);


        if (
            $solicitacao->status !== 'PENDENTE'
        ) {

            return redirect()

                ->route(
                    'transportes.solicitacoes.index'
                )

                ->with(
                    'error',
                    'Solicitações aprovadas ou agendadas não podem ser editadas.'
                );
        }


        if (
            Agendamento::where(
                'solicitacao_id',
                $solicitacao->id
            )->exists()
        ) {

            return redirect()

                ->route(
                    'transportes.solicitacoes.index'
                )

                ->with(
                    'error',
                    'Solicitações agendadas não podem ser editadas.'
                );
        }


        $tipos =
            TipoServico::where(
                'ativo',
                true
            )
                ->orderBy('descricao')
                ->get();


        $unidades =
            Unidade::orderBy(
                'unidade'
            )
                ->get();


        $paradas = in_array((int) $solicitacao->tipo_servico_id, [2, 3], true)
            ? RemanejamentoParada::where('solicitacao_id', $solicitacao->id)
                ->orderBy('ordem')
                ->get()
            : collect();

        return view(
            'transportes.solicitacoes.edit',
            compact(
                'solicitacao',
                'tipos',
                'unidades',
                'paradas'
            )
        );
    }


    /**
     * ================================================================
     * UPDATE
     * ================================================================
     */
    public function update(
        Request $request,
        $id
    ) {

        $solicitacao =
            Solicitacao::findOrFail($id);


        if (
            $solicitacao->status !== 'PENDENTE'
        ) {

            return back()

                ->with(
                    'error',
                    'Esta solicitação não pode mais ser alterada.'
                );
        }


        if (
            Agendamento::where(
                'solicitacao_id',
                $solicitacao->id
            )->exists()
        ) {

            return back()

                ->with(
                    'error',
                    'Solicitações agendadas não podem ser alteradas.'
                );
        }


        $request->validate([

            'tipo_servico_id' => [
                'required',
                'exists:transportes_tipos_servicos,id'
            ]

        ]);


        /*
        |--------------------------------------------------------------------------
        | Data solicitada
        |--------------------------------------------------------------------------
        */

        $dataSolicitada = null;


        switch (
            (int) $request->tipo_servico_id
        ) {

            case 1:

                $dataSolicitada =
                    $request->data_saida_passageiro;

                break;


            case 2:

                $dataSolicitada =
                    $request->data_saida_motoboy;

                break;


            case 3:

                $dataSolicitada =
                    $request->data_saida_vacina;

                break;
        }


        if (!$dataSolicitada) {

            return back()

                ->withInput()

                ->with(
                    'error',
                    'Informe a data da solicitação.'
                );
        }


        if (
            Carbon::parse($dataSolicitada)
                ->startOfDay()
                ->lessThan(
                    now()->startOfDay()
                )
        ) {

            return back()

                ->withInput()

                ->with(
                    'error',
                    'A data da solicitação não pode ser anterior à data atual.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | Tipo
        |--------------------------------------------------------------------------
        */

        $solicitacao->tipo_servico_id =
            $request->tipo_servico_id;


        /*
        |--------------------------------------------------------------------------
        | PASSAGEIROS
        |--------------------------------------------------------------------------
        */

        switch (
            (int) $request->tipo_servico_id
        ) {

            case 1:

                $request->validate([

                    'passageiros' => [
                        'required',
                        'string'
                    ],

                    'quantidade_passageiros' => [
                        'required',
                        'integer',
                        'min:1',
                        'max:50'
                    ],

                    'motivo_passageiro' => [
                        'required',
                        'string'
                    ],

                    'origem_passageiro' => [
                        'required',
                        'string'
                    ],

                    'destino_passageiro' => [
                        'required',
                        'string'
                    ],

                    'data_saida_passageiro' => [
                        'required',
                        'date'
                    ],

                    'hora_saida_passageiro' => [
                        'required'
                    ]

                ]);


                $solicitacao->passageiro =
                    $request->passageiros;

                $solicitacao->quantidade_passageiros =
                    $request->quantidade_passageiros;

                $solicitacao->motivo =
                    $request->motivo_passageiro;

                $solicitacao->origem =
                    $request->origem_passageiro;

                $solicitacao->destino =
                    $request->destino_passageiro;

                $solicitacao->data_saida =
                    $request->data_saida_passageiro;

                $solicitacao->hora_saida =
                    $request->hora_saida_passageiro;

                $solicitacao->necessita_retorno =
                    $request->filled(
                        'necessita_retorno'
                    );


                if ($solicitacao->necessita_retorno) {

                    $request->validate([

                        'data_retorno' => [
                            'required',
                            'date'
                        ],

                        'hora_retorno' => [
                            'required'
                        ]

                    ]);

                    $solicitacao->data_retorno =
                        $request->data_retorno;

                    $solicitacao->hora_retorno =
                        $request->hora_retorno;

                } else {

                    $solicitacao->data_retorno =
                        null;

                    $solicitacao->hora_retorno =
                        null;
                }


                $solicitacao->observacao =
                    $request->observacao_passageiro;

                break;


            /*
            |--------------------------------------------------------------------------
            | MOTOBOY
            |--------------------------------------------------------------------------
            */

            case 2:

                $request->validate([

                    'tipo_motoboy' => [
                        'required'
                    ],

                    'motivo_motoboy' => [
                        'required',
                        'string'
                    ],

                    'descricao_documento' => [
                        'required',
                        'string'
                    ],

                    'unidade_origem_motoboy' => [
                        'nullable'
                    ],

                    'unidade_destino_motoboy' => [
                        'nullable'
                    ],

                    'origem_motoboy' => [
                        'nullable',
                        'string'
                    ],

                    'destino_motoboy' => [
                        'nullable',
                        'string'
                    ],

                    'data_saida_motoboy' => [
                        'required',
                        'date'
                    ],

                    'hora_saida_motoboy' => [
                        'nullable',
                        'date_format:H:i',
                        'required_without:motoboy_sem_horario'
                    ],

                    'motoboy_sem_horario' => [
                        'nullable',
                        'boolean'
                    ]

                ]);


                switch ($request->tipo_motoboy) {

                    case 'RETIRADA':

                        $solicitacao->retirada_documento =
                            true;

                        $solicitacao->entrega_documento =
                            false;

                        break;


                    case 'ENTREGA':

                        $solicitacao->retirada_documento =
                            false;

                        $solicitacao->entrega_documento =
                            true;

                        break;


                    default:

                        $solicitacao->retirada_documento =
                            true;

                        $solicitacao->entrega_documento =
                            true;

                        break;
                }


                $solicitacao->motivo =
                    $request->motivo_motoboy;

                $solicitacao->descricao_documento =
                    $request->descricao_documento;

                /*
                |--------------------------------------------------------------------------
                | ORIGEM DO MOTOBOY
                |--------------------------------------------------------------------------
                */

                $unidadeOrigemMotoboy =
                    $request->input('unidade_origem_motoboy');

                $origemMotoboy =
                    trim((string) $request->input('origem_motoboy'));

                if (
                    $unidadeOrigemMotoboy
                    &&
                    $unidadeOrigemMotoboy !== 'OUTROS'
                ) {

                    $request->validate([
                        'unidade_origem_motoboy' => [
                            'exists:unidades,idunidade'
                        ]
                    ]);

                    $solicitacao->id_unidade_origem =
                        $unidadeOrigemMotoboy;

                    $solicitacao->origem = null;

                } elseif (
                    $unidadeOrigemMotoboy === 'OUTROS'
                ) {

                    if ($origemMotoboy === '') {

                        return back()
                            ->withInput()
                            ->with(
                                'error',
                                'Informe a origem quando selecionar Outros.'
                            );
                    }

                    $solicitacao->id_unidade_origem = null;

                    $solicitacao->origem =
                        $origemMotoboy;

                } else {

                    return back()
                        ->withInput()
                        ->with(
                            'error',
                            'Selecione a unidade de origem ou escolha Outros e informe a origem.'
                        );
                }


                /*
                |--------------------------------------------------------------------------
                | DESTINO DO MOTOBOY
                |--------------------------------------------------------------------------
                */

                $unidadeDestinoMotoboy =
                    $request->input('unidade_destino_motoboy');

                $destinoMotoboy =
                    trim((string) $request->input('destino_motoboy'));

                if (
                    $unidadeDestinoMotoboy
                    &&
                    $unidadeDestinoMotoboy !== 'OUTROS'
                ) {

                    $request->validate([
                        'unidade_destino_motoboy' => [
                            'exists:unidades,idunidade'
                        ]
                    ]);

                    $solicitacao->id_unidade_destino =
                        $unidadeDestinoMotoboy;

                    $solicitacao->destino = null;

                } elseif (
                    $unidadeDestinoMotoboy === 'OUTROS'
                ) {

                    if ($destinoMotoboy === '') {

                        return back()
                            ->withInput()
                            ->with(
                                'error',
                                'Informe o destino quando selecionar Outros.'
                            );
                    }

                    $solicitacao->id_unidade_destino = null;

                    $solicitacao->destino =
                        $destinoMotoboy;

                } else {

                    return back()
                        ->withInput()
                        ->with(
                            'error',
                            'Selecione a unidade de destino ou escolha Outros e informe o destino.'
                        );
                }

                $solicitacao->data_saida =
                    $request->data_saida_motoboy;

                $semHorarioMotoboy =
                    $request->boolean('motoboy_sem_horario');

                $solicitacao->hora_saida =
                    $semHorarioMotoboy
                        ? null
                        : $request->hora_saida_motoboy;

                $solicitacao->necessita_retorno =
                    false;

                $solicitacao->data_retorno =
                    null;

                $solicitacao->hora_retorno =
                    null;

                $solicitacao->observacao =
                    $request->observacao_motoboy;

                break;


            /*
            |--------------------------------------------------------------------------
            | REMANEJAMENTO DE VACINAS
            |--------------------------------------------------------------------------
            */

            case 3:

                $request->validate([

                    'unidade_origem_id' => [
                        'nullable'
                    ],

                    'unidade_destino_id' => [
                        'nullable'
                    ],

                    'motivo' => [
                        'required',
                        'string'
                    ],

                    'data_saida_vacina' => [
                        'required',
                        'date'
                    ],

                    'hora_saida_vacina' => [
                        'required'
                    ]

                
,
                    'passageiro_remanejamento' => [
                        'required',
                        'boolean'
                    ],

                    'passageiro_remanejamento_1' => [
                        'nullable',
                        'string',
                        'max:255',
                        'required_if:passageiro_remanejamento,1'
                    ],

                    'passageiro_remanejamento_2' => [
                        'nullable',
                        'string',
                        'max:255'
                    ]

            ]);


                $unidadeOrigemVacina =
                    $request->input('unidade_origem_id');

                $origemVacina =
                    trim((string) $request->input('origem_vacina'));


                if (
                    $unidadeOrigemVacina
                    &&
                    $unidadeOrigemVacina !== 'OUTROS'
                ) {

                    $request->validate([
                        'unidade_origem_id' => [
                            'exists:unidades,idunidade'
                        ]
                    ]);

                    $solicitacao->id_unidade_origem =
                        $unidadeOrigemVacina;

                    $solicitacao->origem = null;

                } elseif ($unidadeOrigemVacina === 'OUTROS') {

                    if ($origemVacina === '') {
                        return back()
                            ->withInput()
                            ->with('error', 'Informe a origem quando selecionar Outros.');
                    }

                    $solicitacao->id_unidade_origem = null;
                    $solicitacao->origem = $origemVacina;

                } else {

                    return back()
                        ->withInput()
                        ->with('error', 'Selecione a unidade de origem ou escolha Outros e informe a origem.');
                }


                $unidadeDestinoVacina =
                    $request->input('unidade_destino_id');

                $destinoVacina =
                    trim((string) $request->input('destino_vacina'));


                if (
                    $unidadeDestinoVacina
                    &&
                    $unidadeDestinoVacina !== 'OUTROS'
                ) {

                    $request->validate([
                        'unidade_destino_id' => [
                            'exists:unidades,idunidade'
                        ]
                    ]);

                    $solicitacao->id_unidade_destino =
                        $unidadeDestinoVacina;

                    $solicitacao->destino = null;

                } elseif ($unidadeDestinoVacina === 'OUTROS') {

                    if ($destinoVacina === '') {
                        return back()
                            ->withInput()
                            ->with('error', 'Informe o destino quando selecionar Outros.');
                    }

                    $solicitacao->id_unidade_destino = null;
                    $solicitacao->destino = $destinoVacina;

                } else {

                    return back()
                        ->withInput()
                        ->with('error', 'Selecione a unidade de destino ou escolha Outros e informe o destino.');
                }

                $solicitacao->motivo =
                    $request->motivo;

                $solicitacao->data_saida =
                    $request->data_saida_vacina;

                $solicitacao->hora_saida =
                    $request->hora_saida_vacina;

            /*
            |--------------------------------------------------------------------------
            | PASSAGEIROS DO REMANEJAMENTO
            |--------------------------------------------------------------------------
            |
            | Usa os campos existentes "passageiro" e
            | "quantidade_passageiros". Não cria nova coluna.
            |
            */

            if (
                (int) $request->input('passageiro_remanejamento') === 1
            ) {

                $passageirosRemanejamento = array_filter([
                    trim((string) $request->input('passageiro_remanejamento_1')),
                    trim((string) $request->input('passageiro_remanejamento_2')),
                ]);

                $solicitacao->passageiro =
                    implode("\n", $passageirosRemanejamento);

                $solicitacao->quantidade_passageiros =
                    count($passageirosRemanejamento);

            } else {

                $solicitacao->passageiro = null;

                $solicitacao->quantidade_passageiros = 0;
            }



                /*
                |--------------------------------------------------------------------------
                | RETORNO
                |--------------------------------------------------------------------------
                |
                | IMPORTANTE:
                | Não gravar unidade de retorno porque essas colunas
                | NÃO existem na tabela.
                |
                | O retorno é:
                |
                | unidade_destino -> unidade_origem
                |
                */

                $solicitacao->necessita_retorno =
                    $request->filled(
                        'retorno_vacina'
                    );


                if ($solicitacao->necessita_retorno) {

                    $request->validate([

                        'data_retorno_vacina' => [
                            'required',
                            'date'
                        ],

                        'hora_retorno_vacina' => [
                            'required'
                        ]

                    ]);

                    $solicitacao->data_retorno =
                        $request->data_retorno_vacina;

                    $solicitacao->hora_retorno =
                        $request->hora_retorno_vacina;

                } else {

                    $solicitacao->necessita_retorno =
                        false;

                    $solicitacao->data_retorno =
                        null;

                    $solicitacao->hora_retorno =
                        null;
                }


                $solicitacao->observacao =
                    $request->observacao_vacina;

                break;
        }


        /*
        |--------------------------------------------------------------------------
        | Prazo somente passageiros
        |--------------------------------------------------------------------------
        */

        if (
            (int) $solicitacao->tipo_servico_id === 1
        ) {

            $saida =
                Carbon::parse(
                    $solicitacao->data_saida
                )->setTimeFromTimeString(
                    $solicitacao->hora_saida
                );


            $prazo = app(
                PrazoSolicitacaoService::class
            );


            if (!$prazo->validar($saida)) {

                return back()

                    ->withInput()

                    ->with(
                        'error',
                        'A solicitação deve respeitar o prazo mínimo de '
                        . $prazo->getHorasPrazo()
                        . ' horas.'
                    );
            }
        }


        /*
        |--------------------------------------------------------------------------
        | SALVAR
        |--------------------------------------------------------------------------
        */

        $solicitacao->save();

        if (in_array((int) $solicitacao->tipo_servico_id, [2, 3], true)) {

            RemanejamentoParada::where(
                'solicitacao_id',
                $solicitacao->id
            )->delete();

            $campoParadas = (int) $solicitacao->tipo_servico_id === 2
                ? 'paradas_motoboy_unidade_id'
                : 'paradas_unidade_id';

            $campoLocais = (int) $solicitacao->tipo_servico_id === 2
                ? 'paradas_motoboy_local'
                : 'paradas_local';

            $paradas = $request->input($campoParadas, []);
            $locais = $request->input($campoLocais, []);

            foreach ($paradas as $ordem => $idunidade) {

                $idunidade = $idunidade !== 'OUTROS' ? $idunidade : null;
                $local = $idunidade === null
                    ? trim((string) ($locais[$ordem] ?? ''))
                    : null;

                if (!$idunidade && $local === '') {
                    continue;
                }

                if ($idunidade) {
                    $request->validate([
                        $campoParadas . '.' . $ordem => ['exists:unidades,idunidade']
                    ]);
                }

                RemanejamentoParada::create([
                    'solicitacao_id' => $solicitacao->id,
                    'ordem' => $ordem + 1,
                    'idunidade' => $idunidade,
                    'local' => $local ?: null,
                ]);
            }
        }


        return redirect()

            ->route(
                'transportes.solicitacoes.index'
            )

            ->with(
                'success',
                'Solicitação atualizada com sucesso.'
            );
    }


    /**
     * ================================================================
     * DESTROY / CANCELAR SOLICITAÇÃO
     * ================================================================
     *
     * A solicitação não é excluída.
     * Ela permanece no histórico com status CANCELADO.
     */
    public function destroy(Request $request, $id)
    {
        $solicitacao =
            Solicitacao::findOrFail($id);


        /*
        |--------------------------------------------------------------------------
        | Segurança
        |--------------------------------------------------------------------------
        */

        if (
            (int) $solicitacao->id_usuario_solicitante
            !==
            (int) Auth::id()
        ) {

            abort(
                403,
                'Você não possui permissão para cancelar esta solicitação.'
            );

        }


        /*
        |--------------------------------------------------------------------------
        | Status permitidos neste fluxo
        |--------------------------------------------------------------------------
        */

        if (
            !in_array(
                $solicitacao->status,
                [
                    'PENDENTE',
                    'APROVADO'
                ],
                true
            )
        ) {

            return back()
                ->with(
                    'error',
                    'Esta solicitação não pode mais ser cancelada por esta opção.'
                );

        }


        /*
        |--------------------------------------------------------------------------
        | Motivo obrigatório
        |--------------------------------------------------------------------------
        */

        $request->validate([

            'motivo_cancelamento' => [
                'required',
                'string',
                'max:1000'
            ]

        ]);


        /*
        |--------------------------------------------------------------------------
        | Bloqueio por data/hora da viagem
        |--------------------------------------------------------------------------
        */
if ($solicitacao->data_saida) {

    $inicioViagem = Carbon::parse(
        $solicitacao->data_saida
    );


    if ($solicitacao->hora_saida) {

        $inicioViagem->setTimeFromTimeString(
            substr(
                $solicitacao->hora_saida,
                0,
                8
            )
        );

    }


    if (!$inicioViagem->isFuture()) {

        return back()
            ->with(
                'error',
                'Esta solicitação não pode mais ser cancelada, pois a data e o horário do transporte já passaram.'
            );

    }

}

        /*
        |--------------------------------------------------------------------------
        | Cancelar e manter no histórico
        |--------------------------------------------------------------------------
        */

        /*
        |--------------------------------------------------------------------------
        | Salva o cancelamento
        |--------------------------------------------------------------------------
        |
        | Usamos atribuição direta + save() em vez de update().
        |
        | Isso garante que o motivo, o usuário e a data sejam gravados
        | mesmo que esses campos não estejam no $fillable do Model.
        |
        */

        $solicitacao->status =
            'CANCELADO';

        $solicitacao->justificativa_cancelamento =
            $request->motivo_cancelamento;

        $solicitacao->id_usuario_cancelou =
            Auth::id();

        $solicitacao->data_cancelamento =
            now();

        $solicitacao->save();


        return redirect()
            ->route(
                'transportes.solicitacoes.index'
            )
            ->with(
                'success',
                'Solicitação cancelada com sucesso.'
            );
    }


    /**
     * ================================================================
     * APROVAÇÕES
     * ================================================================
     *
     * Somente PENDENTE e APROVADO.
     *
     * AGENDADO NÃO APARECE AQUI.
     */
  public function aprovacoes()
{
    /*
    |--------------------------------------------------------------------------
    | SOLICITAÇÕES PARA APROVAÇÃO
    |--------------------------------------------------------------------------
    |
    | Somente PENDENTE e APROVADO.
    |
    */

    $solicitacoes =
        Solicitacao::query()

        ->where(
            'transportes_solicitacoes.excluido',
            false
        )

        ->whereIn(
            'transportes_solicitacoes.status',
            [
                'PENDENTE',
                'APROVADO'
            ]
        )

        ->leftJoin(
            'transportes_tipos_servicos',
            'transportes_tipos_servicos.id',
            '=',
            'transportes_solicitacoes.tipo_servico_id'
        )

        ->leftJoin(
            'unidades',
            'unidades.idunidade',
            '=',
            'transportes_solicitacoes.idunidade'
        )

        ->leftJoin(
            'usuarios',
            'usuarios.id',
            '=',
            'transportes_solicitacoes.id_usuario_solicitante'
        )

        ->leftJoin(
            'unidades as unidade_origem',
            'unidade_origem.idunidade',
            '=',
            'transportes_solicitacoes.id_unidade_origem'
        )

        ->leftJoin(
            'unidades as unidade_destino',
            'unidade_destino.idunidade',
            '=',
            'transportes_solicitacoes.id_unidade_destino'
        )

        ->select(
            'transportes_solicitacoes.*',
            'transportes_tipos_servicos.descricao as tipo_servico',
            'unidades.unidade',
            'usuarios.nome as nome_solicitante',
            'unidade_origem.unidade as unidade_origem',
            'unidade_destino.unidade as unidade_destino'
        )

        ->selectRaw(
            "COALESCE(
                unidade_origem.unidade,
                transportes_solicitacoes.origem,
                '-'
            ) as origem_exibicao"
        )

        ->selectRaw(
            "COALESCE(
                unidade_destino.unidade,
                transportes_solicitacoes.destino,
                '-'
            ) as destino_exibicao"
        )

        ->orderByDesc(
            'transportes_solicitacoes.id'
        )

        ->get();


    /*
    |--------------------------------------------------------------------------
    | CANCELAMENTOS RECENTES
    |--------------------------------------------------------------------------
    */

    $cancelamentos =
        Solicitacao::query()

        ->where(
            'transportes_solicitacoes.excluido',
            false
        )

        ->where(
            'transportes_solicitacoes.status',
            'CANCELADO'
        )

        ->leftJoin(
            'transportes_tipos_servicos',
            'transportes_tipos_servicos.id',
            '=',
            'transportes_solicitacoes.tipo_servico_id'
        )

        ->leftJoin(
            'unidades',
            'unidades.idunidade',
            '=',
            'transportes_solicitacoes.idunidade'
        )

        ->leftJoin(
            'usuarios',
            'usuarios.id',
            '=',
            'transportes_solicitacoes.id_usuario_solicitante'
        )

        ->select(
            'transportes_solicitacoes.id',
            'transportes_solicitacoes.status',
            'transportes_solicitacoes.data_saida',
            'transportes_solicitacoes.hora_saida',
            'transportes_solicitacoes.necessita_retorno',
            'transportes_solicitacoes.data_retorno',
            'transportes_solicitacoes.hora_retorno',
            'transportes_solicitacoes.justificativa_cancelamento',
            'transportes_solicitacoes.data_cancelamento',
            'transportes_solicitacoes.updated_at',
            'transportes_tipos_servicos.descricao as tipo_servico',
            'unidades.unidade',
            'usuarios.nome as nome_solicitante'
        )

        ->orderByDesc(
            'transportes_solicitacoes.data_cancelamento'
        )

        ->orderByDesc(
            'transportes_solicitacoes.updated_at'
        )

        ->limit(10)

        ->get();


    /*
    |--------------------------------------------------------------------------
    | ALERTAS DE CNH
    |--------------------------------------------------------------------------
    |
    | Exibe somente motoristas/motoboys ativos cuja CNH esteja vencida
    | ou vença nos próximos 30 dias.
    |
    */

    $alertasCnh = Motorista::query()
        ->where('ativo', true)
        ->whereNotNull('validade_cnh')
        ->whereDate(
            'validade_cnh',
            '<=',
            now()->addDays(30)
        )
        ->orderBy('validade_cnh')
        ->orderBy('nome')
        ->get();


    /*
    |--------------------------------------------------------------------------
    | VIEW
    |--------------------------------------------------------------------------
    */

    return view(
        'transportes.solicitacoes.aprovacoes',
        compact(
            'solicitacoes',
            'cancelamentos',
            'alertasCnh'
        )
    );
}

    /**
     * ================================================================
     * APROVAR
     * ================================================================
     */
    public function aprovar($id)
    {
        $solicitacao =
            Solicitacao::findOrFail($id);


        $solicitacao->status =
            'APROVADO';


        $solicitacao->save();


        return back()

            ->with(
                'success',
                'Solicitação aprovada com sucesso.'
            );
    }


    /**
     * ================================================================
     * REPROVAR
     * ================================================================
     */
    public function reprovar($id)
    {
        $solicitacao =
            Solicitacao::findOrFail($id);


        $solicitacao->status =
            'REPROVADO';


        $solicitacao->save();


        return back()

            ->with(
                'success',
                'Solicitação reprovada com sucesso.'
            );
    }


    /**
     * ================================================================
     * TRANSPORTES DO DIA
     * ================================================================
     *
     * AJAX:
     *
     * /transportes/solicitacoes/transportes-dia
     *
     * AGENDADO:
     * pega o horário real do Agendamento.
     *
     * APROVADO:
     * mostra o horário da solicitação enquanto ainda não
     * existe agendamento.
     */
    public function transportesDia(
        Request $request
    ) {

        $data =
            $request->data
            ?? now()->format('Y-m-d');


        $lista = collect();


        /*
        |--------------------------------------------------------------------------
        | AGENDADOS
        |--------------------------------------------------------------------------
        */

        $agendados =
            Agendamento::whereDate(
                'inicio',
                $data
            )

                ->where(
                    'ativo',
                    true
                )

                ->orderBy('inicio')

                ->get();


        foreach (
            $agendados
            as $agendamento
        ) {

            $solicitacao =
                Solicitacao::find(
                    $agendamento->solicitacao_id
                );


            if (!$solicitacao) {

                continue;
            }


            $veiculo =
                Veiculo::find(
                    $agendamento->veiculo_id
                );


            $motorista =
                Motorista::find(
                    $agendamento->motorista_id
                );


            $motoboy =
                Motorista::find(
                    $agendamento->motoboy_id
                );


            $usuario =
                User::find(
                    $solicitacao->id_usuario_solicitante
                );


            $tipoServico =
                TipoServico::find(
                    $solicitacao->tipo_servico_id
                );


            /*
            |--------------------------------------------------------------------------
            | Origem e destino
            |--------------------------------------------------------------------------
            */

            $origem =
                $solicitacao->origem;

            $destino =
                $solicitacao->destino;


            /*
            |--------------------------------------------------------------------------
            | Origem e destino por unidade
            |--------------------------------------------------------------------------
            |
            | Motoboy e remanejamento de vacinas podem armazenar a origem
            | e o destino através dos IDs das unidades.
            |
            | Quando a opção "Outros" é utilizada, os campos origem/destino
            | continuam sendo usados normalmente.
            |
            */

            if (
                in_array(
                    (int) $solicitacao->tipo_servico_id,
                    [2, 3],
                    true
                )
            ) {

                $unidadeOrigem =
                    $solicitacao->id_unidade_origem
                    ? Unidade::find(
                        $solicitacao->id_unidade_origem
                    )
                    : null;

                $unidadeDestino =
                    $solicitacao->id_unidade_destino
                    ? Unidade::find(
                        $solicitacao->id_unidade_destino
                    )
                    : null;


                if ($unidadeOrigem) {

                    $origem =
                        $unidadeOrigem->unidade;
                }


                if ($unidadeDestino) {

                    $destino =
                        $unidadeDestino->unidade;
                }
            }


            /*
            |--------------------------------------------------------------------------
            | Veículo / motorista / motoboy
            |--------------------------------------------------------------------------
            */

            $nomeVeiculo =
                $veiculo->descricao
                ?? $veiculo->modelo
                ?? '-';


            if (
                (int) $solicitacao->tipo_servico_id === 2
            ) {

                $nomeVeiculo = '-';
            }


            $nomeMotorista =
                $motorista->nome
                ?? $motoboy->nome
                ?? '-';


            $lista->push([

                'inicio' =>
                    $agendamento->inicio
                        ? Carbon::parse(
                            $agendamento->inicio
                        )->format('H:i')
                        : null,

                'fim' =>
                    $agendamento->fim
                        ? Carbon::parse(
                            $agendamento->fim
                        )->format('H:i')
                        : null,

                'solicitante' =>
                    $usuario->nome
                    ?? '-',

                'tipo_servico' =>
                    $tipoServico->descricao
                    ?? '-',

                'veiculo' =>
                    $nomeVeiculo,

                'motorista' =>
                    $nomeMotorista,

                'origem' =>
                    $origem
                    ?? '-',

                'destino' =>
                    $destino
                    ?? '-',

                'situacao' =>
                    'AGENDADO'

            ]);
        }


        /*
        |--------------------------------------------------------------------------
        | APROVADOS SEM AGENDAMENTO
        |--------------------------------------------------------------------------
        */

        $solicitacoes =
            Solicitacao::whereDate(
                'data_saida',
                $data
            )

                ->where(
                    'status',
                    'APROVADO'
                )

                ->get();


        foreach (
            $solicitacoes
            as $solicitacao
        ) {

            $temAgendamento =
                Agendamento::where(
                    'solicitacao_id',
                    $solicitacao->id
                )

                    ->where(
                        'ativo',
                        true
                    )

                    ->exists();


            if ($temAgendamento) {

                continue;
            }


            $usuario =
                User::find(
                    $solicitacao->id_usuario_solicitante
                );


            $tipoServico =
                TipoServico::find(
                    $solicitacao->tipo_servico_id
                );


            /*
            |--------------------------------------------------------------------------
            | Origem e destino
            |--------------------------------------------------------------------------
            */

            $origem =
                $solicitacao->origem;

            $destino =
                $solicitacao->destino;


            /*
            |--------------------------------------------------------------------------
            | Origem e destino por unidade
            |--------------------------------------------------------------------------
            |
            | Motoboy e remanejamento de vacinas podem armazenar a origem
            | e o destino através dos IDs das unidades.
            |
            | Quando a opção "Outros" é utilizada, os campos origem/destino
            | continuam sendo usados normalmente.
            |
            */

            if (
                in_array(
                    (int) $solicitacao->tipo_servico_id,
                    [2, 3],
                    true
                )
            ) {

                $unidadeOrigem =
                    $solicitacao->id_unidade_origem
                    ? Unidade::find(
                        $solicitacao->id_unidade_origem
                    )
                    : null;

                $unidadeDestino =
                    $solicitacao->id_unidade_destino
                    ? Unidade::find(
                        $solicitacao->id_unidade_destino
                    )
                    : null;


                if ($unidadeOrigem) {

                    $origem =
                        $unidadeOrigem->unidade;
                }


                if ($unidadeDestino) {

                    $destino =
                        $unidadeDestino->unidade;
                }
            }


            $lista->push([

                'inicio' =>
                    $solicitacao->hora_saida
                        ? Carbon::parse(
                            $solicitacao->hora_saida
                        )->format('H:i')
                        : null,

                'fim' =>
                    $solicitacao->hora_retorno
                        ? Carbon::parse(
                            $solicitacao->hora_retorno
                        )->format('H:i')
                        : null,

                'solicitante' =>
                    $usuario->nome
                    ?? '-',

                'tipo_servico' =>
                    $tipoServico->descricao
                    ?? '-',

                'veiculo' =>
                    '-',

                'motorista' =>
                    '-',

                'origem' =>
                    $origem
                    ?? '-',

                'destino' =>
                    $destino
                    ?? '-',

                'situacao' =>
                    'APROVADO'

            ]);
        }


        /*
        |--------------------------------------------------------------------------
        | RETORNO JSON
        |--------------------------------------------------------------------------
        */

        return response()->json(

            $lista

                ->sortBy('inicio')

                ->values()

        );
    }


    /**
     * ================================================================
     * CANCELAR SOLICITAÇÃO - ADMINISTRADOR
     * ================================================================
     *
     * Permite ao administrador cancelar uma solicitação diretamente
     * na tela de aprovações, antes de existir um agendamento.
     *
     * A justificativa é obrigatória e o cancelamento permanece no
     * histórico da solicitação.
     */
    /**
     * ================================================================
     * VISUALIZAR ANEXO
     * ================================================================
     *
     * Exibe o arquivo armazenado de forma privada no disco "local".
     * O disco "local" está configurado para apontar para:
     * storage/app/private
     *
     * Não altera o armazenamento dos demais módulos.
     */
    public function visualizarAnexo($id)
    {
        $anexo = SolicitacaoAnexo::findOrFail($id);

        $disk = Storage::disk('local');

        if (!$disk->exists($anexo->caminho)) {
            abort(404, 'Arquivo não encontrado.');
        }

        $caminho = $disk->path($anexo->caminho);

        return response()->file(
            $caminho,
            [
                'Content-Type' => $anexo->mime_type ?: 'application/octet-stream',
                'Content-Disposition' => 'inline; filename="' . addslashes($anexo->nome_original) . '"',
            ]
        );
    }


    /**
     * ================================================================
     * BAIXAR ANEXO
     * ================================================================
     */
    public function baixarAnexo($id)
    {
        $anexo = SolicitacaoAnexo::findOrFail($id);

        $disk = Storage::disk('local');

        if (!$disk->exists($anexo->caminho)) {
            abort(404, 'Arquivo não encontrado.');
        }

        return $disk->download(
            $anexo->caminho,
            $anexo->nome_original,
            [
                'Content-Type' => $anexo->mime_type ?: 'application/octet-stream',
            ]
        );
    }


    public function cancelar(
        Request $request,
        $id,
        CancelamentoEmailService $cancelamentoEmailService
    )
    {
        /*
        |--------------------------------------------------------------------------
        | Justificativa obrigatória
        |--------------------------------------------------------------------------
        */

        $request->validate(
            [
                'motivo_cancelamento' => [
                    'required',
                    'string',
                    'max:1000'
                ]
            ],
            [
                'motivo_cancelamento.required' =>
                    'Informe a justificativa do cancelamento.',
                'motivo_cancelamento.string' =>
                    'A justificativa do cancelamento deve ser um texto válido.',
                'motivo_cancelamento.max' =>
                    'A justificativa do cancelamento não pode ultrapassar 1000 caracteres.'
            ]
        );


        /*
        |--------------------------------------------------------------------------
        | Localiza a solicitação
        |--------------------------------------------------------------------------
        */

        $solicitacao =
            Solicitacao::findOrFail($id);


        /*
        |--------------------------------------------------------------------------
        | Status permitidos
        |--------------------------------------------------------------------------
        |
        | Na tela de aprovações somente PENDENTE e APROVADO podem ser
        | cancelados diretamente.
        |
        | Depois que a solicitação estiver AGENDADA, permanece o fluxo
        | específico de cancelamento do agendamento/viagem.
        |
        */

        if (
            !in_array(
                $solicitacao->status,
                [
                    'PENDENTE',
                    'APROVADO'
                ],
                true
            )
        ) {
            return back()
                ->with(
                    'error',
                    'Esta solicitação não pode mais ser cancelada por esta opção.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | Salva o cancelamento
        |--------------------------------------------------------------------------
        |
        | Atribuição direta + save() para garantir a gravação dos campos
        | independentemente do $fillable do Model.
        |
        */

        $solicitacao->status =
            'CANCELADO';

        $solicitacao->justificativa_cancelamento =
            trim($request->motivo_cancelamento);

        $solicitacao->id_usuario_cancelou =
            Auth::id();

        $solicitacao->data_cancelamento =
            now();

        $solicitacao->save();

        /*
        |--------------------------------------------------------------------------
        | Envia e-mail ao solicitante
        |--------------------------------------------------------------------------
        |
        | O cancelamento já foi salvo. Caso o envio do e-mail apresente
        | algum problema, o cancelamento permanece válido.
        |
        */
        EnviarCancelamento::dispatch(
            $solicitacao
        );


        return back()
            ->with(
                'success',
                'Solicitação cancelada com sucesso.'
            );
    }
}