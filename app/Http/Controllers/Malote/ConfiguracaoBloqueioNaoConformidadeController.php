<?php

namespace App\Http\Controllers\Malote;

use App\Http\Controllers\Controller;
use App\Models\Malote\ConfiguracaoBloqueioNaoConformidade;
use App\Models\Unidade;
use App\Services\Malote\BloqueioUnidadeNaoConformidadeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ConfiguracaoBloqueioNaoConformidadeController extends Controller
{
    private function garantirAcessoCta(Request $request): void
    {
        $usuario = $request->user();
        $unidadeId = (int) $request->session()->get('idunidade', $usuario->idunidade ?? 0);

        $ehCta = Unidade::query()
            ->where('idunidade', $unidadeId)
            ->where('is_cta', true)
            ->exists();

        abort_unless($ehCta, 403, 'Somente o CTA/Núcleo pode configurar o bloqueio por não conformidade.');
    }

    public function index(Request $request, BloqueioUnidadeNaoConformidadeService $bloqueioService): View
    {
        $this->garantirAcessoCta($request);

        $configuracao = ConfiguracaoBloqueioNaoConformidade::query()
            ->firstOrCreate(['id' => 1], [
                'ativo' => false,
                'prazo_dias' => 5,
                'tipo_contagem' => 'uteis',
            ]);

        $unidadesBloqueadas = $bloqueioService->unidadesBloqueadas();

        return view('malote.setores.bloqueio-nao-conformidades', compact(
            'configuracao',
            'unidadesBloqueadas'
        ));
    }

    public function update(Request $request): RedirectResponse
    {
        $this->garantirAcessoCta($request);

        $dados = $request->validate([
            'ativo' => ['nullable', 'boolean'],
            'prazo_dias' => ['required', 'integer', 'min:1', 'max:365'],
            'tipo_contagem' => ['required', 'in:corridos,uteis'],
        ], [
            'prazo_dias.required' => 'Informe o prazo máximo em dias.',
            'prazo_dias.integer' => 'O prazo deve ser informado em dias inteiros.',
            'prazo_dias.min' => 'O prazo mínimo é de 1 dia.',
            'prazo_dias.max' => 'O prazo máximo permitido é de 365 dias.',
            'tipo_contagem.required' => 'Selecione o tipo de contagem do prazo.',
            'tipo_contagem.in' => 'O tipo de contagem selecionado é inválido.',
        ]);

        $configuracao = ConfiguracaoBloqueioNaoConformidade::query()
            ->firstOrCreate(['id' => 1], [
                'ativo' => false,
                'prazo_dias' => 5,
                'tipo_contagem' => 'uteis',
            ]);

        $configuracao->update([
            'ativo' => $request->boolean('ativo'),
            'prazo_dias' => (int) $dados['prazo_dias'],
            'tipo_contagem' => $dados['tipo_contagem'],
        ]);

        return redirect()
            ->route('malote-setores.bloqueio-nao-conformidades.index')
            ->with('success', 'Regra de bloqueio por não conformidade atualizada com sucesso.');
    }
}
