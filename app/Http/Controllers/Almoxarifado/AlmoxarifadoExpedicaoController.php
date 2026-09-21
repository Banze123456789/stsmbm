<?php

namespace App\Http\Controllers\Almoxarifado;

use App\Http\Controllers\Controller;
use App\Models\Almoxarifado\AlmoxarifadoExpedicao;
use App\Models\Almoxarifado\AlmoxarifadoSolicitacao;
use App\Services\Almoxarifado\ExpedicaoService;
use Illuminate\Http\Request;

class AlmoxarifadoExpedicaoController extends Controller
{
    private ExpedicaoService $service;

    public function __construct(
        ExpedicaoService $service
    ) {
        $this->service = $service;
    }

    /**
     * Lista expedições em andamento
     * e solicitações aprovadas aguardando geração.
     */

    /**
     * Lista solicitações aprovadas e expedições em andamento.
     */
    public function index(Request $request)
    {
        $pesquisa = $request->pesquisa;

        /*
        |--------------------------------------------------------------------------
        | Expedições em andamento
        |--------------------------------------------------------------------------
        */

        $expedicoes = AlmoxarifadoExpedicao::with([

            'solicitacao.unidade',

            'solicitacao.solicitante',

            'itens.material',

        ])
            ->whereIn('status', [

                'Pendente',

                'Separando',

                'Separada',

            ])
            ->when($pesquisa, function ($query) use ($pesquisa) {

                $query->whereHas(
                    'solicitacao',
                    function ($q) use ($pesquisa) {

                        $q->where(
                            'numero',
                            'ILIKE',
                            "%{$pesquisa}%"
                        )
                            ->orWhereHas(
                                'unidade',
                                function ($u) use ($pesquisa) {

                                    $u->where(
                                        'unidade',
                                        'ILIKE',
                                        "%{$pesquisa}%"
                                    );

                                }
                            );

                    }
                );

            })
            ->orderByDesc('id')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Solicitações aprovadas aguardando geração
        |--------------------------------------------------------------------------
        */

        $solicitacoes = AlmoxarifadoSolicitacao::with([

            'unidade',

            'solicitante',

            'itens.material',

        ])
            ->where('status', 'APROVADA')
            ->whereDoesntHave('expedicao')
            ->when($pesquisa, function ($query) use ($pesquisa) {

                $query->where(function ($q) use ($pesquisa) {

                    $q->where(
                        'numero',
                        'ILIKE',
                        "%{$pesquisa}%"
                    )
                        ->orWhereHas(
                            'unidade',
                            function ($u) use ($pesquisa) {

                                $u->where(
                                    'unidade',
                                    'ILIKE',
                                    "%{$pesquisa}%"
                                );

                            }
                        );

                });

            })
            ->orderBy('created_at')
            ->get();

        return view(
            'almoxarifado.expedicoes.index',
            compact(
                'expedicoes',
                'solicitacoes',
                'pesquisa'
            )
        );
    }

    /**
     * Tela da expedição.
     */
    /**
     * Exibe a tela de separação.
     */
    public function show($id)
    {

        $expedicao = $this->service->buscar($id);

        $expedicao->load([

            'solicitacao.unidade',

            'solicitacao.solicitante',

            'itens.material',

            'itens.solicitacaoItem',

        ]);

        $solicitacao = $expedicao->solicitacao;

        return view(
            'almoxarifado.expedicoes.show',
            compact(
                'expedicao',
                'solicitacao'
            )
        );

    }

    /**
     * Ações da expedição.
     */
    public function update(
        Request $request,
        $id
    ) {

        $expedicao = $this->service->buscar(
            $id
        );

        $acao = $request->acao;

        switch ($acao) {

            case 'separar':

                if ($expedicao->status != 'Pendente') {

                    return back()
                        ->with(
                            'error',
                            'A expedição já foi iniciada.'
                        );

                }

                $this->service->iniciarSeparacao(
                    $expedicao
                );

                return back()
                    ->with(
                        'success',
                        'Separação iniciada com sucesso.'
                    );

            case 'finalizar':

                if ($expedicao->status != 'Separando') {

                    return back()
                        ->with(
                            'error',
                            'A expedição não está em separação.'
                        );

                }

                $this->service->finalizarSeparacao(
                    $expedicao
                );

                return back()
                    ->with(
                        'success',
                        'Separação finalizada.'
                    );

            case 'entregar':

                if ($expedicao->status != 'Separada') {

                    return back()
                        ->with(
                            'error',
                            'A expedição precisa estar separada.'
                        );

                }

                $this->service->concluirEntrega(
                    $expedicao
                );

                return redirect()
                    ->route(
                        'almoxarifado.expedicoes.index'
                    )
                    ->with(
                        'success',
                        'Entrega concluída.'
                    );

            default:

                return back()
                    ->with(
                        'error',
                        'Ação inválida.'
                    );

        }

    }

    /**
     * Cria expedição.
     */
    public function store(Request $request)
    {

        $request->validate([

            'solicitacao_id' => [

                'required',

                'exists:almoxarifado_solicitacoes,id',

            ],

        ]);

        $solicitacao = AlmoxarifadoSolicitacao::with([
            'itens',
        ])
            ->findOrFail(
                $request->solicitacao_id
            );

        if ($solicitacao->status != 'APROVADA') {

            return back()
                ->with(
                    'error',
                    'Somente solicitações aprovadas geram expedição.'
                );

        }

        if (
            AlmoxarifadoExpedicao::where(
                'solicitacao_id',
                $solicitacao->id
            )->exists()
        ) {

            return back()
                ->with(
                    'error',
                    'Essa solicitação já possui expedição.'
                );

        }

        $expedicao = $this->service->criar(
            $solicitacao
        );

        return redirect()
            ->route(
                'almoxarifado.expedicoes.show',
                $expedicao->id
            )
            ->with(
                'success',
                'Expedição criada com sucesso.'
            );

    }
}
