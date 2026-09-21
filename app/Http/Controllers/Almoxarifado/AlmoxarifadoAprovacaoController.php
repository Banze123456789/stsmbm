<?php

namespace App\Http\Controllers\Almoxarifado;

use App\Http\Controllers\Controller;
use App\Http\Requests\Almoxarifado\AprovacaoRequest;
use App\Models\Almoxarifado\AlmoxarifadoSolicitacao;
use App\Services\Almoxarifado\AprovacaoService;
use Illuminate\Http\Request;

class AlmoxarifadoAprovacaoController extends Controller
{
    private AprovacaoService $service;

    public function __construct(
        AprovacaoService $service
    ) {
        $this->service = $service;
    }

    /**
     * Lista solicitações pendentes.
     */
    public function index(Request $request)
    {
        $pesquisa = $request->pesquisa;

        $solicitacoes = AlmoxarifadoSolicitacao::with([
            'unidade',
            'solicitante',
            'itens.material',
        ])
            ->where('status', 'PENDENTE')
            ->when($pesquisa, function ($query) use ($pesquisa) {

                $query->where(function ($q) use ($pesquisa) {

                    $q->where('numero', 'ILIKE', "%{$pesquisa}%")
                        ->orWhereHas('unidade', function ($u) use ($pesquisa) {

                            $u->where('unidade', 'ILIKE', "%{$pesquisa}%");

                        });

                });

            })
            ->orderBy('created_at')
            ->get();

        return view(
            'almoxarifado.aprovacoes.index',
            compact(
                'solicitacoes',
                'pesquisa'
            )
        );
    }

    /**
     * Exibe a tela de aprovação.
     */
    public function show($id)
    {
        $solicitacao = AlmoxarifadoSolicitacao::with([
            'unidade',
            'solicitante',
            'itens.material',
        ])
            ->findOrFail($id);

        return view(
            'almoxarifado.aprovacoes.show',
            compact('solicitacao')
        );
    }

    /**
     * Salva a aprovação.
     */
    public function update(
        AprovacaoRequest $request,
        $id
    ) {
        $solicitacao = AlmoxarifadoSolicitacao::with('itens')
            ->findOrFail($id);

        if ($solicitacao->status != 'PENDENTE') {

            return redirect()
                ->route('almoxarifado.aprovacoes.index')
                ->with(
                    'error',
                    'Esta solicitação já foi analisada.'
                );
        }

        $this->service->aprovar(
            $solicitacao,
            $request->validated()
        );

        return redirect()
            ->route('almoxarifado.aprovacoes.index')
            ->with(
                'success',
                'Solicitação aprovada com sucesso.'
            );
    }
}
