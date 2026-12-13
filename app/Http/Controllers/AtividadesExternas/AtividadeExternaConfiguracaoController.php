<?php

namespace App\Http\Controllers\AtividadesExternas;

use App\Http\Controllers\Controller;
use App\Models\AtividadesExternas\AtividadeExternaConfiguracao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AtividadeExternaConfiguracaoController extends Controller
{
    /**
     * Reutiliza a permissão ativa já usada pelo administrador de
     * Atividades Externas. O usuário precisa estar autorizado para
     * visualizar e alterar os parâmetros.
     */
    private function autorizar(): void
    {
        $autorizado = DB::table('atividades_externas_permissoes')
            ->where('idusuario', Auth::id())
            ->where('ativo', true)
            ->exists(); 

        abort_unless($autorizado, 403);
    }

    public function index()
    {
        $this->autorizar();

        $configuracao = AtividadeExternaConfiguracao::atual();

        return view(
            'atividades_externas.configuracoes.index',
            compact('configuracao')
        );
    }

    public function update(Request $request)
    {
        $this->autorizar();

        $dados = $request->validate([
            'dias_cadastro_retroativo' => ['required', 'integer', 'min:0', 'max:365'],
            'dias_edicao' => ['required', 'integer', 'min:0', 'max:365'],
            'dias_exclusao' => ['required', 'integer', 'min:0', 'max:365'],
        ], [
            'required' => 'Informe todos os prazos.',
            'integer' => 'Os prazos devem ser números inteiros.',
            'min' => 'O prazo não pode ser negativo.',
            'max' => 'O prazo máximo permitido é de 365 dias.',
        ]);

        $configuracao = AtividadeExternaConfiguracao::atual();
        $configuracao->update($dados);

        return redirect()
            ->route('atividades_externas.configuracoes.index')
            ->with('success', 'Configurações de prazos atualizadas com sucesso.');
    }
}
