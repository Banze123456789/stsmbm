<?php

namespace App\Http\Controllers\Transportes;

use App\Http\Controllers\Controller;
use App\Models\Transportes\Agendamento;
use App\Models\Transportes\Motorista;
use App\Models\Transportes\Veiculo;
use App\Models\Transportes\TransportesMotoristaVeiculo;
use App\Models\Transportes\ViagemTrecho;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class ViagemTrechoController extends Controller
{

    public function editar($id)
    {

        $trecho = ViagemTrecho::with([

            'viagem',

            'veiculo',

            'motorista',

            'motoboy',

        ])

        ->findOrFail($id);


        /*
        |--------------------------------------------------------------------------
        | Identifica se o trecho é de Motoboy
        |--------------------------------------------------------------------------
        */

        $isMotoboy = $trecho->viagem

            ->solicitacoes()

            ->wherePivot(

                'trecho_id',

                $trecho->id

            )

            ->where(

                'tipo_servico_id',

                2

            )

            ->exists();


        /*
        |--------------------------------------------------------------------------
        | Horário atual
        |--------------------------------------------------------------------------
        |
        | O trecho possui o horário inicial.
        | O horário final pertence ao agendamento.
        |
        | Pegamos o primeiro agendamento ativo vinculado a este trecho
        | para preencher a tela.
        |
        */

        $idsSolicitacoesTrecho = DB::table(
            'transportes_viagem_solicitacoes'
        )
            ->where(
                'viagem_id',
                $trecho->viagem_id
            )
            ->where(
                'trecho_id',
                $trecho->id
            )
            ->pluck(
                'solicitacao_id'
            );


        /*
        |--------------------------------------------------------------------------
        | Solicitações vinculadas diretamente ao trecho
        |--------------------------------------------------------------------------
        |
        | Não usamos relacionamento Solicitacao::viagens().
        | O vínculo correto está na tabela pivot:
        | transportes_viagem_solicitacoes.
        |
        */

        $idsSolicitacoesTrecho = DB::table(
            'transportes_viagem_solicitacoes'
        )
            ->where(
                'viagem_id',
                $trecho->viagem_id
            )
            ->where(
                'trecho_id',
                $trecho->id
            )
            ->pluck(
                'solicitacao_id'
            );


        /*
        |--------------------------------------------------------------------------
        | Primeiro agendamento ativo do trecho
        |--------------------------------------------------------------------------
        */

        $agendamento = Agendamento::where(
            'ativo',
            true
        )
            ->whereIn(
                'solicitacao_id',
                $idsSolicitacoesTrecho
            )
            ->orderBy(
                'id'
            )
            ->first();


        $horaInicio = $trecho->hora_saida

            ? substr(

                $trecho->hora_saida,

                0,

                5

            )

            : null;


        $horaFim = $agendamento && $agendamento->fim

            ? Carbon::parse(

                $agendamento->fim

            )->format('H:i')

            : null;


        /*
        |--------------------------------------------------------------------------
        | Veículos disponíveis
        |--------------------------------------------------------------------------
        |
        | Motoboy não utiliza veículo.
        |
        | Para os demais serviços:
        | ativos + veículo atual, mesmo que inativo.
        |
        */

        $veiculos = collect();


        if (!$isMotoboy) {

            $veiculos = Veiculo::where(

                'ativo',

                true

            )

            ->when(

                $trecho->veiculo_id,

                function ($query) use ($trecho) {

                    $query->orWhere(

                        'id',

                        $trecho->veiculo_id

                    );

                }

            )

            ->orderBy(

                'descricao'

            )

            ->get();

        }


        /*
        |--------------------------------------------------------------------------
        | Motoristas / Motoboys
        |--------------------------------------------------------------------------
        |
        | Ambos utilizam a tabela transportes_motoristas.
        |
        | Mantemos ativos + pessoa atualmente vinculada ao trecho,
        | mesmo que esteja inativa, preservando o histórico.
        |
        */

        $idPessoaAtual = $isMotoboy

            ? $trecho->motoboy_id

            : $trecho->motorista_id;


        $motoristas = Motorista::where(

            'ativo',

            true

        )

        ->when(

            $idPessoaAtual,

            function ($query) use ($idPessoaAtual) {

                $query->orWhere(

                    'id',

                    $idPessoaAtual

                );

            }

        )

        ->orderBy(

            'nome'

        )

        ->get();


        /*
        |--------------------------------------------------------------------------
        | Vínculos Motorista / Veículo
        |--------------------------------------------------------------------------
        |
        | O vínculo padrão é usado normalmente. Quando o trecho utiliza um
        | motorista/veículo fora de um vínculo válido para a data da viagem,
        | a tela entra automaticamente em modo de substituição excepcional.
        | Viagens existentes continuam gravando os IDs antigos.
        |
        */

        $vinculosMotoristaVeiculo = collect();
        $vinculoAtual = null;

        if (!$isMotoboy) {
            $vinculosMotoristaVeiculo = TransportesMotoristaVeiculo::with([
                'motorista',
                'veiculo',
            ])
                ->where(function ($query) {
                    $query->where('ativo', true)
                        ->orWhere(function ($q) {
                            $q->whereNotNull('data_fim')
                                ->where('data_fim', '>=', now()->toDateString());
                        });
                })
                ->orderBy('data_inicio')
                ->get();

            $dataViagem = optional($trecho->viagem)->data_viagem;
            $dataViagem = $dataViagem
                ? Carbon::parse($dataViagem)->toDateString()
                : null;

            if ($trecho->motorista_id && $trecho->veiculo_id && $dataViagem) {
                $vinculoAtual = TransportesMotoristaVeiculo::with([
                    'motorista',
                    'veiculo',
                ])
                    ->where('motorista_id', $trecho->motorista_id)
                    ->where('veiculo_id', $trecho->veiculo_id)
                    ->where('data_inicio', '<=', $dataViagem)
                    ->where(function ($query) use ($dataViagem) {
                        $query->whereNull('data_fim')
                            ->orWhere('data_fim', '>=', $dataViagem);
                    })
                    ->orderByDesc('ativo')
                    ->orderByDesc('id')
                    ->first();
            }
        }


        return view(

            'transportes.viagem_trechos.edit',

            compact(

                'trecho',

                'veiculos',

                'motoristas',

                'isMotoboy',

                'horaInicio',

                'horaFim',
                'vinculosMotoristaVeiculo',
                'vinculoAtual'

            )

        );

    }


    public function atualizarRecursos(Request $request, $id)
    {

        /*
        |--------------------------------------------------------------------------
        | Carrega o trecho
        |--------------------------------------------------------------------------
        */

        $trecho = ViagemTrecho::with([

            'viagem.solicitacoes',

            'veiculo',

            'motorista',

            'motoboy',

        ])

        ->findOrFail($id);


        /*
        |--------------------------------------------------------------------------
        | Identifica se o trecho é de Motoboy
        |--------------------------------------------------------------------------
        */

        $isMotoboy = $trecho->viagem

            ->solicitacoes()

            ->wherePivot(

                'trecho_id',

                $trecho->id

            )

            ->where(

                'tipo_servico_id',

                2

            )

            ->exists();


        /*
        |--------------------------------------------------------------------------
        | Motorista / Veículo: vínculo padrão ou substituição excepcional
        |--------------------------------------------------------------------------
        */

        if (!$isMotoboy) {
            $modoRecurso = $request->input('modo_recurso', 'vinculo');

            if ($modoRecurso === 'vinculo') {
                $vinculoId = $request->input('motorista_veiculo_id');

                if (!$vinculoId) {
                    return back()
                        ->withInput()
                        ->with('error', 'Selecione o vínculo Motorista / Veículo.')
                        ;
                }

                $vinculo = TransportesMotoristaVeiculo::with([
                    'motorista',
                    'veiculo',
                ])->find($vinculoId);

                if (!$vinculo) {
                    return back()
                        ->withInput()
                        ->with('error', 'O vínculo Motorista / Veículo selecionado não foi encontrado.')
                        ;
                }

                $dataViagem = optional($trecho->viagem)->data_viagem;
                $dataViagem = $dataViagem
                    ? Carbon::parse($dataViagem)->toDateString()
                    : null;

                $dataValida = $dataViagem
                    && $vinculo->data_inicio <= $dataViagem
                    && (!$vinculo->data_fim || $vinculo->data_fim >= $dataViagem);

                if (!$vinculo->ativo || !$dataValida) {
                    return back()
                        ->withInput()
                        ->with('error', 'O vínculo selecionado não está válido para a data desta viagem.')
                        ;
                }

                $request->merge([
                    'veiculo_id' => $vinculo->veiculo_id,
                    'motorista_id' => $vinculo->motorista_id,
                ]);
            } else {
                $request->merge([
                    'veiculo_id' => $request->input('excecao_veiculo_id'),
                    'motorista_id' => $request->input('excecao_motorista_id'),
                ]);

                if (!$request->filled('veiculo_id') || !$request->filled('motorista_id')) {
                    return back()
                        ->withInput()
                        ->with('error', 'Na substituição excepcional, selecione o motorista e o veículo.')
                        ;
                }
            }
        }


        /*
        |--------------------------------------------------------------------------
        | Validação
        |--------------------------------------------------------------------------
        */

        $request->validate([

            'origem' => [

                'required',

                'string',

                'max:255',

            ],

            'destino' => [

                'required',

                'string',

                'max:255',

            ],

            'hora_saida' => [

                'required',

                'date_format:H:i',

            ],

            'hora_fim' => [

                'required',

                'date_format:H:i',

            ],

            'veiculo_id' => [

                'nullable',

                'exists:transportes_veiculos,id'

            ],

            'motorista_id' => [

                'nullable',

                'exists:transportes_motoristas,id'

            ],

            'motoboy_id' => [

                'nullable',

                'exists:transportes_motoristas,id'

            ],

            'observacao' => [

                'nullable',

                'string'

            ],

        ]);


        /*
        |--------------------------------------------------------------------------
        | Validação do horário
        |--------------------------------------------------------------------------
        |
        | Permite viagens que passam da meia-noite:
        |
        | 23:40 -> 00:40
        |
        */

        $horaInicio = Carbon::createFromFormat(

            'H:i',

            $request->hora_saida

        );


        $horaFim = Carbon::createFromFormat(

            'H:i',

            $request->hora_fim

        );


        if ($horaFim->lessThanOrEqualTo($horaInicio)) {

            $horaFim->addDay();

        }


        /*
        |--------------------------------------------------------------------------
        | Validação de recurso Motoboy
        |--------------------------------------------------------------------------
        */

        if ($isMotoboy) {

            if (!$request->filled('motoboy_id')) {

                return back()

                    ->withInput()

                    ->with(

                        'error',

                        'Selecione o motoboy responsável pelo trecho.'

                    );

            }

        } else {

            /*
            |----------------------------------------------------------------------
            | Validação de disponibilidade do veículo e motorista
            |----------------------------------------------------------------------
            |
            | O mesmo veículo não pode estar em dois agendamentos ativos
            | com horários sobrepostos.
            |
            | O mesmo motorista também não pode estar em dois agendamentos
            | ativos com horários sobrepostos.
            |
            | Os agendamentos pertencentes ao próprio trecho em edição
            | são ignorados, permitindo manter o mesmo recurso ou trocar
            | somente o motorista, somente o veículo ou ambos.
            |
            */

            $inicioDisponibilidade = Carbon::parse(
                optional($trecho->viagem)->data_viagem . ' ' . $request->hora_saida
            );

            $fimDisponibilidade = Carbon::parse(
                optional($trecho->viagem)->data_viagem . ' ' . $request->hora_fim
            );

            if ($fimDisponibilidade->lessThanOrEqualTo($inicioDisponibilidade)) {
                $fimDisponibilidade->addDay();
            }

            $idsAgendamentosDoTrecho = Agendamento::where(
                'ativo',
                true
            )
                ->whereIn(
                    'solicitacao_id',
                    DB::table('transportes_viagem_solicitacoes')
                        ->where('viagem_id', $trecho->viagem_id)
                        ->where('trecho_id', $trecho->id)
                        ->pluck('solicitacao_id')
                )
                ->pluck('id');

            if ($request->veiculo_id) {
                $conflitoVeiculo = Agendamento::where(
                    'veiculo_id',
                    $request->veiculo_id
                )
                    ->where('ativo', true)
                    ->whereNotIn('id', $idsAgendamentosDoTrecho)
                    ->where(function ($query) use ($inicioDisponibilidade, $fimDisponibilidade) {
                        $query
                            ->where('inicio', '<', $fimDisponibilidade)
                            ->where('fim', '>', $inicioDisponibilidade);
                    })
                    ->exists();

                if ($conflitoVeiculo) {
                    return back()
                        ->withInput()
                        ->with(
                            'error',
                            'O veículo já possui uma viagem agendada neste horário.'
                        );
                }
            }

            if ($request->motorista_id) {
                $conflitoMotorista = Agendamento::where(
                    'motorista_id',
                    $request->motorista_id
                )
                    ->where('ativo', true)
                    ->whereNotIn('id', $idsAgendamentosDoTrecho)
                    ->where(function ($query) use ($inicioDisponibilidade, $fimDisponibilidade) {
                        $query
                            ->where('inicio', '<', $fimDisponibilidade)
                            ->where('fim', '>', $inicioDisponibilidade);
                    })
                    ->exists();

                if ($conflitoMotorista) {
                    return back()
                        ->withInput()
                        ->with(
                            'error',
                            'O motorista já possui uma viagem agendada neste horário.'
                        );
                }
            }

            /*
            |--------------------------------------------------------------------------
            | Validação de capacidade do veículo
            |--------------------------------------------------------------------------
            */

            if ($request->veiculo_id) {

                $veiculo = Veiculo::findOrFail(

                    $request->veiculo_id

                );


                $totalPassageiros = $trecho->viagem

                    ->solicitacoes()

                    ->wherePivot(

                        'trecho_id',

                        $trecho->id

                    )

                    ->sum(

                        'transportes_viagem_solicitacoes.quantidade_passageiros'

                    );


                if (

                    $veiculo->capacidade < $totalPassageiros

                ) {

                    return back()

                        ->withInput()

                        ->with(

                            'error',

                            'O veículo selecionado não possui capacidade suficiente para os passageiros deste trecho.'

                        );

                }

            }

        }


        DB::beginTransaction();

        try {

            /*
            |--------------------------------------------------------------------------
            | Atualiza o trecho
            |--------------------------------------------------------------------------
            */

            if ($isMotoboy) {

                $trecho->update([

                    'origem' => $request->origem,

                    'destino' => $request->destino,

                    'hora_saida' => $request->hora_saida,

                    'veiculo_id' => null,

                    'motorista_id' => null,

                    'motoboy_id' => $request->motoboy_id,

                    'observacao' => $request->observacao,

                ]);

            } else {

                $trecho->update([

                    'origem' => $request->origem,

                    'destino' => $request->destino,

                    'hora_saida' => $request->hora_saida,

                    'veiculo_id' => $request->veiculo_id,

                    'motorista_id' => $request->motorista_id,

                    'motoboy_id' => null,

                    'observacao' => $request->observacao,

                ]);

            }


            /*
            |--------------------------------------------------------------------------
            | Atualiza os agendamentos deste trecho
            |--------------------------------------------------------------------------
            |
            | O horário final não pertence a transportes_viagem_trechos.
            | Ele pertence a transportes_agendamentos.
            |
            | Todas as solicitações vinculadas a este trecho recebem
            | o novo intervalo e os novos recursos.
            |
            */

            $idsSolicitacoesTrecho = DB::table(
                'transportes_viagem_solicitacoes'
            )
                ->where(
                    'viagem_id',
                    $trecho->viagem_id
                )
                ->where(
                    'trecho_id',
                    $trecho->id
                )
                ->pluck(
                    'solicitacao_id'
                );


            $idsSolicitacoesTrecho = DB::table(
                'transportes_viagem_solicitacoes'
            )
                ->where(
                    'viagem_id',
                    $trecho->viagem_id
                )
                ->where(
                    'trecho_id',
                    $trecho->id
                )
                ->pluck(
                    'solicitacao_id'
                );


            $agendamentos = Agendamento::where(
                'ativo',
                true
            )
                ->whereIn(
                    'solicitacao_id',
                    $idsSolicitacoesTrecho
                )
                ->get();


            foreach ($agendamentos as $agendamento) {

                $dataAgendamento = Carbon::parse(

                    $agendamento->inicio
                        ?? $agendamento->fim
                        ?? $trecho->viagem->data_viagem

                )->format('Y-m-d');


                $novoInicio = Carbon::parse(

                    $dataAgendamento
                    . ' '
                    . $request->hora_saida

                );


                $novoFim = Carbon::parse(

                    $dataAgendamento
                    . ' '
                    . $request->hora_fim

                );


                if ($novoFim->lessThanOrEqualTo($novoInicio)) {

                    $novoFim->addDay();

                }


                $agendamento->update([

                    'veiculo_id' => $isMotoboy
                        ? null
                        : $request->veiculo_id,

                    'motorista_id' => $isMotoboy
                        ? null
                        : $request->motorista_id,

                    'motoboy_id' => $isMotoboy
                        ? $request->motoboy_id
                        : null,

                    'inicio' => $novoInicio,

                    'fim' => $novoFim,

                ]);

            }


            DB::commit();


            return redirect()

                ->route(

                    'transportes.viagens.show',

                    $trecho->viagem_id

                )

                ->with(

                    'success',

                    'Trecho da viagem atualizado com sucesso.'

                );

        } catch (\Throwable $e) {

            DB::rollBack();

            return back()

                ->withInput()

                ->with(

                    'error',

                    'Não foi possível atualizar o trecho: '
                    . $e->getMessage()

                );

        }

    }

}