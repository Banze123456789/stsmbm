<?php



namespace App\Http\Controllers\ReservaSalas;



use App\Http\Controllers\Controller;

use App\Models\ReservaSalas\ReservaSala;

use App\Models\ReservaSalas\ReservaSalaPermissao;

use App\Services\NotificacaoSistemaService;

use App\Events\ReservaSalaSolicitacaoCriada;

use Illuminate\Http\Request;

use Carbon\Carbon;
 


class ReservaSalaController extends Controller

{

    /**

     * Exibe a tela de solicitações.

     */

    public function index()

    {

        $solicitacoes = ReservaSala::query()

            ->where('idusuario', auth()->id())

            ->orderByDesc('created_at')

            ->get();



        return view(

            'reserva-salas.solicitacoes.index',

            compact('solicitacoes')

        );

    }



    /**

     * Exibe o formulário de nova solicitação.

     */

    public function create()

    {

        return view('reserva-salas.solicitacoes.create');

    }



    /**

     * Grava uma nova solicitação de reserva.

     */

    public function store(Request $request)

    {

        $dados = $request->validate([

            'data_reuniao' => ['required', 'date'],

            'hora_inicio' => [

                'required',

                'date_format:H:i'

            ],

            'hora_fim' => [

                'required',

                'date_format:H:i',

                'after:hora_inicio'

            ],

            'quantidade_pessoas' => [

                'required',

                'integer',

                'min:1'

            ],

            'tema_reuniao' => [

                'required',

                'string'

            ],

            'local' => [

                'required',

                'string',

                'in:sala_cta,sala_alinhamento_interno_cta,sala_area_tecnica,externo'

            ],

            'local_externo' => [

                'nullable',

                'string'

            ],

            'responsavel_reuniao' => [

                'required',

                'string'

            ],

            'cafe' => [

                'required',

                'string'

            ],

            'toalha_tnt' => [

                'required',

                'in:0,toalha,tnt'

            ],

            'necessario_copa' => [

                'required',

                'boolean'

            ],

            'necessario_transporte' => [

                'required',

                'boolean'

            ],

            'hora_saida_transporte' => [

                'nullable',

                'date_format:H:i'

            ],

            'hora_retorno_transporte' => [

                'nullable',

                'date_format:H:i'

            ],

        ]);



        /*

        |--------------------------------------------------------------------------

        | LOCAL EXTERNO

        |--------------------------------------------------------------------------

        */



        if ($dados['local'] !== 'externo') {

            $dados['local_externo'] = null;

        }



        /*

        |--------------------------------------------------------------------------

        | TRANSPORTE

        |--------------------------------------------------------------------------

        */



        if (!$dados['necessario_transporte']) {

            $dados['hora_saida_transporte'] = null;

            $dados['hora_retorno_transporte'] = null;

        }



        /*

        |--------------------------------------------------------------------------

        | VALIDAÇÃO DOS HORÁRIOS DO TRANSPORTE

        |--------------------------------------------------------------------------

        |

        | Saída: obrigatoriamente antes do início da reunião.

        | Retorno: pode ser igual ao término ou posterior.

        |

        */

        if ($dados['necessario_transporte']) {



            if (

                empty($dados['hora_saida_transporte']) ||

                empty($dados['hora_retorno_transporte'])

            ) {

                return back()

                    ->withInput()

                    ->with(

                        'error',

                        'Informe o horário de saída e o horário de retorno do transporte.'

                    );

            }



            $horaSaida = Carbon::createFromFormat(

                'H:i',

                $dados['hora_saida_transporte']

            );



            $horaInicioTransporte = Carbon::createFromFormat(

                'H:i',

                $dados['hora_inicio']

            );



            $horaRetorno = Carbon::createFromFormat(

                'H:i',

                $dados['hora_retorno_transporte']

            );



            $horaFimTransporte = Carbon::createFromFormat(

                'H:i',

                $dados['hora_fim']

            );



            if (!$horaSaida->lt($horaInicioTransporte)) {

                return back()

                    ->withInput()

                    ->with(

                        'error',

                        'O horário de saída do transporte deve ser antes do início da reunião.'

                    );

            }



            if (!$horaRetorno->gte($horaFimTransporte)) {

                return back()

                    ->withInput()

                    ->with(

                        'error',

                        'O horário de retorno do transporte deve ser igual ou posterior ao término da reunião.'

                    );

            }

        }



        /*

        |--------------------------------------------------------------------------

        | REGRA DE 3 HORAS DE ANTECEDÊNCIA

        |--------------------------------------------------------------------------

        */



        $inicioReuniao = Carbon::createFromFormat(

            'Y-m-d H:i',

            $dados['data_reuniao'] . ' ' . $dados['hora_inicio']

        );



        $limiteSolicitacao = $inicioReuniao

            ->copy()

            ->subHours(3);



        if (now()->greaterThan($limiteSolicitacao)) {



            return back()

                ->withInput()

                ->with(

                    'error',

                    'A solicitação deve ser realizada com pelo menos 3 horas de antecedência em relação ao início da reunião.'

                );

        }



        /*

        |--------------------------------------------------------------------------

        | VERIFICAÇÃO DE CONFLITO DE HORÁRIO

        |--------------------------------------------------------------------------

        |

        | Não permite duas reservas para o mesmo local no mesmo período.

        |

        | São considerados ocupados:

        |

        | - pré-solicitada

        | - agendado

        |

        */



        if ($dados['local'] !== 'externo') {



            $conflito = ReservaSala::query()

                ->whereDate(

                    'data_reuniao',

                    $dados['data_reuniao']

                )

                ->where('local', $dados['local'])

                ->whereRaw(

                    "LOWER(TRIM(status)) IN (?, ?)",

                    [

                        'pre_solicitada',

                        'agendado',

                    ]

                )

                ->where(function ($query) use ($dados) {



                    $query

                        ->where(

                            'hora_inicio',

                            '<',

                            $dados['hora_fim']

                        )

                        ->where(

                            'hora_fim',

                            '>',

                            $dados['hora_inicio']

                        );

                })

                ->exists();



            if ($conflito) {



                return back()

                    ->withInput()

                    ->with(

                        'error',

                        'O horário selecionado já está ocupado para este local. Escolha outro horário.'

                    );

            }

        }



        /*

        |--------------------------------------------------------------------------

        | GRAVA

        |--------------------------------------------------------------------------

        */



        $dados['status'] = 'pre_solicitada';

        $dados['idusuario'] = auth()->id();



        $solicitacao = ReservaSala::create($dados);



        /*

        |--------------------------------------------------------------------------

        | ATUALIZAÇÃO EM TEMPO REAL - ADMIN DA RESERVA DE SALAS

        |--------------------------------------------------------------------------

        | Dispara somente depois que a solicitação foi gravada com sucesso.

        | Não altera a notificação existente.

        */



        event(

            new ReservaSalaSolicitacaoCriada(

                (int) $solicitacao->id

            )

        );



        /*

        |--------------------------------------------------------------------------

        | NOTIFICA OS ADMINISTRADORES DA RESERVA DE SALAS

        |--------------------------------------------------------------------------

        |

        | O administrador da Reserva de Salas é definido pela tabela

        | de permissões do próprio módulo. Somente permissões ativas

        | recebem a notificação.

        |

        */

        $administradores = ReservaSalaPermissao::query()

            ->where('ativo', true)

            ->pluck('idusuario')

            ->filter()

            ->unique();



        foreach ($administradores as $administradorId) {

            app(NotificacaoSistemaService::class)->criar(

                usuarioId: (int) $administradorId,

                modulo: 'reserva_salas',

                tipo: 'nova_solicitacao',

                titulo: 'Nova solicitação de reserva',

                mensagem: 'Nova solicitação de reserva de sala #' . $solicitacao->id . ' aguardando análise.',

                url: route('reserva-salas.admin.show', $solicitacao->id),

                registroId: (int) $solicitacao->id,

                usuarioOrigemId: auth()->id()

            );

        }



        return redirect()

            ->route('reserva-salas.index')

            ->with(

                'success',

                'Solicitação de reserva realizada com sucesso.'

            );

    }



    /**

     * Exibe o formulário de edição da solicitação.

     */

    public function edit($id)

    {

        $solicitacao = ReservaSala::query()

            ->where('id', $id)

            ->where('idusuario', auth()->id())

            ->where('status', 'pre_solicitada')

            ->firstOrFail();



        return view(

            'reserva-salas.solicitacoes.edit',

            compact('solicitacao')

        );

    }



    /**

     * Atualiza a solicitação.

     */

    public function update(Request $request, $id)

    {

        $solicitacao = ReservaSala::query()

            ->where('id', $id)

            ->where('idusuario', auth()->id())

            ->where('status', 'pre_solicitada')

            ->firstOrFail();



        $dados = $request->validate([

            'data_reuniao' => ['required', 'date'],

            'hora_inicio' => [

                'required',

                'date_format:H:i'

            ],

            'hora_fim' => [

                'required',

                'date_format:H:i',

                'after:hora_inicio'

            ],

            'quantidade_pessoas' => [

                'required',

                'integer',

                'min:1'

            ],

            'tema_reuniao' => [

                'required',

                'string'

            ],

            'local' => [

                'required',

                'string',

                'in:sala_cta,sala_alinhamento_interno_cta,sala_area_tecnica,externo'

            ],

            'local_externo' => [

                'nullable',

                'string'

            ],

            'responsavel_reuniao' => [

                'required',

                'string'

            ],

            'cafe' => [

                'required',

                'string'

            ],

            'toalha_tnt' => [

                'required',

                'in:0,toalha,tnt'

            ],

            'necessario_copa' => [

                'required',

                'boolean'

            ],

            'necessario_transporte' => [

                'required',

                'boolean'

            ],

            'hora_saida_transporte' => [

                'nullable',

                'date_format:H:i'

            ],

            'hora_retorno_transporte' => [

                'nullable',

                'date_format:H:i'

            ],

        ]);



        /*

        |--------------------------------------------------------------------------

        | LOCAL EXTERNO

        |--------------------------------------------------------------------------

        */



        if ($dados['local'] !== 'externo') {

            $dados['local_externo'] = null;

        }



        /*

        |--------------------------------------------------------------------------

        | TRANSPORTE

        |--------------------------------------------------------------------------

        */



        if (!$dados['necessario_transporte']) {

            $dados['hora_saida_transporte'] = null;

            $dados['hora_retorno_transporte'] = null;

        }



        /*

        |--------------------------------------------------------------------------

        | VALIDAÇÃO DOS HORÁRIOS DO TRANSPORTE

        |--------------------------------------------------------------------------

        |

        | Saída: obrigatoriamente antes do início da reunião.

        | Retorno: pode ser igual ao término ou posterior.

        |

        */

        if ($dados['necessario_transporte']) {



            if (

                empty($dados['hora_saida_transporte']) ||

                empty($dados['hora_retorno_transporte'])

            ) {

                return back()

                    ->withInput()

                    ->with(

                        'error',

                        'Informe o horário de saída e o horário de retorno do transporte.'

                    );

            }



            $horaSaida = Carbon::createFromFormat(

                'H:i',

                $dados['hora_saida_transporte']

            );



            $horaInicioTransporte = Carbon::createFromFormat(

                'H:i',

                $dados['hora_inicio']

            );



            $horaRetorno = Carbon::createFromFormat(

                'H:i',

                $dados['hora_retorno_transporte']

            );



            $horaFimTransporte = Carbon::createFromFormat(

                'H:i',

                $dados['hora_fim']

            );



            if (!$horaSaida->lt($horaInicioTransporte)) {

                return back()

                    ->withInput()

                    ->with(

                        'error',

                        'O horário de saída do transporte deve ser antes do início da reunião.'

                    );

            }



            if (!$horaRetorno->gte($horaFimTransporte)) {

                return back()

                    ->withInput()

                    ->with(

                        'error',

                        'O horário de retorno do transporte deve ser igual ou posterior ao término da reunião.'

                    );

            }

        }



        /*

        |--------------------------------------------------------------------------

        | REGRA DE 3 HORAS

        |--------------------------------------------------------------------------

        */



        $inicioReuniao = Carbon::createFromFormat(

            'Y-m-d H:i',

            $dados['data_reuniao'] . ' ' . $dados['hora_inicio']

        );



        $limiteSolicitacao = $inicioReuniao

            ->copy()

            ->subHours(3);



        if (now()->greaterThan($limiteSolicitacao)) {



            return back()

                ->withInput()

                ->with(

                    'error',

                    'Esta alteração não pode ser realizada. A solicitação deve respeitar o prazo mínimo de 3 horas de antecedência.'

                );

        }



        /*

        |--------------------------------------------------------------------------

        | VERIFICAÇÃO DE CONFLITO NA ALTERAÇÃO

        |--------------------------------------------------------------------------

        |

        | Ignora a própria solicitação que está sendo alterada.

        |

        */



        if ($dados['local'] !== 'externo') {



            $conflito = ReservaSala::query()

                ->where('id', '<>', $solicitacao->id)

                ->whereDate(

                    'data_reuniao',

                    $dados['data_reuniao']

                )

                ->where('local', $dados['local'])

                ->whereRaw(

                    "LOWER(TRIM(status)) IN (?, ?)",

                    [

                        'pre_solicitada',

                        'agendado',

                    ]

                )

                ->where(function ($query) use ($dados) {



                    $query

                        ->where(

                            'hora_inicio',

                            '<',

                            $dados['hora_fim']

                        )

                        ->where(

                            'hora_fim',

                            '>',

                            $dados['hora_inicio']

                        );

                })

                ->exists();



            if ($conflito) {



                return back()

                    ->withInput()

                    ->with(

                        'error',

                        'O horário selecionado já está ocupado para este local. Escolha outro horário.'

                    );

            }

        }



        /*

        |--------------------------------------------------------------------------

        | ATUALIZA

        |--------------------------------------------------------------------------

        */



        $solicitacao->update($dados);



        return redirect()

            ->route('reserva-salas.index')

            ->with(

                'success',

                'Solicitação atualizada com sucesso.'

            );

    }



    /**

     * Exibe os dados da solicitação.

     */

    public function show($id)

    {

        $solicitacao = ReservaSala::query()

            ->where('id', $id)

            ->where('idusuario', auth()->id())

            ->firstOrFail();



        return view(

            'reserva-salas.solicitacoes.show',

            compact('solicitacao')

        );

    }



    /**

     * Cancela uma solicitação pelo próprio solicitante.

     */

    public function cancelar(Request $request, $id)

    {

        $solicitacao = ReservaSala::query()

            ->where('id', $id)

            ->where('idusuario', auth()->id())

            ->firstOrFail();



        if (!in_array(

            $solicitacao->status,

            ['pre_solicitada', 'agendado']

        )) {



            return redirect()

                ->route(

                    'reserva-salas.show',

                    $solicitacao->id

                )

                ->with(

                    'error',

                    'Esta solicitação não pode mais ser cancelada.'

                );

        }



        /*

        |--------------------------------------------------------------------------

        | CANCELAMENTO DE AGENDAMENTO

        |--------------------------------------------------------------------------

        */



        if ($solicitacao->status === 'agendado') {



            $inicioReuniao = Carbon::parse(

                $solicitacao->data_reuniao->format('Y-m-d')

                . ' '

                . $solicitacao->hora_inicio

            );



            /*

             * O cancelamento de uma reserva agendada é permitido

             * somente até 2 horas antes do início.

             *

             * Exatamente 2 horas antes ainda é permitido.

             */

            $limiteCancelamento = $inicioReuniao

                ->copy()

                ->subHours(2);



            if (

                now()->greaterThan(

                    $limiteCancelamento

                )

            ) {



                return redirect()

                    ->route(

                        'reserva-salas.show',

                        $solicitacao->id

                    )

                    ->with(

                        'error',

                        'O cancelamento de uma reserva agendada deve ser realizado com pelo menos 2 horas de antecedência.'

                    );

            }

        }



        /*

        |--------------------------------------------------------------------------

        | JUSTIFICATIVA

        |--------------------------------------------------------------------------

        */



        $dados = $request->validate([

            'motivo_cancelamento' => [

                'required',

                'string',

                'max:1000',

            ],

        ]);



        /*

        |--------------------------------------------------------------------------

        | CANCELA

        |--------------------------------------------------------------------------

        */



        $solicitacao->status = 'cancelada';

        $solicitacao->data_cancelamento = now();

        $solicitacao->motivo_cancelamento =

            $dados['motivo_cancelamento'];



        $solicitacao->save();



        return redirect()

            ->route('reserva-salas.index')

            ->with(

                'success',

                'Solicitação cancelada com sucesso.'

            );

    }



    /**

     * Retorna a disponibilidade das salas para uma determinada data.

     */

    public function disponibilidade(Request $request)

    {

        $request->validate([

            'data' => ['required', 'date'],

        ]);



        $data = $request->data;



        $reservas = ReservaSala::query()

            ->whereDate(

                'data_reuniao',

                $data

            )

            ->whereIn('status', [

                'pre_solicitada',

                'agendado',

            ])

            ->get([

                'id',

                'idusuario',

                'local',

                'hora_inicio',

                'hora_fim',

                'status',

                'tema_reuniao',

                'responsavel_reuniao',

            ]);



        /*

        |--------------------------------------------------------------------------

        | BUSCA OS SOLICITANTES

        |--------------------------------------------------------------------------

        */



        $idsUsuarios = $reservas

            ->pluck('idusuario')

            ->filter()

            ->unique()

            ->values();



        $usuarios = $idsUsuarios->isEmpty()

            ? collect()

            : \App\Models\User::query()

                ->whereIn('id', $idsUsuarios)

                ->pluck('nome', 'id');



        $reservas->each(function ($reserva) use ($usuarios) {



            $reserva->solicitante =

                $usuarios->get(

                    $reserva->idusuario

                );



        });



        /*

        |--------------------------------------------------------------------------

        | RETORNO&#x20;

        |--------------------------------------------------------------------------

        */



        return response()->json([

            'data' => $data,

            'reservas' => $reservas,

        ]);

    }

}