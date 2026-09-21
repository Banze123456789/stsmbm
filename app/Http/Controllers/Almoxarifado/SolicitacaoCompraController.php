<?php

namespace App\Http\Controllers\Almoxarifado;

use App\Http\Controllers\Controller;
use App\Models\Almoxarifado\AlmoxarifadoMaterial;
use App\Models\Almoxarifado\AlmoxarifadoSolicitacaoCompra;
use App\Models\Almoxarifado\AlmoxarifadoSolicitacaoCompraItem;
use App\Models\Unidade;
use App\Services\Almoxarifado\SolicitacaoCompraService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SolicitacaoCompraController extends Controller
{
    public function index(
        Request $request,
        SolicitacaoCompraService $service
    ) {
        $mes = $request->mes ?? date('m');

        $ano = $request->ano ?? date('Y');

        /*
        |--------------------------------------------------------------------------
        | DADOS DO CONSUMO
        |--------------------------------------------------------------------------
        | Mantém a regra atual:
        | somente materiais que tiveram SAÍDA no período.
        |--------------------------------------------------------------------------
        */

        $dados = $service->listar(
            (int) $mes,
            (int) $ano,
            $request->idunidade
        );

        /*
        |--------------------------------------------------------------------------
        | MATERIAIS PARA O MODAL
        |--------------------------------------------------------------------------
        | Todos os materiais ativos cadastrados no Almoxarifado.
        |
        | Esta lista é independente do histórico de consumo.
        |--------------------------------------------------------------------------
        */

        $materiais = AlmoxarifadoMaterial::ativos()
            ->orderBy('nome')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | UNIDADES
        |--------------------------------------------------------------------------
        */

        $unidades = Unidade::where('apagado', 0)
            ->where('os', 'cejam')
            ->orderBy('unidade')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | SOLICITAÇÕES GERADAS
        |--------------------------------------------------------------------------
        */

        $solicitacoesGeradas = AlmoxarifadoSolicitacaoCompra::with([
            'usuario',
            'itens',
        ])
            ->where('mes', $mes)
            ->where('ano', $ano)
            ->orderByDesc('id')
            ->get();

        return view(
            'almoxarifado.solicitacao_compra.index',
            compact(
                'dados',
                'materiais',
                'unidades',
                'mes',
                'ano',
                'solicitacoesGeradas'
            )
        );
    }

    public function gerar(Request $request)
    {
        $request->validate([
            'distribuicao' => ['required', 'array'],
            'mes' => ['required'],
            'ano' => ['required'],
            'observacao' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($request) {

            $solicitacao = AlmoxarifadoSolicitacaoCompra::create([

                'mes' => $request->mes,

                'ano' => $request->ano,

                'usuario_id' => Auth::id(),

                'status' => 'ABERTA',

                'observacao' => $request->observacao,

            ]);

            foreach ($request->distribuicao as $item) {

                $quantidadeSolicitada = (int) (
                    $item['quantidade_solicitada'] ?? 0
                );

                if ($quantidadeSolicitada <= 0) {
                    continue;
                }

                $material = AlmoxarifadoMaterial::findOrFail(
                    $item['material_id']
                );

                $quantidadeSugerida = (int) (
                    $item['quantidade'] ?? 0
                );

                $origem = $item['origem'] ?? 'AUTOMATICO';

                $alterado = $origem !== 'AUTOMATICO';

                $percentual = $quantidadeSugerida > 0
                    ? round(
                        (
                            $quantidadeSolicitada /
                            $quantidadeSugerida
                        ) * 100,
                        2
                    )
                    : 0;

                $estoqueAtual = DB::table(
                    'almoxarifado_lotes'
                )
                    ->where(
                        'material_id',
                        $material->id
                    )
                    ->sum('saldo');

                $lote = DB::table(
                    'almoxarifado_lotes'
                )
                    ->where(
                        'material_id',
                        $material->id
                    )
                    ->orderByDesc(
                        'data_entrada'
                    )
                    ->first();

                $valorUnitario = $lote->valor_unitario ?? 0;

                AlmoxarifadoSolicitacaoCompraItem::create([

                    'solicitacao_compra_id' => $solicitacao->id,

                    'material_id' => $material->id,

                    'nome_snapshot' =>
                        $item['nome'] ?? $material->nome,

                    'marca_snapshot' =>
                        $item['marca'] ?? $material->marca,

                    'modelo_snapshot' =>
                        $item['modelo'] ?? $material->modelo,

                    'descricao_fornecedor' =>
                        $material->nome,

                    'unidade_snapshot' =>
                        $item['unidade'] ?? null,

                    'centro_custo_snapshot' =>
                        $item['centro_custo'] ?? null,

                    'quantidade_sugerida' =>
                        $quantidadeSugerida,

                    'quantidade_solicitada' =>
                        $quantidadeSolicitada,

                    'total_consumo_material' =>
                        $quantidadeSugerida,

                    'percentual' =>
                        $percentual,

                    'origem' =>
                        $origem,

                    'alteracao_manual' =>
                        $alterado,

                    'alterado_em' =>
                        $alterado ? now() : null,

                    'alterado_por' =>
                        $alterado ? Auth::id() : null,

                    'em_estoque' =>
                        $estoqueAtual,

                    'valor_unitario' =>
                        $valorUnitario,

                    'valor_total' =>
                        $valorUnitario *
                        $quantidadeSolicitada,

                ]);
            }
        });

        return redirect()
            ->route(
                'almoxarifado.solicitacao-compra.lista'
            )
            ->with(
                'success',
                'Solicitação de compra gerada com sucesso.'
            );
    }

    public function show($id)
    {
        $solicitacao =
            AlmoxarifadoSolicitacaoCompra::with([

                'usuario',

                'itens.material',

                'aprovador',

                'reprovador',

            ])->findOrFail($id);

        return view(
            'almoxarifado.solicitacao_compra.show',
            compact('solicitacao')
        );
    }
}