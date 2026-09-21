<?php

namespace App\Http\Controllers\Almoxarifado;

use App\Http\Controllers\Controller;
use App\Models\Almoxarifado\AlmoxarifadoFornecedor;
use App\Models\Almoxarifado\AlmoxarifadoLote;
use App\Models\Almoxarifado\AlmoxarifadoMaterial;
use App\Services\Almoxarifado\LoteService;
use Illuminate\Http\Request;

class AlmoxarifadoLoteController extends Controller
{
    protected $service;

    public function __construct(LoteService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $pesquisa = $request->pesquisa;

        $lotes = AlmoxarifadoLote::with([
            'material',
            'fornecedor',
        ])
            ->when($pesquisa, function ($query) use ($pesquisa) {

                $query->whereHas('material', function ($q) use ($pesquisa) {

                    $q->where('nome', 'ILIKE', "%{$pesquisa}%");

                });

            })
            ->orderByDesc('id')
            ->get();

        return view(
            'almoxarifado.lotes.index',
            compact('lotes', 'pesquisa')
        );
    }

    public function create()
    {
        $materiais = AlmoxarifadoMaterial::ativos()
            ->orderBy('nome')
            ->get();

        $fornecedores = AlmoxarifadoFornecedor::ativos()
            ->orderBy('razao_social')
            ->get();

        return view(
            'almoxarifado.lotes.create',
            compact('materiais', 'fornecedores')
        );
    }

    public function store(Request $request)
    {
        $request->validate([

            'material_id' => 'required|exists:almoxarifado_materiais,id',

            'fornecedor_id' => 'nullable|exists:almoxarifado_fornecedores,id',

            'nota_fiscal' => 'nullable|max:50',

            'pedido_compra' => 'nullable|max:50',

            'data_entrada' => 'required|date',

            'quantidade' => 'required|integer|min:1',

            'valor_unitario' => 'nullable|numeric|min:0',

            'observacao' => 'nullable|max:1000',

        ]);

        $this->service->salvar($request->all());

        return redirect()
            ->route('almoxarifado.lotes.index')
            ->with('success', 'Lote cadastrado com sucesso.');
    }

    public function edit($id)
    {
        $lote = AlmoxarifadoLote::findOrFail($id);

        $materiais = AlmoxarifadoMaterial::ativos()
            ->orderBy('nome')
            ->get();

        $fornecedores = AlmoxarifadoFornecedor::ativos()
            ->orderBy('razao_social')
            ->get();

        return view(
            'almoxarifado.lotes.edit',
            compact(
                'lote',
                'materiais',
                'fornecedores'
            )
        );
    }

    public function update(Request $request, $id)
    {
        $request->validate([

            'material_id' => 'required|exists:almoxarifado_materiais,id',

            'fornecedor_id' => 'nullable|exists:almoxarifado_fornecedores,id',

            'nota_fiscal' => 'nullable|max:50',

            'pedido_compra' => 'nullable|max:50',

            'data_entrada' => 'required|date',

            'quantidade' => 'required|integer|min:1',

            'valor_unitario' => 'nullable|numeric|min:0',

            'observacao' => 'nullable|max:1000',

        ]);

        $lote = AlmoxarifadoLote::findOrFail($id);

        $this->service->atualizar($lote, $request->all());

        return redirect()
            ->route('almoxarifado.lotes.index')
            ->with('success', 'Lote atualizado com sucesso.');
    }

    public function destroy($id)
    {
        try {

            $lote = AlmoxarifadoLote::findOrFail($id);

            $this->service->excluir($lote);

            return redirect()
                ->route('almoxarifado.lotes.index')
                ->with('success', 'Lote excluído com sucesso.');

        } catch (\Exception $e) {

            return redirect()
                ->route('almoxarifado.lotes.index')
                ->with('error', $e->getMessage());

        }
    }
}
