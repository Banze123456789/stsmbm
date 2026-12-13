<?php
namespace App\Http\Controllers\Malote\Protocolos;
use App\Http\Controllers\Controller;
use App\Models\Malote\ProtocoloEnvio;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;

class GestaoProtocolosMalotesController extends Controller
{
    /**
     * Tela principal de Gestão de Protocolos e Malotes.
     *
     * Nesta primeira etapa, a listagem trabalha somente
     * com os protocolos. O módulo de malotes será integrado
     * posteriormente, mantendo seus Controllers separados.
     */
    public function index(Request $request)
    {
        $usuario = auth()->user();

        $unidadeId = $usuario->idunidade ?? null;

        $consultaBase = ProtocoloEnvio::query()
            ->with([
                'unidadeOrigem',
                'unidadeDestino',
                'setorCta',
                'criador',
                'naoConformidades',
            ]);

        /*
         * Restringe os protocolos à unidade ativa do usuário.
         * A CTA também poderá visualizar ocorrências em que
         * seja responsável pela validação.
         */
        if ($unidadeId) {
            $consultaBase->where(function (Builder $query) use ($unidadeId) {
                $query->where('unidade_origem_id', $unidadeId)
                    ->orWhere('unidade_destino_id', $unidadeId)
                    ->orWhereHas('naoConformidades', function (Builder $naoConformidade) use ($unidadeId) {
                        $naoConformidade->where(function (Builder $filtro) use ($unidadeId) {
                            $filtro->where('unidade_responsavel_id', $unidadeId)
                                ->orWhere('unidade_validacao_id', $unidadeId);
                        });
                    });
            });
        }

        /*
         * Indicadores
         */
        $totalProtocolos = (clone $consultaBase)->count();

        // Pendentes de envio: protocolos criados pela unidade de origem.
        $pendentesEnvio = (clone $consultaBase)
            ->where('unidade_origem_id', $unidadeId)
            ->where('status', 'criado')
            ->count();

        // Aguardando recebimento: somente protocolos enviados PARA a unidade ativa.
        // A unidade que criou/enviou o protocolo não deve receber essa pendência.
        $aguardandoRecebimento = (clone $consultaBase)
            ->where('unidade_destino_id', $unidadeId)
            ->where('status', 'enviado')
            ->count();

        // Enviados: protocolos que saíram da unidade ativa e estão em trânsito.
        $enviados = (clone $consultaBase)
            ->where('unidade_origem_id', $unidadeId)
            ->where('status', 'enviado')
            ->count();

        // Encaminhamentos/recebidos: protocolos recebidos pela unidade de destino.
        $encaminhamentos = (clone $consultaBase)
            ->where('unidade_destino_id', $unidadeId)
            ->where('status', 'recebido')
            ->count();

        $concluidos = (clone $consultaBase)
            ->where('status', 'concluido')
            ->count();

        $naoConformidades = (clone $consultaBase)
            ->whereHas('naoConformidades', function (Builder $query) {
                $query->whereIn('status', [
                    'aberto',
                    'aguardando_validacao_destino',
                ]);
            })
            ->count();

        /*
         * Período da aba Enviados.
         * Por padrão, mostra os envios dos últimos 30 dias.
         * O usuário pode informar outra data inicial e final.
         */
        $dataInicio = $request->query('data_inicio');
        $dataFim = $request->query('data_fim');

        if (in_array(($request->query('aba') ?? ''), ['enviados', 'concluidos'], true)) {
            $request->validate([
                'data_inicio' => ['nullable', 'date'],
                'data_fim' => ['nullable', 'date', 'after_or_equal:data_inicio'],
            ]);

            $dataInicio = $dataInicio ?: now()->subDays(30)->toDateString();
            $dataFim = $dataFim ?: now()->toDateString();
        }

        /*
         * Pesquisa
         */
        $consulta = clone $consultaBase;

        if ($request->filled('pesquisa')) {
            $termo = trim($request->pesquisa);

            $consulta->where(function (Builder $query) use ($termo) {
                $query->where('numero_protocolo', 'ilike', "%{$termo}%")
                    ->orWhere('observacao', 'ilike', "%{$termo}%")
                    ->orWhere('lacre', 'ilike', "%{$termo}%");
            });
        }

        /*
         * Filtro por situação
         */
        if ($request->filled('situacao')) {
            if ($request->situacao === 'nao_conformidade') {
                $consulta->whereHas('naoConformidades', function (Builder $query) {
                    $query->whereIn('status', [
                        'aberto',
                        'aguardando_validacao_destino',
                    ]);
                });
            } else {
                $consulta->where('status', $request->situacao);

                if ($request->situacao === 'enviado') {
                    $consulta->where('unidade_destino_id', $unidadeId);
                } elseif ($request->situacao === 'criado') {
                    $consulta->where('unidade_origem_id', $unidadeId);
                }
            }
        }

        /*
         * Filtro pelas abas
         */
        if ($request->filled('aba')) {
            switch ($request->aba) {
                case 'pendentes':
                    $consulta->where('unidade_origem_id', $unidadeId)
                        ->where('status', 'criado');
                    break;

                case 'recebimento':
                    $consulta->where('unidade_destino_id', $unidadeId)
                        ->where('status', 'enviado');
                    break;

                case 'enviados':
                    $consulta->where('unidade_origem_id', $unidadeId)
                        ->where('status', 'enviado');

                    if ($dataInicio) {
                        $consulta->whereDate('data_envio', '>=', $dataInicio);
                    }

                    if ($dataFim) {
                        $consulta->whereDate('data_envio', '<=', $dataFim);
                    }
                    break;

                case 'concluidos':
                    $consulta->where('unidade_destino_id', $unidadeId)
                        ->where('status', 'concluido');

                    if ($dataInicio) {
                        $consulta->whereDate('data_conclusao', '>=', $dataInicio);
                    }

                    if ($dataFim) {
                        $consulta->whereDate('data_conclusao', '<=', $dataFim);
                    }
                    break;

                case 'nao_conformidades':
                    $consulta->whereHas('naoConformidades', function (Builder $query) {
                        $query->whereIn('status', [
                            'aberto',
                            'aguardando_validacao_destino',
                        ]);
                    });
                    break;
            }
        }

        $protocolos = $consulta
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('malote.index', compact(
            'protocolos',
            'totalProtocolos',
            'pendentesEnvio',
            'aguardandoRecebimento',
            'enviados',
            'dataInicio',
            'dataFim',
            'encaminhamentos',
            'concluidos',
            'naoConformidades'
        ));
    }
}
