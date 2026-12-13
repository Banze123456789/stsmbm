<?php
namespace App\Http\Controllers\Malote\Malotes;

use App\Http\Controllers\Controller;
use App\Models\Malote\ProtocoloEnvio;
use App\Models\Unidade;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class MaloteEnvioController extends Controller
{
    public function index(Request $request): View
    {
        $usuario = $request->user();
        $unidadeId = (int) ($usuario->idunidade ?? 0);

        abort_if(!$unidadeId, 403, 'O usuário não possui uma unidade vinculada.');

        $unidade = Unidade::query()
            ->where('idunidade', $unidadeId)
            ->firstOrFail(['idunidade', 'unidade', 'is_cta']);

        $unidadeEhCta = (bool) $unidade->is_cta;

        $busca = trim((string) $request->query('busca', ''));
        $status = trim((string) $request->query('status', ''));

        $acessoGeral = DB::table('malote_usuarios_acessos')
            ->where('usuario_id', $usuario->getAuthIdentifier())
            ->where('ativo', true)
            ->where('acesso_geral', true)
            ->exists();

        $setoresUsuario = DB::table('malote_cta_setores_usuarios')
            ->where('usuario_id', $usuario->getAuthIdentifier())
            ->pluck('setor_id')
            ->all();

        /*
         * O módulo Malotes trabalha diretamente com os protocolos
         * que possuem lacre. Não utiliza mais uma tabela própria
         * para representar o malote.
         */
        $consultaBase = ProtocoloEnvio::query()
            ->with([
                'unidadeOrigem:idunidade,unidade',
                'unidadeDestino:idunidade,unidade',
                'unidadeRecebimentoAtual:idunidade,unidade',
                'setorCta',
                'profissionalCta',
                'naoConformidades',
            ])
            ->whereNotNull('lacre')
            ->where('lacre', '<>', '');

        if ($unidadeEhCta) {
            $consultaBase->where('unidade_recebimento_atual_id', $unidadeId);
        } else {
            $consultaBase->where('unidade_origem_id', $unidadeId);
        }

        // A fila inicial de Encaminhamentos da CTA não depende de setor.
        // A distribuição por setor ocorre em etapa posterior, sem ocultar
        // protocolos recém-lacrados que ainda não possuem setor_cta_id.
        $consultaBaseComSetor = clone $consultaBase;
        if ($unidadeEhCta && !$acessoGeral && $setoresUsuario) {
            $consultaBaseComSetor->whereIn('setor_cta_id', $setoresUsuario);
        }

        $contar = function (callable $filtro) use ($consultaBase): int {
            $consulta = clone $consultaBase;
            $filtro($consulta);

            return $consulta->count();
        };

        $resumo = [
            'criado' => $contar(function (Builder $query) {
                $query->where('status', 'criado');
            }),

            'enviado' => $contar(function (Builder $query) {
                $query->where('status', 'enviado');
            }),

            'encaminhamentos' => (clone $consultaBase)
                ->where('status', 'encaminhamento')
                ->count(),

            'concluido' => $contar(function (Builder $query) {
                $query->where('status', 'concluido');
            }),

            'nao_conforme' => $contar(function (Builder $query) {
                $query->whereHas('naoConformidades', function (Builder $naoConformidades) {
                    $naoConformidades->whereIn('status', [
                        'aberto',
                        'aguardando_validacao_destino',
                    ]);
                });
            }),
        ];

        // Encaminhamentos e Aguardando recebimento devem exibir todos os
        // protocolos lacrados na CTA, mesmo antes da atribuição de setor.
        $consulta = in_array($status, ['encaminhamentos', 'enviado'], true)
            ? clone $consultaBase
            : clone $consultaBaseComSetor;

        if ($busca !== '') {
            $consulta->where(function (Builder $query) use ($busca) {
                $query->where('numero_protocolo', 'ilike', '%' . $busca . '%')
                    ->orWhere('lacre', 'ilike', '%' . $busca . '%')
                    ->orWhere('observacao', 'ilike', '%' . $busca . '%');
            });
        }

        if ($status === 'encaminhamentos') {
            $consulta->where('status', 'encaminhamento');
        } elseif ($status === 'nao_conforme') {
            $consulta->whereHas('naoConformidades', function (Builder $query) {
                $query->whereIn('status', [
                    'aberto',
                    'aguardando_validacao_destino',
                ]);
            });
        } elseif ($status !== '') {
            $consulta->where('status', $status);
        }

        $protocolos = $consulta
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $exibirCamposCta = $unidadeEhCta;
        $exibirAbaEncaminhamentos = $unidadeEhCta;

        $dataInicio = $request->query('data_inicio', now()->subDays(30)->toDateString());
        $dataFim = $request->query('data_fim', now()->toDateString());

        $historicoCompleto = $request->boolean('historico_completo');
        $filtroOrigem = $request->query('unidade_origem_id');
        $filtroDestino = $request->query('unidade_destino_id');

        $unidadesFiltro = Unidade::query()
            ->orderBy('unidade')
            ->get(['idunidade', 'unidade']);

        return view('malote.index', compact(
            'unidadeEhCta',
            'resumo',
            'busca',
            'status',
            'protocolos',
            'exibirCamposCta',
            'exibirAbaEncaminhamentos',
            'dataInicio',
            'dataFim',
            'historicoCompleto',
            'filtroOrigem',
            'filtroDestino',
            'unidadesFiltro'
        ))->with('modulo', 'malotes');
    }
}
