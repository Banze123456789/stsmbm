<?php

namespace App\Http\Controllers\Protocolos\Prostata;

use App\Http\Controllers\Controller;
use App\Models\Protocolos\Prostata\ProtocoloProstataAcompanhamento;
use App\Models\Protocolos\Prostata\ProtocoloProstataBiopsia;
use App\Models\Protocolos\Prostata\ProtocoloProstataRegulacaoContato;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProtocoloProstataRegulacaoController extends Controller
{
    /**
     * Lista os pacientes encaminhados para a Regulação
     * do Protocolo de Próstata.
     *
     * Regra:
     * - Paciente sem biópsia agendada permanece na fila.
     * - Paciente com biópsia agendada permanece na fila.
     * - Somente após a retirada da guia o paciente deixa a fila da Regulação.
     */
    public function index()
    {
        $acompanhamentos = ProtocoloProstataAcompanhamento::with([
                'paciente',
                'biopsias',
            ])
            ->where('ativo', true)
            ->where('unidades_id', Auth::user()?->idunidade)
            ->orderBy('data_inicio')
            ->get()
            ->filter(function ($acompanhamento) {
                /*
                 * A fila da Regulação considera somente a última biópsia.
                 *
                 * Isso permite que um paciente retorne à Regulação depois
                 * de uma tentativa anterior, mesmo que a guia da tentativa
                 * anterior já tenha sido retirada.
                 *
                 * Quando a última tentativa terminou como:
                 * - não compareceu; ou
                 * - sem condições clínicas;
                 * o paciente também deve voltar para a fila, mesmo que a
                 * guia daquela tentativa já tenha sido retirada.
                 */
                $biopsiaAtual = $acompanhamento->biopsias
                    ->sortByDesc('id')
                    ->first();

                $motivoNaoRealizacao = $biopsiaAtual?->motivo_nao_realizacao;

                $deveRetornarParaRegulacao = in_array(
                    $motivoNaoRealizacao,
                    [
                        'nao_compareceu',
                        'sem_condicoes_clinicas',
                    ],
                    true
                );

                return $deveRetornarParaRegulacao
                    || !$biopsiaAtual
                    || empty($biopsiaAtual->data_retirada_guia);
            })
            ->values();

        $totalPacientes = $acompanhamentos->count();

        $aguardandoBiopsia = $acompanhamentos
            ->filter(function ($acompanhamento) {
                $biopsia = $acompanhamento->biopsias
                    ->sortByDesc('id')
                    ->first();

                return !$biopsia || empty($biopsia->data_agendamento);
            })
            ->count();

        $biopsiasAgendadas = $acompanhamentos
            ->filter(function ($acompanhamento) {
                $biopsia = $acompanhamento->biopsias
                    ->sortByDesc('id')
                    ->first();

                return $biopsia && !empty($biopsia->data_agendamento);
            })
            ->count();

        return view(
            'protocolos.prostata.regulacao.index',
            compact(
                'acompanhamentos',
                'totalPacientes',
                'aguardandoBiopsia',
                'biopsiasAgendadas'
            )
        );
    }

    /**
     * Tela de edição do acompanhamento na Regulação.
     */
   /**
 * Tela de edição do acompanhamento na Regulação.
 */
public function editar(
    ProtocoloProstataAcompanhamento $acompanhamento
) {
    if ((int) $acompanhamento->unidades_id !== (int) Auth::user()?->idunidade) {
        abort(404);
    }

    $acompanhamento->load([
        'paciente',
        'contatosRegulacao',
        'biopsias',
    ]);

    /*
     * Contatos realizados pela Regulação.
     */
    $contatos = $acompanhamento->contatosRegulacao()
        ->latest('id')
        ->get();

    /*
     * Biópsias cadastradas pela Regulação.
     */
    $biopsias = $acompanhamento->biopsias()
        ->latest('id')
        ->get();

    /*
     * Última biópsia cadastrada.
     */
    $biopsiaAtual = $biopsias->first();

    return view(
        'protocolos.prostata.regulacao.editar',
        compact(
            'acompanhamento',
            'contatos',
            'biopsias',
            'biopsiaAtual'
        )
    );
}

    /**
     * Registra um contato realizado pela Regulação.
     */
    public function registrarContato(
        Request $request,
        ProtocoloProstataAcompanhamento $acompanhamento
    ) {
        $dados = $request->validate([
            'tipo_contato' => [
                'required',
                Rule::in([
                    'ligacao',
                    'asas',
                    'sms',
                    'e_saude',
                    'agenda_facil',
                    'assistencia_social',
                ]),
            ],

            'detalhe_contato' => [
                'nullable',
                'string',
            ],

            'status_contato' => [
                'required',
                Rule::in([
                    'confirmado',
                    'cancelado',
                    'nao_respondeu',
                ]),
            ],

            'confirmado_por' => [
                'nullable',
                'string',
                'max:255',
                'required_if:status_contato,confirmado',
            ],

            'observacao' => [
                'nullable',
                'string',
            ],
        ], [
            'tipo_contato.required' => 'Selecione o tipo de contato.',
            'tipo_contato.in' => 'Tipo de contato inválido.',
            'status_contato.required' => 'Selecione o resultado do contato.',
            'status_contato.in' => 'Resultado do contato inválido.',
            'confirmado_por.required_if' => 'Informe quem confirmou o contato.',
        ]);

        if ((int) $acompanhamento->unidades_id !== (int) Auth::user()?->idunidade) {
            abort(404);
        }

        ProtocoloProstataRegulacaoContato::create([
            'id_protocolo_prostata_acompanhamento' => $acompanhamento->id,
            'usuarios_id' => Auth::id(),
            'unidades_id' => Auth::user()?->idunidade,
            'tipo_contato' => $dados['tipo_contato'],
            'detalhe_contato' => $dados['detalhe_contato'] ?? null,
            'status_contato' => $dados['status_contato'],
            'confirmado_por' => $dados['confirmado_por'] ?? null,
            'observacao' => $dados['observacao'] ?? null,
        ]);

        return redirect()
            ->route(
                'protocolos.prostata.regulacao.editar',
                $acompanhamento
            )
            ->with(
                'success',
                'Contato registrado com sucesso.'
            );
    }

    /**
     * Agenda ou atualiza a data da biópsia.
     *
     * IMPORTANTE:
     * O agendamento NÃO altera o status do paciente
     * e NÃO retira o paciente da fila da Regulação.
     */
    public function agendarBiopsia(
        Request $request,
        ProtocoloProstataAcompanhamento $acompanhamento
    ) {
        if ((int) $acompanhamento->unidades_id !== (int) Auth::user()?->idunidade) {
            abort(404);
        }

        $dados = $request->validate([
            'data_agendamento' => [
                'required',
                'date',
            ],

            'observacao' => [
                'nullable',
                'string',
            ],
        ], [
            'data_agendamento.required' =>
                'Informe a data da biópsia.',

            'data_agendamento.date' =>
                'A data da biópsia é inválida.',
        ]);

        /*
         * Procura a última biópsia cadastrada para este acompanhamento.
         */
        $biopsiaAtual = $acompanhamento->biopsias()
            ->latest('id')
            ->first();

        /*
         * Se existe uma biópsia pendente de retirada da guia,
         * apenas atualizamos o agendamento.
         */
        if (
            $biopsiaAtual &&
            empty($biopsiaAtual->data_retirada_guia)
        ) {
            $biopsiaAtual->update([
                'data_agendamento' => $dados['data_agendamento'],
                'observacao' => $dados['observacao'] ?? null,
            ]);
        } else {
            /*
             * Caso a última biópsia já tenha tido a guia retirada,
             * cria um novo registro de biópsia.
             */
            ProtocoloProstataBiopsia::create([
                'id_protocolo_prostata_acompanhamento' =>
                    $acompanhamento->id,

                'usuarios_id' => Auth::id(),

                'unidades_id' => Auth::user()?->idunidade,

                'data_agendamento' =>
                    $dados['data_agendamento'],

                'observacao' =>
                    $dados['observacao'] ?? null,
            ]);
        }

        return redirect()
            ->route('protocolos.prostata.regulacao.index')
            ->with(
                'success',
                'Biópsia agendada com sucesso.'
            );
    }

    /**
     * Registra a retirada da guia.
     *
     * SOMENTE neste momento o paciente deixa a fila
     * da Regulação.
     *
     * O status do paciente não é alterado automaticamente.
     */
    public function atualizarRetiradaGuia(
        Request $request,
        ProtocoloProstataAcompanhamento $acompanhamento,
        ProtocoloProstataBiopsia $biopsia
    ) {
        if ((int) $acompanhamento->unidades_id !== (int) Auth::user()?->idunidade) {
            abort(404);
        }

        /*
         * Garante que a biópsia pertence ao acompanhamento informado
         * na URL.
         */
        if (
            (int) $biopsia->id_protocolo_prostata_acompanhamento
            !==
            (int) $acompanhamento->id
        ) {
            abort(404);
        }

        if ((int) $biopsia->unidades_id !== (int) Auth::user()?->idunidade) {
            abort(404);
        }

        /*
         * Não permite retirada de guia sem biópsia agendada.
         */
        if (empty($biopsia->data_agendamento)) {
            return redirect()
                ->route(
                    'protocolos.prostata.regulacao.editar',
                    $acompanhamento
                )
                ->with(
                    'error',
                    'Não é possível registrar a retirada da guia sem uma biópsia agendada.'
                );
        }

        $dados = $request->validate([
            'data_retirada_guia' => [
                'nullable',
                'date',
            ],
        ], [
            'data_retirada_guia.date' =>
                'A data de retirada da guia é inválida.',
        ]);

        /*
         * Se a tela não enviar a data, considera a data/hora atual.
         */
        $biopsia->update([
            'data_retirada_guia' =>
                $dados['data_retirada_guia'] ?? now(),
        ]);

        /*
         * IMPORTANTE:
         * Não alteramos ativo nem status_paciente aqui.
         *
         * O paciente deixa de aparecer na fila porque o método index()
         * filtra os registros que já possuem data_retirada_guia.
         */
        return redirect()
            ->route('protocolos.prostata.regulacao.index')
            ->with(
                'success',
                'Retirada da guia registrada com sucesso. O paciente foi retirado da fila da Regulação.'
            );
    }
}