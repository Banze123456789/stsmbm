<?php

namespace App\Http\Controllers\Malote;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CategoriasTiposItensController extends Controller
{
    public function index(Request $request)
    {
        $categorias = DB::table('malote_categorias_itens')
            ->orderBy('nome')
            ->get();

        $consulta = DB::table('malote_tipos_itens as tipo')
            ->leftJoin('malote_categorias_itens as categoria', 'categoria.id', '=', 'tipo.categoria_id')
            ->select(
                'tipo.id',
                'tipo.categoria_id',
                'tipo.descricao',
                'tipo.tipo',
                'tipo.observacao',
                'tipo.ativo',
                'categoria.nome as categoria_nome'
            );

        if ($request->filled('categoria_id')) {
            $consulta->where('tipo.categoria_id', $request->integer('categoria_id'));
        }

        if ($request->filled('tipo')) {
            $consulta->where('tipo.tipo', $request->input('tipo'));
        }

        if ($request->filled('busca')) {
            $busca = trim($request->input('busca'));
            $consulta->where(function ($q) use ($busca) {
                $q->where('tipo.descricao', 'ilike', '%' . $busca . '%')
                    ->orWhere('tipo.observacao', 'ilike', '%' . $busca . '%');
            });
        }

        $tipos = $consulta->orderBy('categoria.nome')
            ->orderBy('tipo.descricao')
            ->paginate(10)
            ->withQueryString();

        return view('malote.itens.categorias-tipos', compact('categorias', 'tipos'));
    }

    public function storeCategoria(Request $request)
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:150', Rule::unique('malote_categorias_itens', 'nome')],
        ], [
            'nome.required' => 'Informe o nome da categoria.',
            'nome.unique' => 'Já existe uma categoria com esse nome.',
        ]);

        DB::table('malote_categorias_itens')->insert([
            'nome' => trim($dados['nome']),
            'ativo' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('malote-itens-cadastro.index')->with('success', 'Categoria cadastrada com sucesso.');
    }

    public function updateCategoria(Request $request, int $id)
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:150', Rule::unique('malote_categorias_itens', 'nome')->ignore($id)],
        ], [
            'nome.required' => 'Informe o nome da categoria.',
            'nome.unique' => 'Já existe outra categoria com esse nome.',
        ]);

        $atualizado = DB::table('malote_categorias_itens')->where('id', $id)->update([
            'nome' => trim($dados['nome']),
            'updated_at' => now(),
        ]);

        abort_unless($atualizado || DB::table('malote_categorias_itens')->where('id', $id)->exists(), 404);

        return redirect()->route('malote-itens-cadastro.index')->with('success', 'Categoria atualizada com sucesso.');
    }

    public function toggleCategoria(int $id)
    {
        $categoria = DB::table('malote_categorias_itens')->where('id', $id)->first();
        abort_unless($categoria, 404);

        DB::table('malote_categorias_itens')->where('id', $id)->update([
            'ativo' => ! (bool) $categoria->ativo,
            'updated_at' => now(),
        ]);

        return redirect()->route('malote-itens-cadastro.index')->with('success', 'Status da categoria atualizado.');
    }

    public function storeTipo(Request $request)
    {
        $dados = $request->validate([
            'categoria_id' => ['required', 'integer', Rule::exists('malote_categorias_itens', 'id')],
            'descricao' => ['required', 'string', 'max:255'],
            'tipo' => ['required', Rule::in(['Malote', 'Protocolo'])],
            'observacao' => ['nullable', 'string', 'max:2000'],
        ], [
            'categoria_id.required' => 'Selecione uma categoria.',
            'categoria_id.exists' => 'A categoria selecionada não existe.',
            'descricao.required' => 'Informe a descrição do item.',
            'tipo.required' => 'Selecione o tipo do item.',
        ]);

        DB::table('malote_tipos_itens')->insert([
            'categoria_id' => $dados['categoria_id'],
            'descricao' => trim($dados['descricao']),
            'tipo' => $dados['tipo'],
            'observacao' => $dados['observacao'] ?? null,
            'ativo' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('malote-itens-cadastro.index', ['categoria_id' => $dados['categoria_id']])
            ->with('success', 'Tipo de item cadastrado com sucesso.');
    }

    public function updateTipo(Request $request, int $id)
    {
        $dados = $request->validate([
            'categoria_id' => ['required', 'integer', Rule::exists('malote_categorias_itens', 'id')],
            'descricao' => ['required', 'string', 'max:255'],
            'tipo' => ['required', Rule::in(['Malote', 'Protocolo'])],
            'observacao' => ['nullable', 'string', 'max:2000'],
        ]);

        $atualizado = DB::table('malote_tipos_itens')->where('id', $id)->update([
            'categoria_id' => $dados['categoria_id'],
            'descricao' => trim($dados['descricao']),
            'tipo' => $dados['tipo'],
            'observacao' => $dados['observacao'] ?? null,
            'updated_at' => now(),
        ]);

        abort_unless($atualizado || DB::table('malote_tipos_itens')->where('id', $id)->exists(), 404);

        return redirect()->route('malote-itens-cadastro.index', ['categoria_id' => $dados['categoria_id']])
            ->with('success', 'Tipo de item atualizado com sucesso.');
    }

    public function toggleTipo(int $id)
    {
        $item = DB::table('malote_tipos_itens')->where('id', $id)->first();
        abort_unless($item, 404);

        DB::table('malote_tipos_itens')->where('id', $id)->update([
            'ativo' => ! (bool) $item->ativo,
            'updated_at' => now(),
        ]);

        return redirect()->route('malote-itens-cadastro.index', ['categoria_id' => $item->categoria_id])
            ->with('success', 'Status do tipo de item atualizado.');
    }
}
