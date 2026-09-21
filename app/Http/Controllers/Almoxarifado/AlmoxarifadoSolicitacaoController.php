<?php

namespace App\Http\Controllers\Almoxarifado;

use App\Http\Controllers\Controller;
use App\Http\Requests\Almoxarifado\SolicitacaoRequest;
use App\Models\Almoxarifado\AlmoxarifadoMaterial;
use App\Models\Almoxarifado\AlmoxarifadoSolicitacao;
use App\Models\Unidade;
use App\Services\Almoxarifado\SolicitacaoService;
use Illuminate\Http\Request;

class AlmoxarifadoSolicitacaoController extends Controller
{
    private SolicitacaoService $service;

    public function __construct(
        SolicitacaoService $service
    ) {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $pesquisa = $request->pesquisa;

        $solicitacoes = AlmoxarifadoSolicitacao::with([
            'unidade',
            'solicitante',
            'itens',
        ])
            ->withCount('itens')
            ->pesquisar($pesquisa)
            ->orderByDesc('id')
            ->get();

        return view(
            'almoxarifado.solicitacoes.index',
            compact(
                'solicitacoes',
                'pesquisa'
            )
        );
    }

    public function create()
    {
        $unidades = Unidade::where('apagado', 0)
            ->where('os', 'cejam')
            ->orderBy('unidade', 'asc')
            ->get();

        $materiais = AlmoxarifadoMaterial::ativos()
            ->orderBy('nome')
            ->get();

        return view(
            'almoxarifado.solicitacoes.create',
            compact(
                'unidades',
                'materiais'
            )
        );
    }

    public function store(SolicitacaoRequest $request)
    {
        // dd("chegou");
        $this->service->criarSolicitacao(

            $request->validated()

        );

        return redirect()
            ->route('almoxarifado.solicitacoes.index')
            ->with(
                'success',
                'Solicitação cadastrada com sucesso.'
            );
    }

    public function show(int $id)
    {
        $solicitacao = $this->service->buscarSolicitacao($id);
        // dd($solicitacao->necessidadesCompra);

        return view(
            'almoxarifado.solicitacoes.show',
            compact('solicitacao')
        );
    }

    public function edit(int $id)
    {
        $solicitacao = $this->service->buscarSolicitacao($id);

        if ($solicitacao->status !== 'PENDENTE') {

            return redirect()
                ->route('almoxarifado.solicitacoes.show', $solicitacao->id)
                ->with(
                    'error',
                    'Somente solicitações pendentes podem ser alteradas.'
                );
        }

        $unidades = Unidade::orderBy('unidade')->get();

        $materiais = AlmoxarifadoMaterial::ativos()
            ->orderBy('nome')
            ->get();

        return view(
            'almoxarifado.solicitacoes.edit',
            compact(
                'solicitacao',
                'unidades',
                'materiais'
            )
        );
    }

    public function update(
        SolicitacaoRequest $request,
        int $id
    ) {
        $solicitacao = $this->service->buscarSolicitacao($id);

        if ($solicitacao->status !== 'PENDENTE') {

            return redirect()
                ->route('almoxarifado.solicitacoes.show', $solicitacao->id)
                ->with(
                    'error',
                    'Somente solicitações pendentes podem ser alteradas.'
                );
        }

        $this->service->atualizarSolicitacao(

            $solicitacao,

            $request->validated()

        );

        return redirect()
            ->route(
                'almoxarifado.solicitacoes.show',
                $solicitacao->id
            )
            ->with(
                'success',
                'Solicitação atualizada com sucesso.'
            );
    }
}
