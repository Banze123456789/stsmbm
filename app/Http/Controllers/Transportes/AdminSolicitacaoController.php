<?php

namespace App\Http\Controllers\Transportes;

use App\Http\Controllers\Controller;
use App\Models\Transportes\Agendamento;
use App\Models\Transportes\Motorista;
use App\Models\Transportes\Solicitacao;
use App\Models\Transportes\SolicitacaoAnexo;
use App\Models\Transportes\Veiculo;
use App\Models\Transportes\Viagem;
use App\Models\Transportes\ViagemTrecho;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminSolicitacaoController extends Controller
{
    /**
     * ================================================================
     * TELA DE SOLICITAÇÃO E AGENDAMENTO DIRETO
     * ================================================================
     *
     * Fluxo exclusivo desta tela:
     *
     * Solicitação
     *      ↓
     * APROVADO
     *      ↓
     * Viagem
     *      ↓
     * Trecho IDA
     *      ↓
     * Agendamento
     *      ↓
     * AGENDADO
     *
     * Somente Transporte de Passageiros.
     *
     * Não utiliza PrazoSolicitacaoService.
     */
    public function create()
    {
        $veiculos = Veiculo::where(
            'ativo',
            true
        )
            ->orderBy('descricao')
            ->get();


        $motoristas = Motorista::where(
            'ativo',
            true
        )
            ->where(
                'tipo',
                'MOTORISTA'
            )
            ->orderBy('nome')
            ->get();


        return view(
            'transportes.admin.solicitacoes.create',
            compact(
                'veiculos',
                'motoristas'
            )
        );
    }


    /**
     * ================================================================
     * SALVAR SOLICITAÇÃO E AGENDAR DIRETAMENTE
     * ================================================================
     */
    public function store(Request $request)
    {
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

            'motivo' => [
                'required',
                'string'
            ],

            'origem' => [
                'required',
                'string'
            ],

            'destino' => [
                'required',
                'string'
            ],

            'data_saida' => [
                'required',
                'date'
            ],

            'hora_saida' => [
                'required'
            ],

            'veiculo_id' => [
                'required',
                'exists:transportes_veiculos,id'
            ],

            'motorista_id' => [
                'required',
                'exists:transportes_motoristas,id'
            ],

            'inicio' => [
                'required',
                'date'
            ],

            'fim' => [
                'required',
                'date',
                'after:inicio'
            ],

            'observacao' => [
                'nullable',
                'string'
            ],

            'data_retorno' => [
                'nullable',
                'date'
            ],

            'hora_retorno' => [
                'nullable'
            ],

            'arquivos' => [
                'nullable',
                'array'
            ],

            'arquivos.*' => [
                'file',
                'max:10240'
            ]
        ]);


        /*
        |--------------------------------------------------------------------------
        | Retorno
        |--------------------------------------------------------------------------
        */

        $necessitaRetorno =
            $request->boolean('necessita_retorno');


        if ($necessitaRetorno) {

            $request->validate([
                'data_retorno' => [
                    'required',
                    'date'
                ],

                'hora_retorno' => [
                    'required'
                ]
            ]);
        }


        /*
        |--------------------------------------------------------------------------
        | Veículo
        |--------------------------------------------------------------------------
        */

        $veiculo = Veiculo::where(
            'id',
            $request->veiculo_id
        )
            ->where(
                'ativo',
                true
            )
            ->firstOrFail();


        if (
            (int) $veiculo->capacidade
            <
            (int) $request->quantidade_passageiros
        ) {

            return back()
                ->withInput()
                ->with(
                    'error',
                    'O veículo selecionado não possui capacidade suficiente para a quantidade de passageiros informada.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | Motorista
        |--------------------------------------------------------------------------
        */

        $motorista = Motorista::where(
            'id',
            $request->motorista_id
        )
            ->where(
                'ativo',
                true
            )
            ->firstOrFail();


        /*
        |--------------------------------------------------------------------------
        | Verifica conflito de veículo - IDA
        |--------------------------------------------------------------------------
        */

        $conflitoVeiculo =
            Agendamento::where(
                'ativo',
                true
            )
                ->where(
                    'veiculo_id',
                    $request->veiculo_id
                )
                ->where(function ($query) use ($request) {

                    $query
                        ->where(
                            'inicio',
                            '<',
                            $request->fim
                        )
                        ->where(
                            'fim',
                            '>',
                            $request->inicio
                        );

                })
                ->exists();


        if ($conflitoVeiculo) {

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Veículo já possui agendamento neste período.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | Verifica conflito de motorista - IDA
        |--------------------------------------------------------------------------
        */

        $conflitoMotorista =
            Agendamento::where(
                'ativo',
                true
            )
                ->where(
                    'motorista_id',
                    $request->motorista_id
                )
                ->where(function ($query) use ($request) {

                    $query
                        ->where(
                            'inicio',
                            '<',
                            $request->fim
                        )
                        ->where(
                            'fim',
                            '>',
                            $request->inicio
                        );

                })
                ->exists();


        if ($conflitoMotorista) {

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Motorista já possui agendamento neste período.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | Horário do retorno
        |--------------------------------------------------------------------------
        |
        | A tela administrativa informa somente a data e a hora
        | do retorno.
        |
        | Mantemos o mesmo padrão utilizado no fluxo existente
        | de Viagens: o retorno possui duração de 1 hora.
        |
        */

        $inicioRetorno = null;
        $fimRetorno = null;


        if ($necessitaRetorno) {

            $inicioRetorno = Carbon::createFromFormat(
                'Y-m-d H:i',
                $request->data_retorno
                . ' '
                . $request->hora_retorno
            );


            $fimRetorno = $inicioRetorno
                ->copy()
                ->addHour();


            /*
            |--------------------------------------------------------------------------
            | Verifica conflito de veículo - RETORNO
            |--------------------------------------------------------------------------
            */

            $conflitoVeiculoRetorno =
                Agendamento::where(
                    'ativo',
                    true
                )
                    ->where(
                        'veiculo_id',
                        $request->veiculo_id
                    )
                    ->where(function ($query) use (
                        $inicioRetorno,
                        $fimRetorno
                    ) {

                        $query
                            ->where(
                                'inicio',
                                '<',
                                $fimRetorno
                            )
                            ->where(
                                'fim',
                                '>',
                                $inicioRetorno
                            );

                    })
                    ->exists();


            if ($conflitoVeiculoRetorno) {

                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'Veículo já possui agendamento no período informado para o retorno.'
                    );
            }


            /*
            |--------------------------------------------------------------------------
            | Verifica conflito de motorista - RETORNO
            |--------------------------------------------------------------------------
            */

            $conflitoMotoristaRetorno =
                Agendamento::where(
                    'ativo',
                    true
                )
                    ->where(
                        'motorista_id',
                        $request->motorista_id
                    )
                    ->where(function ($query) use (
                        $inicioRetorno,
                        $fimRetorno
                    ) {

                        $query
                            ->where(
                                'inicio',
                                '<',
                                $fimRetorno
                            )
                            ->where(
                                'fim',
                                '>',
                                $inicioRetorno
                            );

                    })
                    ->exists();


            if ($conflitoMotoristaRetorno) {

                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'Motorista já possui agendamento no período informado para o retorno.'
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
            | SOLICITAÇÃO
            |--------------------------------------------------------------------------
            */

            $solicitacao =
                new Solicitacao();


            $solicitacao->idunidade =
                Auth::user()->idunidade;


            $solicitacao->id_usuario_solicitante =
                Auth::id();


            /*
            |--------------------------------------------------------------------------
            | 1 = Transporte de Passageiros
            |--------------------------------------------------------------------------
            */

            $solicitacao->tipo_servico_id =
                1;


            $solicitacao->passageiro =
                $request->passageiros;


            $solicitacao->quantidade_passageiros =
                $request->quantidade_passageiros;


            $solicitacao->motivo =
                $request->motivo;


            $solicitacao->origem =
                $request->origem;


            $solicitacao->destino =
                $request->destino;


            $solicitacao->data_saida =
                $request->data_saida;


            $solicitacao->hora_saida =
                $request->hora_saida;


            $solicitacao->necessita_retorno =
                $necessitaRetorno;


            if ($necessitaRetorno) {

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
                $request->observacao;


            /*
            |--------------------------------------------------------------------------
            | Já aprovado
            |--------------------------------------------------------------------------
            */

            $solicitacao->status =
                'APROVADO';


            $solicitacao->excluido =
                false;


            $solicitacao->save();


            /*
            |--------------------------------------------------------------------------
            | ANEXOS
            |--------------------------------------------------------------------------
            */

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
                        'solicitacao_id' =>
                            $solicitacao->id,

                        'nome_original' =>
                            $arquivo->getClientOriginalName(),

                        'caminho' =>
                            $caminho,

                        'mime_type' =>
                            $arquivo->getClientMimeType(),

                        'tamanho' =>
                            $arquivo->getSize(),

                        'id_usuario' =>
                            Auth::id(),
                    ]);
                }
            }


            /*
            |--------------------------------------------------------------------------
            | VIAGEM
            |--------------------------------------------------------------------------
            */

            $viagem =
                Viagem::create([
                    'data_viagem' =>
                        $request->data_saida,

                    'status' =>
                        'AGENDADA',

                    'observacao' =>
                        $request->observacao,

                    'usuario_criacao' =>
                        Auth::id(),
                ]);


            /*
            |--------------------------------------------------------------------------
            | TRECHO IDA
            |--------------------------------------------------------------------------
            */

            $trechoIda =
                ViagemTrecho::create([
                    'viagem_id' =>
                        $viagem->id,

                    'tipo' =>
                        'IDA',

                    'origem' =>
                        $request->origem,

                    'destino' =>
                        $request->destino,

                    'hora_saida' =>
                        $request->hora_saida,

                    'veiculo_id' =>
                        $request->veiculo_id,

                    'motorista_id' =>
                        $request->motorista_id,

                    'motoboy_id' =>
                        null,
                ]);


            /*
            |--------------------------------------------------------------------------
            | VINCULA SOLICITAÇÃO À VIAGEM - IDA
            |--------------------------------------------------------------------------
            */

            $viagem
                ->solicitacoes()
                ->attach(
                    $solicitacao->id,
                    [
                        'trecho_id' =>
                            $trechoIda->id,

                        'quantidade_passageiros' =>
                            $request->quantidade_passageiros,
                    ]
                );


            /*
            |--------------------------------------------------------------------------
            | AGENDAMENTO - IDA
            |--------------------------------------------------------------------------
            */

            $agendamentoIda =
                Agendamento::create([
                    'solicitacao_id' =>
                        $solicitacao->id,

                    'veiculo_id' =>
                        $trechoIda->veiculo_id,

                    'motorista_id' =>
                        $trechoIda->motorista_id,

                    'motoboy_id' =>
                        null,

                    'id_usuario_agendou' =>
                        Auth::id(),

                    'inicio' =>
                        $request->inicio,

                    'fim' =>
                        $request->fim,

                    'observacao' =>
                        $request->observacao,

                    'ativo' =>
                        true,

                    'status' =>
                        'AGENDADO',
                ]);


            /*
            |--------------------------------------------------------------------------
            | SOLICITAÇÃO = AGENDADO
            |--------------------------------------------------------------------------
            */

            $solicitacao->status =
                'AGENDADO';


            $solicitacao->save();


            /*
            |--------------------------------------------------------------------------
            | TRECHO RETORNO
            |--------------------------------------------------------------------------
            */

            if ($necessitaRetorno) {

                $trechoRetorno =
                    ViagemTrecho::create([
                        'viagem_id' =>
                            $viagem->id,

                        'tipo' =>
                            'RETORNO',

                        /*
                        |----------------------------------------------------------
                        | Para o retorno, origem e destino são invertidos.
                        |----------------------------------------------------------
                        */

                        'origem' =>
                            $request->destino,

                        'destino' =>
                            $request->origem,

                        'hora_saida' =>
                            $request->hora_retorno,

                        'veiculo_id' =>
                            $request->veiculo_id,

                        'motorista_id' =>
                            $request->motorista_id,

                        'motoboy_id' =>
                            null,
                    ]);


                /*
                |--------------------------------------------------------------------------
                | VINCULA SOLICITAÇÃO AO RETORNO
                |--------------------------------------------------------------------------
                */

                $viagem
                    ->solicitacoes()
                    ->attach(
                        $solicitacao->id,
                        [
                            'trecho_id' =>
                                $trechoRetorno->id,

                            'quantidade_passageiros' =>
                                $request->quantidade_passageiros,
                        ]
                    );


                /*
                |--------------------------------------------------------------------------
                | AGENDAMENTO - RETORNO
                |--------------------------------------------------------------------------
                */

                Agendamento::create([
                    'solicitacao_id' =>
                        $solicitacao->id,

                    'veiculo_id' =>
                        $trechoRetorno->veiculo_id,

                    'motorista_id' =>
                        $trechoRetorno->motorista_id,

                    'motoboy_id' =>
                        null,

                    'id_usuario_agendou' =>
                        Auth::id(),

                    'inicio' =>
                        $inicioRetorno,

                    'fim' =>
                        $fimRetorno,

                    'observacao' =>
                        $request->observacao,

                    'ativo' =>
                        true,

                    'status' =>
                        'AGENDADO',
                ]);
            }


            /*
            |--------------------------------------------------------------------------
            | COMMIT
            |--------------------------------------------------------------------------
            */

            DB::commit();


            return redirect()
                ->route(
                    'transportes.viagens.index'
                )
                ->with(
                    'success',
                    'Solicitação criada, agendada e vinculada à viagem com sucesso.'
                );


        } catch (\Throwable $e) {

            DB::rollBack();

            report($e);


            return back()
                ->withInput()
                ->with(
                    'error',
                    'Não foi possível criar e agendar a solicitação.'
                );
        }
    }
}