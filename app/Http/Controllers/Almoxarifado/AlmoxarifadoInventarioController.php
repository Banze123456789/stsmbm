<?php

namespace App\Http\Controllers\Almoxarifado;

use App\Http\Controllers\Controller;
use App\Models\Almoxarifado\AlmoxarifadoInventario;
use App\Services\Almoxarifado\InventarioService;
use Illuminate\Http\Request;

class AlmoxarifadoInventarioController extends Controller
{
    private InventarioService $service;

    public function __construct(
        InventarioService $service
    ) {
        $this->service = $service;
    }

    /**
     * Lista inventários.
     */
    public function index()
    {

        $inventarios = AlmoxarifadoInventario::with([
            'usuario',
        ])
            ->orderByDesc('id')
            ->get();

        return view(
            'almoxarifado.inventarios.index',
            compact(
                'inventarios'
            )
        );

    }

    /**
     * Tela abrir inventário.
     */
    public function create()
    {

        return view(
            'almoxarifado.inventarios.create'
        );

    }

    /**
     * Abrir inventário.
     */
    public function store(Request $request)
    {

        $request->validate([

            'descricao' => [
                'nullable',
                'string',
            ],

        ]);

        $inventario = $this->service->abrir(
            $request->descricao
        );

        return redirect()
            ->route(
                'almoxarifado.inventarios.show',
                $inventario->id
            )
            ->with(
                'success',
                'Inventário aberto com sucesso.'
            );

    }

    /**
     * Exibir itens do inventário.
     */
    public function show($id)
    {

        $inventario = AlmoxarifadoInventario::with([

            'usuario',

            'itens.material',

            'historicos.usuario',

        ])
            ->findOrFail($id);

        return view(
            'almoxarifado.inventarios.show',
            compact(
                'inventario'
            )
        );

    }

    public function salvarContagem(
        Request $request,
        $id
    ) {

        $inventario = AlmoxarifadoInventario::findOrFail(
            $id
        );

        foreach ($request->itens as $itemId => $dados) {

            $item = $inventario->itens()
                ->findOrFail($itemId);

            $this->service->atualizarContagem(

                $item,

                (int) $dados['quantidade_contada'],

                $dados['observacao'] ?? null

            );

        }

        $inventario->update([

            'status' => 'Em contagem',

        ]);

        return redirect()

            ->back()

            ->with(
                'success',
                'Contagem atualizada com sucesso.'
            );

    }

    /**
     * Finaliza inventário.
     */
    public function finalizar($id)
    {

        $inventario = AlmoxarifadoInventario::with([
            'itens',
        ])
            ->findOrFail($id);

        foreach ($inventario->itens as $item) {

            if ($item->quantidade_contada === null) {

                return redirect()
                    ->back()
                    ->with(
                        'error',
                        'Existem itens sem contagem informada.'
                    );

            }

        }

        try {

            $this->service->finalizar(
                $inventario
            );

        } catch (\Exception $e) {

            return redirect()
                ->back()
                ->with(
                    'error',
                    $e->getMessage()
                );

        }

        return redirect()

            ->route(
                'almoxarifado.inventarios.index'
            )

            ->with(
                'success',
                'Inventário finalizado e estoque ajustado com sucesso.'
            );

    }

    public function relatorio(Request $request)
    {

        $inventarios = AlmoxarifadoInventario::with([

            'usuario',

            'itens',

        ])
            ->when($request->status, function ($query) use ($request) {

                $query->where(
                    'status',
                    $request->status
                );

            })
            ->when($request->data_inicio, function ($query) use ($request) {

                $query->whereDate(
                    'created_at',
                    '>=',
                    $request->data_inicio
                );

            })
            ->when($request->data_fim, function ($query) use ($request) {

                $query->whereDate(
                    'created_at',
                    '<=',
                    $request->data_fim
                );

            })
            ->orderByDesc('id')
            ->get();

        return view(
            'almoxarifado.inventarios.relatorio',
            compact(
                'inventarios'
            )
        );

    }
}
