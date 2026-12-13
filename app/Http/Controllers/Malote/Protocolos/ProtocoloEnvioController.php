<?php

namespace App\Http\Controllers\Malote\Protocolos;

use App\Http\Controllers\Controller;
use App\Models\Malote\CtaSetorRecebimento;
use App\Models\Malote\ProtocoloTransporteFisico;
use App\Models\Malote\MaloteCategoriaItem;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Malote\MaloteTipoItem;
use App\Models\Malote\ProtocoloEnvio;
use App\Models\Malote\ProtocoloEnvioMovimentacao;
use App\Models\Malote\ProtocoloEnvioItem;
use App\Models\Malote\ProtocoloEnvioNaoConformidade;
use App\Models\Unidade;
use App\Models\User;
use App\Services\Malote\BloqueioUnidadeNaoConformidadeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProtocoloEnvioController extends Controller
{
    public function index(Request $request): View
    {
        $busca = trim((string) $request->query('busca', ''));
        $status = trim((string) $request->query('status', ''));

        $historicoCompleto = $request->boolean('historico_completo');
        $dataInicio = trim((string) $request->query('data_inicio', ''));
        $dataFim = trim((string) $request->query('data_fim', ''));
        $filtroOrigem = $request->query('unidade_origem_id');
        $filtroDestino = $request->query('unidade_destino_id');

        if ($status === 'concluido' && $historicoCompleto) {
            $dataInicio = '';
            $dataFim = '';
        } elseif (in_array($status, ['concluido', 'enviados'], true)) {
            $dataInicio = $dataInicio !== '' ? $dataInicio : now()->subDays(30)->toDateString();
            $dataFim = $dataFim !== '' ? $dataFim : now()->toDateString();
        }

        $unidadesFiltro = Unidade::query()
            ->orderBy('unidade')
            ->get(['idunidade', 'unidade']);
            
            
        $unidadeAtivaId = (int) $request->session()->get('idunidade', $request->user()->idunidade);



        $unidadeAtiva = Unidade::query()
            ->where('idunidade', $unidadeAtivaId)
            ->first(['idunidade', 'unidade', 'is_cta']);

        // Encaminhamentos é uma fila exclusiva da CTA.
        // A listagem comum de Protocolos permanece independente desta consulta.
        $unidadeEhCta = (bool) ($unidadeAtiva->is_cta ?? false);
        $usuarioAtivoId = (int) $request->user()->getAuthIdentifier();
        $exibirCamposCta = false;
        $acessoGeralCta = $unidadeEhCta && DB::table('malote_usuarios_acessos')
            ->where('usuario_id', $usuarioAtivoId)
            ->where('ativo', true)
            ->where('acesso_geral', true)
            ->exists();

        // As abas Encaminhamentos e Pendentes de envio seguem a mesma regra na CTA.
        // Nas demais unidades, Pendentes de envio permanece visível como antes.
        $exibirAbaEncaminhamentos = $unidadeEhCta && $acessoGeralCta;
        $exibirAbaPendentesEnvio = !$unidadeEhCta || $acessoGeralCta;

        $consultaBase = ProtocoloEnvio::query()
            ->where(function ($query) use ($unidadeAtivaId) {
                $query->where('unidade_origem_id', $unidadeAtivaId)
                    ->orWhere('unidade_destino_id', $unidadeAtivaId);
            });

        // Exibe ocorrências pendentes quando a unidade ativa participa do fluxo:
        // como responsável, como validadora ou como origem/destino do protocolo.
        // A última condição cobre registros históricos em que os papéis da ocorrência
        // não foram preenchidos corretamente, sem incluir ocorrências encerradas.
        $statusNaoConformidadeVisivel = [
            'aberto',
            'devolvido_origem',
            'aguardando_validacao_destino',
        ];

        // A mesma regra de responsabilidade alimenta contador e listagem.
        $consultaNaoConformidades = fn () =>
            $this->consultaNaoConformidadesDaUnidade(
                $unidadeAtivaId,
                $statusNaoConformidadeVisivel,
                $unidadeEhCta,
                $usuarioAtivoId,
                $acessoGeralCta
            );

        $dataInicioResumo = $status === 'concluido'
            ? $dataInicio
            : now()->subDays(30)->toDateString();
        $dataFimResumo = $status === 'concluido'
            ? $dataFim
            : now()->toDateString();

        $consultaConcluidos = (clone $consultaBase)->where('status', 'concluido');

        if ($dataInicioResumo !== '') {
            $consultaConcluidos->whereRaw(
                'COALESCE(data_conclusao, updated_at, created_at)::date >= ?',
                [$dataInicioResumo]
            );
        }

        if ($dataFimResumo !== '') {
            $consultaConcluidos->whereRaw(
                'COALESCE(data_conclusao, updated_at, created_at)::date <= ?',
                [$dataFimResumo]
            );
        }

        if (!empty($filtroOrigem)) {
            $consultaConcluidos->where('unidade_origem_id', $filtroOrigem);
        }

        if (!empty($filtroDestino)) {
            $consultaConcluidos->where('unidade_destino_id', $filtroDestino);
        }


        // Consulta isolada da fila de encaminhamentos da CTA.
        // O destino final não identifica a CTA; a unidade de recebimento atual, sim.
        // Enquanto a não conformidade estiver aberta na origem, o protocolo fica
        // fora da fila. Após a resposta, a ocorrência passa para validação da CTA
        // e o protocolo volta a aparecer sem encerrar seu histórico.
        $consultaEncaminhamentos = ProtocoloEnvio::query()
            ->whereNotNull('lacre')
            ->where('lacre', '<>', '')
            ->whereIn('status', ['enviado', 'encaminhamento']);

        if ($unidadeEhCta && $acessoGeralCta) {
            $consultaEncaminhamentos->where('unidade_recebimento_atual_id', $unidadeAtivaId)
                // Protocolos destinados diretamente a CTA ficam em Aguardando recebimento.
                // Encaminhamentos mostra somente protocolos destinados a outras unidades.
                ->where('unidade_destino_id', '<>', $unidadeAtivaId)
                ->whereDoesntHave('naoConformidades', function ($nc) {
                    $nc->where('status', 'aberto')
                        ->whereNotNull('unidade_responsavel_id');
                });
        } else {
            // Impede que unidades de origem/destino consultem a fila interna da CTA.
            $consultaEncaminhamentos->whereRaw('1 = 0');
        }

        // Consulta somente de leitura para a aba Pendentes de envio.
        // Na CTA, reproduz a fila de destinos: todos os protocolos liberados
        // pela conferência, independentemente da unidade de destino.
        // Nas demais unidades, reproduz a tela de criação de malote:
        // protocolos próprios, ainda criados e sem lacre.
        $consultaPendentesEnvio = ProtocoloEnvio::query();

        if ($unidadeEhCta) {
            $consultaPendentesEnvio->where('status', 'aguardando_malote');

            // Na CTA, usuários sem acesso geral visualizam somente os protocolos
            // dos setores aos quais estão vinculados. O acesso geral mantém a fila completa.
            if (!$acessoGeralCta) {
                $consultaPendentesEnvio->whereIn(
                    'setor_cta_id',
                    DB::table('malote_cta_setores_usuarios')
                        ->select('setor_id')
                        ->where('usuario_id', $usuarioAtivoId)
                );
            }
        } else {
            $consultaPendentesEnvio
                ->where('unidade_origem_id', $unidadeAtivaId)
                ->where('status', 'criado')
                ->whereNull('lacre');
        }

        // Consulta somente de leitura para a aba Enviados.
        // Exibe todos os protocolos que já foram enviados pela unidade de origem,
        // independentemente da situação atual no destino.
        $consultaEnviados = ProtocoloEnvio::query()
            ->where('unidade_origem_id', $unidadeAtivaId)
            ->whereNotNull('data_envio');

        // Consulta compartilhada entre contador e listagem de Aguardando recebimento.
        // Na CTA, inclui protocolos destinados diretamente a ela cuja ocorrência
        // aberta foi registrada pela origem e aguarda validação da própria CTA.
        $consultaAguardandoRecebimento = ProtocoloEnvio::query()
            ->where('unidade_destino_id', $unidadeAtivaId)
            ->when($unidadeEhCta && !$acessoGeralCta, function (Builder $query) use ($usuarioAtivoId) {
                $query->whereIn('setor_cta_id', DB::table('malote_cta_setores_usuarios')
                    ->select('setor_id')
                    ->where('usuario_id', $usuarioAtivoId));
            })
            ->where(function (Builder $query) use ($unidadeEhCta, $unidadeAtivaId) {
                $query->where(function (Builder $normal) {
                    $normal->where('status', 'enviado')
                        ->whereDoesntHave('naoConformidades', function (Builder $nc) {
                            $nc->whereIn('status', ['aberto', 'devolvido_origem']);
                        });
                });

                if ($unidadeEhCta) {
                    // Exclusão lógica respondida pela origem: a ocorrência permanece
                    // aberta para decisão da CTA. O destino final já é a CTA pelo filtro
                    // externo; não exigir unidade_recebimento_atual_id, pois esse campo
                    // pode estar vazio em protocolos enviados diretamente à CTA.
                    $query->orWhere(function (Builder $retornoCta) use ($unidadeAtivaId) {
                        $retornoCta->where('status', 'nao_conforme')
                            ->whereHas('naoConformidades', function (Builder $nc) use ($unidadeAtivaId) {
                                $nc->where('status', 'aberto')
                                    ->where('unidade_validacao_id', $unidadeAtivaId)
                                    ->where('unidade_responsavel_id', $unidadeAtivaId)
                                    ->whereNotNull('resposta')
                                    ->where('resposta', '<>', '')
                                    ->whereNotNull('item_snapshot');
                            });
                    });
                }
            });

        $resumo = [
            'criado' => (clone $consultaPendentesEnvio)->count(),
            'enviado' => (clone $consultaAguardandoRecebimento)->count(),
            'encaminhamentos' => (clone $consultaEncaminhamentos)->count(),
            'enviados' => (clone $consultaEnviados)
                ->whereDate('data_envio', '>=', $status === 'enviados' ? $dataInicio : now()->subDays(30)->toDateString())
                ->whereDate('data_envio', '<=', $status === 'enviados' ? $dataFim : now()->toDateString())
                ->count(),
            'recebido' => ProtocoloEnvio::query()
                ->where('unidade_destino_id', $unidadeAtivaId)
                ->where('status', 'recebido')
                ->count(),
            'concluido' => (clone $consultaConcluidos)->count(),
            'cancelado' => (clone $consultaBase)->where('status', 'cancelado')->count(),
            'nao_conforme' => $consultaNaoConformidades()->count(),
            'total' => (clone $consultaBase)->count(),
        ];

        // Mantém a variável esperada pela view compartilhada sem consultar
        // a estrutura antiga de malotes, que não existe mais.
        $malotesEncaminhamento = new LengthAwarePaginator(
            collect(),
            0,
            25,
            LengthAwarePaginator::resolveCurrentPage(),
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        $protocolos = ProtocoloEnvio::query()
            ->with([
                'unidadeOrigem',
                'unidadeDestino',
                'setorCta',
                'profissionalCta',
                'naoConformidades',
                // O histórico identifica respostas da origem após não conformidade.
                'movimentacoes',
            ])
            ->where(function ($query) use ($unidadeAtivaId, $status, $statusNaoConformidadeVisivel, $unidadeEhCta, $usuarioAtivoId, $acessoGeralCta, $consultaEncaminhamentos, $consultaPendentesEnvio, $consultaAguardandoRecebimento, $consultaEnviados) {
                if ($status === 'nao_conforme') {
                    // Reutiliza a consulta única de responsabilidade usada no contador.
                    $query->whereIn(
                        'id',
                        $this->consultaNaoConformidadesDaUnidade(
                            $unidadeAtivaId,
                            $statusNaoConformidadeVisivel,
                            $unidadeEhCta,
                            $usuarioAtivoId,
                            $acessoGeralCta
                        )->select('malote_protocolos.id')
                    );
                } elseif ($status === 'criado') {
                    // A aba é informativa: consulta a fila correspondente à unidade,
                    // sem executar envio, montagem de malote ou qualquer gravação.
                    $query->whereIn('id', (clone $consultaPendentesEnvio)->select('id'));
                } elseif ($status === 'enviado') {
                    $query->whereIn('id', (clone $consultaAguardandoRecebimento)->select('id'));
                } elseif ($status === 'enviados') {
                    $query->whereIn('id', (clone $consultaEnviados)->select('id'));
                } elseif ($status === 'encaminhamentos') {
                    // Reutiliza exatamente a consulta isolada da fila CTA no resumo,
                    // evitando divergência entre o contador e os registros exibidos.
                    $query->whereIn('id', (clone $consultaEncaminhamentos)->select('id'));
                } elseif ($status === 'recebido') {
                    $query->where('unidade_destino_id', $unidadeAtivaId)
                        ->where('status', 'recebido');
                } elseif ($status === 'concluido') {
                    $query->where(function ($unidades) use ($unidadeAtivaId) {
                        $unidades->where('unidade_origem_id', $unidadeAtivaId)
                            ->orWhere('unidade_destino_id', $unidadeAtivaId);
                    })->where('status', 'concluido');
                } elseif ($status === 'cancelado') {
                    $query->where(function ($unidades) use ($unidadeAtivaId) {
                        $unidades->where('unidade_origem_id', $unidadeAtivaId)
                            ->orWhere('unidade_destino_id', $unidadeAtivaId);
                    })->where('status', 'cancelado');
                } else {
                    $query->whereRaw('1 = 0');
                }
            })
            ->when($busca !== '', function ($query) use ($busca) {
                $query->where(function ($subquery) use ($busca) {
                    $subquery->where('numero_protocolo', 'ilike', '%' . $busca . '%')
                        ->orWhere('observacao', 'ilike', '%' . $busca . '%')
                        ->orWhere('lacre', 'ilike', '%' . $busca . '%');
                });
            })
            ->when($status === 'concluido' && $dataInicio !== '', function ($query) use ($dataInicio) {
                $query->whereRaw('COALESCE(data_conclusao, updated_at, created_at)::date >= ?', [$dataInicio]);
            })
            ->when($status === 'concluido' && $dataFim !== '', function ($query) use ($dataFim) {
                $query->whereRaw('COALESCE(data_conclusao, updated_at, created_at)::date <= ?', [$dataFim]);
            })
            ->when($status === 'enviados' && $dataInicio !== '', function ($query) use ($dataInicio) {
                $query->whereDate('data_envio', '>=', $dataInicio);
            })
            ->when($status === 'enviados' && $dataFim !== '', function ($query) use ($dataFim) {
                $query->whereDate('data_envio', '<=', $dataFim);
            })
            ->when($status === 'concluido' && !empty($filtroOrigem), function ($query) use ($filtroOrigem) {
                $query->where('unidade_origem_id', $filtroOrigem);
            })
            ->when($status === 'concluido' && !empty($filtroDestino), function ($query) use ($filtroDestino) {
                $query->where('unidade_destino_id', $filtroDestino);
            })
            ->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        // Consulta somente de leitura do transporte físico.
        // Na aba Aguardando recebimento, todas as unidades visualizam
        // quem retirou o protocolo e, quando entregue, quem confirmou o recebimento.
        // Esta consulta não altera o status eletrônico nem as não conformidades.
        $transportesFisicos = collect();
        $retiradasCta = collect();

        if ($status === 'enviado' && $protocolos->getCollection()->isNotEmpty()) {
            $idsProtocolosPagina = $protocolos->getCollection()->pluck('id');

            $transportesFisicos = ProtocoloTransporteFisico::query()
                ->whereIn('protocolo_id', $idsProtocolosPagina)
                ->whereIn('status', ['em_transporte', 'entregue'])
                ->orderByDesc('id')
                ->get()
                ->unique('protocolo_id')
                ->keyBy('protocolo_id');

            // Consulta independente da retirada confirmada pelo responsável na CTA.
            // Não altera status, recebimento eletrônico ou histórico de não conformidade.
            $retiradasCta = DB::table('malote_protocolo_retiradas')
                ->whereIn('protocolo_id', $idsProtocolosPagina)
                ->orderByDesc('id')
                ->get()
                ->unique('protocolo_id')
                ->keyBy('protocolo_id');
        }

        // /malote e /malote-protocolos compartilham a listagem de Protocolos.
        // As ocorrências continuam sendo consultadas pela relação naoConformidades
        // da tabela malote_protocolo_nao_conformidades.
        $malotesNaoConformidades = null;
        $isTelaMalote = false;

        return view(
            'malote.index',
            compact(
                'protocolos',
                'malotesNaoConformidades',
                'isTelaMalote',
                'malotesEncaminhamento',
                'exibirAbaEncaminhamentos',
                'exibirAbaPendentesEnvio',
                'busca',
                'status',
                'resumo',
                'exibirCamposCta',
                'historicoCompleto',
                'dataInicio',
                'dataFim',
                'filtroOrigem',
                'filtroDestino',
                'unidadesFiltro',
                'transportesFisicos',
                'retiradasCta'
            )
        );
    } 

    public function create(Request $request): View
    {
        $usuario = $request->user();
        $unidadeOrigemId = (int) $request->session()->get('idunidade', $usuario->idunidade);

        // $unidades = Unidade::query()
        //     ->whereRaw("LOWER(TRIM(os)) = ?", ['cejam'])
        //     ->whereRaw("UPPER(TRIM(unidade)) <> ?", ['SEDE'])
        //     ->where('idunidade', '!=', $unidadeOrigemId)
        //     ->orderBy('unidade')
        //     ->get(['idunidade', 'unidade']);
        $unidades = Unidade::query()
            ->whereRaw("LOWER(TRIM(os)) = ?", ['cejam'])
            ->whereRaw("UPPER(TRIM(unidade)) <> ?", ['SEDE']) 
            ->where(function ($query) {
                $query->where('apagado', false)
                    ->orWhereNull('apagado');
            })
    ->where('idunidade', '!=', $unidadeOrigemId)
    ->orderBy('unidade')
    ->get(['idunidade', 'unidade']);

        $unidadeOrigem = $unidadeOrigemId
            ? Unidade::query()
                ->where('idunidade', $unidadeOrigemId)
                ->first(['idunidade', 'unidade'])
            : null;

        $setores = CtaSetorRecebimento::query()
            ->with(['usuarios:id,nome,email'])
            ->where('ativo', true)
            ->orderBy('nome')
            ->get(['id', 'nome']);

        $setoresParaPesquisa = $setores->map(function ($setor) {
            return [
                'id' => $setor->id,
                'nome' => $setor->nome,
                'usuarios' => $setor->usuarios->map(function ($usuario) {
                    return [
                        'id' => $usuario->id,
                        'nome' => $usuario->nome,
                    ];
                })->values(),
            ];
        })->values();

        $categoriasItens = MaloteCategoriaItem::query()
            ->where('ativo', true)
            ->whereHas('itens', function ($query) {
                $query->where('ativo', true)
                    ->where('tipo', 'Protocolo');
            })
            ->with(['itens' => function ($query) {
                $query->where('ativo', true)
                    ->where('tipo', 'Protocolo')
                    ->orderBy('descricao')
                    ->select('id', 'categoria_id', 'descricao', 'observacao');
            }])
            ->orderBy('nome')
            ->get(['id', 'nome'])
            ->map(function ($categoria) {
                return [
                    'id' => $categoria->id,
                    'nome' => $categoria->nome,
                    'itens' => $categoria->itens->map(function ($item) {
                        return [
                            'id' => $item->id,
                            'descricao' => $item->descricao,
                            'observacao' => $item->observacao,
                        ];
                    })->values(),
                ];
            })->values();

        return view(
            'malote.protocolos.create',
            compact('unidades', 'setores', 'setoresParaPesquisa', 'unidadeOrigem', 'categoriasItens')
        );
    }

    public function store(Request $request): RedirectResponse
    {
        $usuario = $request->user();
        $unidadeOrigemId = (int) $request->session()->get('idunidade', $usuario->idunidade);

        if (
            !$unidadeOrigemId ||
            !Unidade::query()
                ->where('idunidade', $unidadeOrigemId)
                ->exists()
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'unidade_origem_id' =>
                        'O usuário logado não possui uma unidade válida vinculada ao cadastro.',
                ]);
        }

        $dados = $request->validate([
            'acao' => [
                'nullable',
                'string',
                Rule::in(['salvar', 'salvar_enviar']),
            ],
            'unidade_destino_id' => [
                'required',
                'integer',
                Rule::notIn([$unidadeOrigemId]),
                Rule::exists('unidades', 'idunidade')
                    ->where(
                        fn ($query) => $query->whereRaw(
                            "LOWER(TRIM(os)) = ?",
                            ['cejam']
                        )
                    ),
            ],
            'setor_cta_id' => [
                'nullable',
                'integer',
                'exists:malote_cta_setores_recebimento,id',
            ],
            'profissional_cta_id' => [
                'nullable',
                'integer',
                Rule::exists('usuarios', 'id'),
            ],
            'aos_cuidados_de' => ['nullable', 'string', 'max:255'],
            'observacao' => ['nullable', 'string', 'max:5000'],
            'itens' => ['required', 'array', 'min:1'],
            'itens.*.categoria_id' => ['required', 'string'],
            'itens.*.categoria_outros' => ['nullable', 'string', 'max:150'],
            'itens.*.tipo_item_id' => ['required', 'string'],
            'itens.*.item_outros' => ['nullable', 'string', 'max:255'],
            'itens.*.descricao' => ['required', 'string', 'max:2000'],
            'itens.*.observacao_catalogo' => ['nullable', 'string', 'max:5000'],
        ], [
            'unidade_destino_id.required' =>
                'Selecione a unidade de destino.',
            'unidade_destino_id.not_in' =>
                'A unidade de destino deve ser diferente da origem.',
            'unidade_destino_id.exists' =>
                'Selecione uma unidade de destino vinculada à OS CEJAM.',
            'itens.required' =>
                'Informe ao menos um item no protocolo.',
            'itens.min' =>
                'Informe ao menos um item no protocolo.',
            'itens.*.categoria_id.required' =>
                'Selecione a categoria de todos os itens adicionados.',
            'itens.*.tipo_item_id.required' =>
                'Selecione o item cadastrado de todos os itens adicionados.',
            'itens.*.descricao.required' =>
                'Preencha a descrição de todos os itens adicionados.',
            'acao.in' =>
                'A ação solicitada é inválida.',
        ]);

        // Valida novamente no servidor se cada item selecionado pertence ao catálogo
        // ativo e está classificado exclusivamente como Protocolo.
        foreach ($dados['itens'] as $indice => $item) {
            $categoriaId = $item['categoria_id'] ?? null;
            $tipoItemId = $item['tipo_item_id'] ?? null;

            if ($categoriaId === 'outros' && trim((string) ($item['categoria_outros'] ?? '')) === '') {
                return back()->withInput()->withErrors([
                    "itens.{$indice}.categoria_outros" => 'Informe o nome da categoria quando selecionar Outros.',
                ]);
            }

            if ($tipoItemId === 'outros' && trim((string) ($item['item_outros'] ?? '')) === '') {
                return back()->withInput()->withErrors([
                    "itens.{$indice}.item_outros" => 'Informe o nome do item quando selecionar Outros.',
                ]);
            }

            if ($tipoItemId && $tipoItemId !== 'outros') {
                if (!ctype_digit((string) $tipoItemId) || !ctype_digit((string) $categoriaId)) {
                    return back()->withInput()->withErrors([
                        "itens.{$indice}.tipo_item_id" => 'Selecione um item válido do catálogo.',
                    ]);
                }

                $itemCatalogo = MaloteTipoItem::query()
                    ->whereKey($tipoItemId)
                    ->where('ativo', true)
                    ->where('tipo', 'Protocolo')
                    ->where('categoria_id', $categoriaId)
                    ->first(['id', 'observacao']);

                if (!$itemCatalogo) {
                    return back()->withInput()->withErrors([
                        "itens.{$indice}.tipo_item_id" => 'O item selecionado não está ativo ou não pertence ao tipo Protocolo e à categoria informada.',
                    ]);
                }

                $dados['itens'][$indice]['observacao_catalogo'] = $itemCatalogo->observacao;
            } elseif ($categoriaId && $categoriaId !== 'outros') {
                if (!ctype_digit((string) $categoriaId)) {
                    return back()->withInput()->withErrors([
                        "itens.{$indice}.categoria_id" => 'Selecione uma categoria válida.',
                    ]);
                }

                $categoriaValida = MaloteCategoriaItem::query()
                    ->whereKey($categoriaId)
                    ->where('ativo', true)
                    ->whereHas('itens', function ($query) {
                        $query->where('ativo', true)->where('tipo', 'Protocolo');
                    })
                    ->exists();

                if (!$categoriaValida) {
                    return back()->withInput()->withErrors([
                        "itens.{$indice}.categoria_id" => 'A categoria selecionada não possui itens ativos do tipo Protocolo.',
                    ]);
                }
            }
        }

        $unidadeDestino = Unidade::query()
            ->where('idunidade', $dados['unidade_destino_id'])
            ->first(['idunidade', 'unidade']);

        $nomeDestino = mb_strtolower(trim((string) ($unidadeDestino->unidade ?? '')));
        $destinoEhCta = str_contains($nomeDestino, 'cta')
            || str_contains($nomeDestino, 'núcleo')
            || str_contains($nomeDestino, 'nucleo');

        if (!$destinoEhCta && trim((string) ($dados['aos_cuidados_de'] ?? '')) === '') {
            return back()->withInput()->withErrors([
                'aos_cuidados_de' => 'Informe o responsável ou setor destinatário no campo Aos cuidados de.',
            ]);
        }

        if ($destinoEhCta) {
            if (empty($dados['setor_cta_id'])) {
                return back()->withInput()->withErrors([
                    'setor_cta_id' => 'Para enviar ao CTA/Núcleo, selecione o setor de recebimento.',
                ]);
            }

            $dados['profissional_cta_id'] = $dados['profissional_cta_id'] ?? null;
            $dados['aos_cuidados_de'] = null;
        } else {
            $dados['setor_cta_id'] = null;
            $dados['profissional_cta_id'] = null;
        }

        if (!empty($dados['profissional_cta_id'])) {
            if (empty($dados['setor_cta_id'])) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'profissional_cta_id' =>
                            'Selecione um setor CTA antes de escolher o profissional.',
                    ]);
            }

            $vinculoValido = DB::table('malote_cta_setores_usuarios')
                ->where('setor_id', $dados['setor_cta_id'])
                ->where('usuario_id', $dados['profissional_cta_id'])
                ->exists();

            if (!$vinculoValido) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'profissional_cta_id' =>
                            'O profissional selecionado não está vinculado ao setor escolhido.',
                    ]);
            }
        }

        $enviarImediatamente =
            ($dados['acao'] ?? 'salvar') === 'salvar_enviar';

        // A unidade pode salvar um rascunho, mas não pode efetivar o envio
        // enquanto possuir não conformidade vencida sob sua responsabilidade.
        if ($enviarImediatamente) {
            $mensagemBloqueio = app(BloqueioUnidadeNaoConformidadeService::class)
                ->mensagemBloqueio($unidadeOrigemId);

            if ($mensagemBloqueio !== null) {
                return back()->withInput()->withErrors([
                    'bloqueio_nao_conformidade' => $mensagemBloqueio,
                ]);
            }
        }

        $usuarioId = $usuario->getAuthIdentifier();

        $protocolo = DB::transaction(function () use (
            $dados,
            $usuarioId,
            $unidadeOrigemId,
            $enviarImediatamente
        ) {
            $agora = now();
            $statusNovo = $enviarImediatamente ? 'enviado' : 'criado';

            $protocolo = ProtocoloEnvio::create([
                'numero_protocolo' => $this->gerarNumeroProtocolo(),
                'unidade_origem_id' => $unidadeOrigemId,
                'unidade_destino_id' => $dados['unidade_destino_id'],
                'setor_cta_id' => $dados['setor_cta_id'] ?? null,
                'profissional_cta_id' =>
                    $dados['profissional_cta_id'] ?? null,
                'status' => $statusNovo,
                'aos_cuidados_de' => $dados['aos_cuidados_de'] ?? null,
                'observacao' => $dados['observacao'] ?? null,
                'usuario_criacao_id' => $usuarioId,
                'usuario_atualizacao_id' => $usuarioId,
                'data_envio' => $enviarImediatamente ? $agora : null,
            ]);

            foreach ($dados['itens'] as $item) {
                $descricao = trim($item['descricao']);
                $categoriaOutros = trim((string) ($item['categoria_outros'] ?? ''));
                $itemOutros = trim((string) ($item['item_outros'] ?? ''));

                if (($item['categoria_id'] ?? null) === 'outros' && $categoriaOutros !== '') {
                    $descricao = 'Categoria: ' . $categoriaOutros . "\n" . $descricao;
                }

                if (($item['tipo_item_id'] ?? null) === 'outros' && $itemOutros !== '') {
                    $descricao = 'Item: ' . $itemOutros . "\n" . $descricao;
                }

                $protocolo->itens()->create([
                    'categoria_id' => is_numeric($item['categoria_id'] ?? null) ? (int) $item['categoria_id'] : null,
                    'tipo_item_id' => is_numeric($item['tipo_item_id'] ?? null) ? (int) $item['tipo_item_id'] : null,
                    'descricao' => $descricao,
                    'observacao_catalogo' => $item['observacao_catalogo'] ?? null,
                ]);
            }

            ProtocoloEnvioMovimentacao::create([
                'protocolo_id' => $protocolo->id,
                'acao' => 'criacao',
                'status_anterior' => null,
                'status_novo' => 'criado',
                'unidade_origem_id' => $protocolo->unidade_origem_id,
                'unidade_destino_id' => $protocolo->unidade_destino_id,
                'usuario_id' => $usuarioId,
                'justificativa' => 'Criação do protocolo de envio.',
                'detalhes' => [
                    'itens' => count($dados['itens']),
                ],
                'data_movimentacao' => $agora,
            ]);

            if ($enviarImediatamente) {
                ProtocoloEnvioMovimentacao::create([
                    'protocolo_id' => $protocolo->id,
                    'acao' => 'envio',
                    'status_anterior' => 'criado',
                    'status_novo' => 'enviado',
                    'unidade_origem_id' => $protocolo->unidade_origem_id,
                    'unidade_destino_id' => $protocolo->unidade_destino_id,
                    'usuario_id' => $usuarioId,
                    'justificativa' =>
                        'Protocolo enviado no momento do cadastro.',
                    'detalhes' => [
                        'itens' => count($dados['itens']),
                        'envio_imediato' => true,
                    ],
                    'data_movimentacao' => $agora,
                ]);
            }

            return $protocolo;
        });

        $mensagem = $enviarImediatamente
            ? 'Protocolo ' . $protocolo->numero_protocolo .
                ' cadastrado e enviado com sucesso.'
            : 'Protocolo ' . $protocolo->numero_protocolo .
                ' cadastrado com sucesso. Permanece pendente de envio.';

        return redirect()
            ->route('malote-protocolos.index')
            ->with('success', $mensagem);
    }


    public function visualizar(Request $request, int $id): View|RedirectResponse
    {
        $usuario = $request->user();
        $unidadeAtivaId = (int) $request->session()->get('idunidade', $usuario->idunidade);

        $protocolo = ProtocoloEnvio::query()
            ->with([
                'unidadeOrigem',
                'unidadeDestino',
                'setorCta',
                'profissionalCta',
                'itens.naoConformidades',
                'itens.categoria',
                'itens.tipoItem',
                'naoConformidades.item',
                'naoConformidades.usuarioRegistro',
                'naoConformidades.usuarioResolucao',
                'naoConformidades.unidadeResponsavel',
                'naoConformidades.unidadeValidacao',
                'movimentacoes.usuario',
                'movimentacoes.unidadeOrigem',
                'movimentacoes.unidadeDestino',
            ])
            ->where('id', $id)
            ->where(function ($query) use ($unidadeAtivaId) {
                $query->where('unidade_origem_id', $unidadeAtivaId)
                    ->orWhere('unidade_destino_id', $unidadeAtivaId)
                    ->orWhere('unidade_recebimento_atual_id', $unidadeAtivaId);
            })
            ->firstOrFail();

        $idsUsuariosConferencia = $protocolo->itens
            ->flatMap(function ($item) {
                return [
                    $item->usuario_conferencia_id,
                    $item->usuario_conferencia_cta_id,
                ];
            })
            ->filter()
            ->unique()
            ->values();

        $usuariosConferencia = User::query()
            ->whereIn('id', $idsUsuariosConferencia)
            ->get()
            ->keyBy('id');

        return view('malote.protocolos.visualizar', compact(
            'protocolo',
            'unidadeAtivaId',
            'usuariosConferencia'
        ));
    }

    /**
     * Visualização exclusiva dos protocolos lacrados encaminhados à CTA.
     * Não altera o fluxo de visualização e recebimento dos protocolos comuns.
     */
    public function visualizarEncaminhamento(Request $request, int $id): View
    {
        $usuario = $request->user();
        $unidadeAtivaId = (int) $request->session()->get('idunidade', $usuario->idunidade);

        $unidadeEhCta = Unidade::query()
            ->where('idunidade', $unidadeAtivaId)
            ->value('is_cta');

        abort_unless((bool) $unidadeEhCta, 403, 'Acesso permitido somente à CTA.');

        $acessoGeralCta = DB::table('malote_usuarios_acessos')
            ->where('usuario_id', $usuario->getAuthIdentifier())
            ->where('ativo', true)
            ->where('acesso_geral', true)
            ->exists();

        abort_unless($acessoGeralCta, 403, 'Acesso permitido somente a usuários com acesso geral CTA.');

        $protocolo = ProtocoloEnvio::query()
            ->with([
                'unidadeOrigem',
                'unidadeDestino',
                'setorCta',
                'profissionalCta',
                'itens.naoConformidades',
                'itens.categoria',
                'itens.tipoItem',
                'naoConformidades.item',
                'naoConformidades.usuarioRegistro',
                'naoConformidades.usuarioResolucao',
                'naoConformidades.unidadeResponsavel',
                'naoConformidades.unidadeValidacao',
                'movimentacoes.usuario',
                'movimentacoes.unidadeOrigem',
                'movimentacoes.unidadeDestino',
            ])
            ->where('id', $id)
            ->whereIn('status', ['enviado', 'encaminhamento'])
            ->whereNotNull('lacre')
            ->where('lacre', '<>', '')
            ->firstOrFail();

        $idsUsuariosConferencia = $protocolo->itens
            ->flatMap(function ($item) {
                return [
                    $item->usuario_conferencia_id,
                    $item->usuario_conferencia_cta_id,
                ];
            })
            ->filter()
            ->unique()
            ->values();

        $usuariosConferencia = User::query()
            ->whereIn('id', $idsUsuariosConferencia)
            ->get()
            ->keyBy('id');

        return view('malote.protocolos.visualizar-encaminhamento', compact(
            'protocolo',
            'unidadeAtivaId',
            'usuariosConferencia'
        ));
    }

    /**
     * Registra a conferência individual dos itens realizada pela CTA.
     * Cada decisão gera uma movimentação própria; não substitui o histórico anterior.
     */
    public function conferirEncaminhamentoCta(Request $request, int $id): RedirectResponse
    {
        $usuario = $request->user();
        $unidadeAtivaId = (int) $request->session()->get('idunidade', $usuario->idunidade);

        $dados = $request->validate([
            'itens' => ['required', 'array', 'min:1'],
            'itens.*.situacao' => ['required', 'in:conforme,nao_conforme'],
            'itens.*.observacao' => ['nullable', 'string', 'max:2000'],
        ], [
            'itens.required' => 'Informe a conferência dos itens.',
            'itens.*.situacao.required' => 'Selecione a situação de todos os itens.',
            'itens.*.situacao.in' => 'A situação informada para um item é inválida.',
        ]);

        $liberadoFilaDestinos = false;

        try {
            $liberadoFilaDestinos = DB::transaction(function () use ($id, $unidadeAtivaId, $usuario, $dados) {
                $unidadeEhCta = Unidade::query()
                    ->where('idunidade', $unidadeAtivaId)
                    ->value('is_cta');

                if (!(bool) $unidadeEhCta) {
                    throw new \RuntimeException('Somente a CTA pode realizar esta conferência.');
                }

                $acessoGeralCta = DB::table('malote_usuarios_acessos')
                    ->where('usuario_id', $usuario->getAuthIdentifier())
                    ->where('ativo', true)
                    ->where('acesso_geral', true)
                    ->exists();

                if (!$acessoGeralCta) {
                    throw new \RuntimeException('Somente usuários com acesso geral CTA podem conferir encaminhamentos.');
                }

                $protocolo = ProtocoloEnvio::query()
                    ->whereKey($id)
                    ->whereIn('status', ['enviado', 'encaminhamento'])
                    ->whereNotNull('lacre')
                    ->where('lacre', '<>', '')
                    ->lockForUpdate()
                    ->firstOrFail();

                // A CTA só pode conferir itens ainda pendentes ou itens devolvidos
                // pela origem após resposta de não conformidade. Itens já aceitos
                // (conforme_cta = true) ficam fora desta consulta definitivamente.
                $itens = ProtocoloEnvioItem::query()
                    ->where('protocolo_id', $protocolo->id)
                    ->whereNull('excluido_em')
                    ->where(function ($query) use ($protocolo) {
                        $query->whereNull('conforme_cta')
                            ->orWhere(function ($devolvidos) use ($protocolo) {
                                $devolvidos->where('conforme_cta', false)
                                    ->whereIn('id', ProtocoloEnvioNaoConformidade::query()
                                        ->select('item_id')
                                        ->where('protocolo_id', $protocolo->id)
                                        ->whereIn('status', [
                                            'aguardando_recebimento_destino',
                                            'aguardando_validacao_destino',
                                        ])
                                        ->whereNotNull('item_id'));
                            });
                    })
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();

                if ($itens->isEmpty()) {
                    throw new \RuntimeException('Não há itens pendentes ou devolvidos pela origem para nova conferência da CTA.');
                }

                // Exige todos os itens elegíveis. IDs de itens já aceitos podem
                // aparecer em formulários antigos, mas nunca serão processados.
                $idsRecebidos = collect(array_keys($dados['itens']))
                    ->map(fn ($valor) => (int) $valor)
                    ->unique()
                    ->sort()
                    ->values();

                $idsEsperados = $itens->pluck('id')
                    ->map(fn ($valor) => (int) $valor)
                    ->sort()
                    ->values();

                $idsAtivosDoProtocolo = ProtocoloEnvioItem::query()
                    ->where('protocolo_id', $protocolo->id)
                    ->whereNull('excluido_em')
                    ->pluck('id')
                    ->map(fn ($valor) => (int) $valor)
                    ->sort()
                    ->values();

                if (
                    $idsRecebidos->diff($idsAtivosDoProtocolo)->isNotEmpty()
                    || $idsEsperados->diff($idsRecebidos)->isNotEmpty()
                ) {
                    throw new \RuntimeException('A conferência enviada não corresponde aos itens pendentes deste protocolo. Atualize a tela e tente novamente.');
                }

                foreach ($itens as $item) {
                    $nc = null;
                    $decisao = $dados['itens'][$item->id]['situacao'];
                    $observacao = trim((string) ($dados['itens'][$item->id]['observacao'] ?? ''));

                    if ($decisao === 'nao_conforme' && mb_strlen($observacao) < 3) {
                        throw new \RuntimeException('Informe uma justificativa com pelo menos 3 caracteres para o item ' . $item->id . '.');
                    }

                    $item->forceFill([
                        'conforme_cta' => $decisao === 'conforme',
                        'observacao_conferencia_cta' => $observacao !== '' ? $observacao : null,
                        'usuario_conferencia_cta_id' => $usuario->getAuthIdentifier(),
                        'data_conferencia_cta' => now(),
                    ])->save();

                    if ($decisao === 'nao_conforme') {
                        $ocorrenciaAberta = ProtocoloEnvioNaoConformidade::query()
                            ->where('protocolo_id', $protocolo->id)
                            ->where('item_id', $item->id)
                            ->whereIn('status', ['aberto', 'aguardando_validacao_cta', 'aguardando_validacao_destino'])
                            ->exists();

                        if (!$ocorrenciaAberta) {
                            $nc = ProtocoloEnvioNaoConformidade::create([
                                'protocolo_id' => $protocolo->id,
                                'item_id' => $item->id,
                                'unidade_responsavel_id' => $protocolo->unidade_origem_id,
                                'unidade_validacao_id' => $unidadeAtivaId,
                                'status' => 'aberto',
                                'motivo' => $observacao,
                                'usuario_registro_id' => $usuario->getAuthIdentifier(),
                            ]);
                        } else {
                            throw new \RuntimeException('O item ' . $item->id . ' já possui uma não conformidade pendente. Aguarde a resposta da origem e faça a nova conferência.');
                        }
                    } else {
                        // Se a origem já respondeu uma ocorrência encaminhada novamente à CTA,
                        // a aceitação da conferência encerra somente essa ocorrência; o registro permanece no histórico.
                        ProtocoloEnvioNaoConformidade::query()
                            ->where('protocolo_id', $protocolo->id)
                            ->where('item_id', $item->id)
                            ->whereIn('status', [
                                'aguardando_recebimento_destino',
                                'aguardando_validacao_cta',
                                'aguardando_validacao_destino',
                            ])
                            ->update([
                                'status' => 'resolvido',
                                'usuario_resolucao_id' => $usuario->getAuthIdentifier(),
                                'data_resolucao' => now(),
                                'unidade_validacao_id' => $unidadeAtivaId,
                            ]);
                    }

                    ProtocoloEnvioMovimentacao::create([
                        'protocolo_id' => $protocolo->id,
                        'acao' => $decisao === 'conforme'
                            ? 'cta_conferiu_item_conforme'
                            : 'cta_registrou_nao_conformidade_item',
                        'status_anterior' => $protocolo->status,
                        'status_novo' => $protocolo->status,
                        'unidade_origem_id' => $protocolo->unidade_origem_id,
                        'unidade_destino_id' => $protocolo->unidade_destino_id,
                        'usuario_id' => $usuario->getAuthIdentifier(),
                        'justificativa' => $observacao !== '' ? $observacao : 'Item conferido como conforme pela CTA.',
                        'detalhes' => [
                            'item_id' => $item->id,
                            'decisao_cta' => $decisao,
                            'nao_conformidade_id' => $nc->id ?? null,
                        ],
                        'data_movimentacao' => now(),
                    ]);
                }

                // A conferência dos itens é a única validação da CTA.
                // Quando todos os itens ativos estiverem conformes e não houver
                // ocorrência pendente, libera imediatamente para a fila de destinos.
                $itensAtivos = ProtocoloEnvioItem::query()
                    ->where('protocolo_id', $protocolo->id)
                    ->whereNull('excluido_em')
                    ->lockForUpdate()
                    ->get();

                $temPendencia = ProtocoloEnvioNaoConformidade::query()
                    ->where('protocolo_id', $protocolo->id)
                    ->whereIn('status', [
                        'aberto',
                        'aguardando_validacao_cta',
                        'aguardando_recebimento_destino',
                        'aguardando_validacao_destino',
                    ])
                    ->exists();

                $todosConformes = $itensAtivos->isNotEmpty()
                    && $itensAtivos->every(fn ($item) => $item->conforme_cta === true);

                if ($todosConformes && !$temPendencia) {
                    $statusAnterior = $protocolo->status;

                    $protocolo->update([
                        'status' => 'aguardando_malote',
                        'usuario_atualizacao_id' => $usuario->getAuthIdentifier(),
                    ]);

                    ProtocoloEnvioMovimentacao::create([
                        'protocolo_id' => $protocolo->id,
                        'acao' => 'cta_envio_fila_destinos',
                        'status_anterior' => $statusAnterior,
                        'status_novo' => 'aguardando_malote',
                        'unidade_origem_id' => $protocolo->unidade_origem_id,
                        'unidade_destino_id' => $protocolo->unidade_destino_id,
                        'usuario_id' => $usuario->getAuthIdentifier(),
                        'justificativa' => 'CTA concluiu a conferência dos itens. Encaminhamento liberado automaticamente para a fila de destinos.',
                        'detalhes' => ['lacre_origem' => $protocolo->lacre],
                        'data_movimentacao' => now(),
                    ]);

                    return true;
                }

                return false;
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->withErrors(['conferencia_cta' => $e->getMessage()]);
        }

        $existeNaoConformidadeAberta = ProtocoloEnvioNaoConformidade::query()
            ->where('protocolo_id', $id)
            ->where('status', 'aberto')
            ->exists();

        if ($existeNaoConformidadeAberta) {
            return redirect()
                ->route('malote-protocolos.index', ['status' => 'encaminhamentos'])
                ->with('success', 'Não conformidade registrada. O protocolo saiu da fila da CTA e está disponível na fila de não conformidades da unidade de origem. Todo o histórico foi preservado.');
        }

        if ($liberadoFilaDestinos) {
            // O protocolo entra na fila de destinos, mas a navegação permanece
            // na listagem de encaminhamentos da CTA.
            return redirect()
                ->route('malote-protocolos.index', ['status' => 'encaminhamentos'])
                ->with('success', 'Conferência concluída. Protocolo liberado automaticamente para a fila de destinos.');
        }

        return redirect()
            ->route('malote-protocolos.index', ['status' => 'encaminhamentos'])
            ->with('success', 'Conferência registrada. O protocolo permanece fora da fila de destinos enquanto houver não conformidade pendente.');
    }

    /**
     * Compatibilidade com rotas antigas: a liberação não é mais uma etapa separada.
     * O encaminhamento é liberado automaticamente ao concluir a conferência dos itens.
     */
    public function aceitarEncaminhamentoCta(Request $request, int $id): RedirectResponse
    {
        return redirect()
            ->route('malote-protocolos.encaminhamentos.visualizar', $id)
            ->with('info', 'Não existe uma segunda validação. A CTA libera o encaminhamento automaticamente ao concluir a conferência dos itens.');
    }


    public function receber(Request $request, int $id): RedirectResponse
    {
        $usuario = $request->user();
        $unidadeAtivaId = (int) $request->session()->get('idunidade', $usuario->idunidade);
        $usuarioId = $usuario->getAuthIdentifier();

        $dados = $request->validate([
            'itens' => ['sometimes', 'array'],
            'itens.*.situacao' => ['required', 'in:recebido,ausente'],
            'itens.*.observacao' => ['nullable', 'string', 'max:2000'],
            'confirmar_sem_itens' => ['nullable', 'boolean'],
        ], [
            'itens.*.situacao.required' => 'Informe a conferência de todos os itens.',
            'itens.*.situacao.in' => 'A situação informada para um item é inválida.',
        ]);

        $confirmarSemItens = $request->boolean('confirmar_sem_itens');
        $temAusente = collect($dados['itens'] ?? [])->contains(fn ($item) => ($item['situacao'] ?? '') === 'ausente');

        try {
            DB::transaction(function () use ($id, $unidadeAtivaId, $usuarioId, $dados, $confirmarSemItens, $temAusente) {
                $protocolo = ProtocoloEnvio::query()
                    ->where('id', $id)
                    ->where('unidade_destino_id', $unidadeAtivaId)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (!in_array($protocolo->status, ['enviado', 'recebido'], true)) {
                    throw new \RuntimeException('Este protocolo não está disponível para conferência/finalização.');
                }

                $itens = ProtocoloEnvioItem::query()
                    ->where('protocolo_id', $protocolo->id)
                    ->whereNull('excluido_em')
                    ->lockForUpdate()
                    ->get();

                $conferencias = $dados['itens'] ?? [];

                // Protocolo sem itens pode ser finalizado após a origem excluir os itens,
                // mas somente depois que o destino validar e resolver todas as ocorrências.
                if ($itens->isEmpty()) {
                    if ($protocolo->status !== 'enviado' || !$confirmarSemItens) {
                        throw new \RuntimeException('Este protocolo está sem itens. Confirme que a origem devolveu o protocolo para recebimento.');
                    }

                    $pendencias = ProtocoloEnvioNaoConformidade::query()
                        ->where('protocolo_id', $protocolo->id)
                        ->whereIn('status', ['aberto', 'devolvido_origem', 'aguardando_validacao_destino'])
                        ->exists();

                    if ($pendencias) {
                        throw new \RuntimeException('Antes de concluir o protocolo sem itens, o destino precisa validar e encerrar todas as não conformidades pendentes.');
                    }
                } else {
                    if ($protocolo->status !== 'enviado') {
                        throw new \RuntimeException('Este protocolo já foi recebido. Não é possível conferir novamente os itens por esta ação.');
                    }

                    if ($itens->count() !== count($conferencias)) {
                        throw new \RuntimeException('A lista de itens enviada não corresponde ao protocolo. Atualize a tela e tente novamente.');
                    }

                    foreach ($itens as $item) {
                        $conferencia = $conferencias[$item->id] ?? null;
                        if (!$conferencia) {
                            throw new \RuntimeException('Todos os itens precisam ser conferidos antes de confirmar o recebimento.');
                        }

                        $situacao = $conferencia['situacao'];
                        $observacao = trim((string) ($conferencia['observacao'] ?? ''));

                        if ($situacao === 'ausente' && $observacao === '') {
                            throw new \RuntimeException('Descreva a divergência de cada item marcado como ausente.');
                        }

                        $item->update([
                            'conforme' => $situacao === 'recebido',
                            'observacao_conferencia' => $observacao !== '' ? $observacao : null,
                            'usuario_conferencia_id' => $usuarioId,
                            'data_conferencia' => now(),
                        ]);

                        if ($situacao === 'ausente') {
                            $jaAberta = ProtocoloEnvioNaoConformidade::query()
                                ->where('protocolo_id', $protocolo->id)
                                ->where('item_id', $item->id)
                                ->where('status', 'aberto')
                                ->exists();

                            if (!$jaAberta) {
                                // Somente o ciclo CTA -> destino muda o responsável:
                                // a unidade de origem já concluiu sua participação.
                                $encaminhadoPelaCta = ProtocoloEnvioMovimentacao::query()
                                    ->where('protocolo_id', $protocolo->id)
                                    ->where('acao', 'cta_envio_fila_destinos')
                                    ->exists();

                                $unidadeResponsavelId = (int) $protocolo->unidade_origem_id;

                                if ($encaminhadoPelaCta) {
                                    $unidadeCtaId = ProtocoloEnvioMovimentacao::query()
                                        ->where('protocolo_id', $protocolo->id)
                                        ->where('acao', 'lacrar_malote_encaminhamento_cta')
                                        ->whereNotNull('unidade_destino_id')
                                        ->orderByDesc('id')
                                        ->value('unidade_destino_id');

                                    $unidadeCtaValida = $unidadeCtaId
                                        ? Unidade::query()
                                            ->where('idunidade', $unidadeCtaId)
                                            ->where('is_cta', true)
                                            ->exists()
                                        : false;

                                    if (!$unidadeCtaValida) {
                                        throw new \RuntimeException('Não foi possível identificar a CTA responsável por este encaminhamento. A não conformidade não foi registrada para evitar devolução à unidade de origem.');
                                    }

                                    $unidadeResponsavelId = (int) $unidadeCtaId;
                                }

                                ProtocoloEnvioNaoConformidade::create([
                                    'protocolo_id' => $protocolo->id,
                                    'item_id' => $item->id,
                                    'unidade_responsavel_id' => $unidadeResponsavelId,
                                    'unidade_validacao_id' => $protocolo->unidade_destino_id,
                                    'status' => 'aberto',
                                    'motivo' => 'Item não recebido: ' . $item->descricao . '. ' . $observacao,
                                    'usuario_registro_id' => $usuarioId,
                                ]);
                            }
                        }
                    }
                }

                // A resposta da origem colocou as ocorrências anteriores em
                // aguardando_recebimento_destino. Elas só são encerradas agora,
                // depois que o destino efetivamente realizou uma nova conferência.
                ProtocoloEnvioNaoConformidade::query()
                    ->where('protocolo_id', $protocolo->id)
                    ->where('status', 'aguardando_recebimento_destino')
                    ->update([
                        'status' => 'resolvido',
                        'usuario_resolucao_id' => $usuarioId,
                        'data_resolucao' => now(),
                    ]);

                $statusAnterior = $protocolo->status;
                $pendenciasAbertas = ProtocoloEnvioNaoConformidade::query()
                    ->where('protocolo_id', $protocolo->id)
                    ->whereIn('status', ['aberto', 'devolvido_origem', 'aguardando_validacao_destino'])
                    ->exists();

                // Só conclui quando a conferência terminou e não há não conformidades pendentes.
                $statusFinal = (!$temAusente && !$pendenciasAbertas) ? 'concluido' : 'recebido';
                if ($itens->isEmpty()) {
                    $statusFinal = 'concluido';
                }

                $protocolo->update([
                    'status' => $statusFinal,
                    'data_conclusao' => $statusFinal === 'concluido' ? now() : null,
                    'usuario_atualizacao_id' => $usuarioId,
                ]);

                ProtocoloEnvioMovimentacao::create([
                    'protocolo_id' => $protocolo->id,
                    'acao' => $itens->isEmpty() ? 'finalizacao_sem_itens' : ($temAusente ? 'recebimento_com_ressalva' : 'recebimento'),
                    'status_anterior' => $statusAnterior,
                    'status_novo' => $statusFinal,
                    'unidade_origem_id' => $protocolo->unidade_origem_id,
                    'unidade_destino_id' => $protocolo->unidade_destino_id,
                    'usuario_id' => $usuarioId,
                    'justificativa' => $itens->isEmpty()
                        ? 'Destino confirmou a finalização de protocolo sem itens após resolução das não conformidades.'
                        : ($temAusente
                            ? 'Recebimento confirmado com item(ns) ausente(s). Não conformidade(s) registrada(s).'
                            : ($statusFinal === 'concluido'
                                ? 'Todos os itens foram conferidos e recebidos, sem não conformidades pendentes. Protocolo concluído.'
                                : 'Conferência registrada. O protocolo permanece recebido enquanto há não conformidades pendentes.')),
                    'detalhes' => [
                        'total_itens' => $itens->count(),
                        'itens_ausentes' => collect($dados['itens'] ?? [])->where('situacao', 'ausente')->count(),
                    ],
                    'data_movimentacao' => now(),
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->withErrors(['recebimento' => $e->getMessage()]);
        }

        return redirect()->route('malote-protocolos.visualizar', $id)
            ->with('success', $confirmarSemItens
                ? 'Protocolo finalizado pelo destino após a resolução das não conformidades.'
                : ($temAusente
                    ? 'Recebimento registrado com ressalva. As não conformidades foram abertas para a unidade de origem.'
                    : ($this->protocoloConcluido($id)
                        ? 'Conferência concluída. O protocolo foi marcado como concluído.'
                        : 'Conferência registrada. O protocolo permanece recebido enquanto houver não conformidades pendentes.')));
    }


    /**
     * A origem responde à não conformidade: pode registrar justificativa ou excluir
     * o item. Em ambos os casos o protocolo volta para Enviado, aguardando nova conferência do destino.
     */


    /**
     * O destino aceita a resposta ou devolve novamente à origem.
     */


    /**
     * Retorna protocolos com não conformidades visíveis para a unidade ativa.
     *
     * A visibilidade é determinada exclusivamente pelos papéis registrados
     * na ocorrência: unidade responsável ou unidade validadora.
     * A origem/destino do protocolo, isoladamente, não concede visibilidade.
     * Esta consulta é compartilhada pelo contador e pela listagem.
     */

/**
 * Retorna protocolos com não conformidades visíveis para a unidade ativa.
 *
 * A visibilidade é determinada pelos papéis registrados na ocorrência.
 * A CTA não deve exibir como pendência uma ocorrência respondida pela origem
 * que aguarda análise do próprio CTA.
 *
 * A ocorrência original permanece registrada no histórico.
 * Esta consulta é compartilhada pelo contador e pela listagem.
 */
private function consultaNaoConformidadesDaUnidade(
    int $unidadeAtivaId,
    array $statusPermitidos,
    bool $unidadeEhCta = false,
    ?int $usuarioAtivoId = null,
    bool $acessoGeralCta = false
): Builder {
    return ProtocoloEnvio::query()
        ->whereHas('naoConformidades', function (Builder $naoConformidade) use (
            $unidadeAtivaId,
            $statusPermitidos
        ) {
            $naoConformidade
                ->whereIn('status', $statusPermitidos)
                ->where(function (Builder $unidades) use ($unidadeAtivaId) {
                    $unidades
                        ->where('unidade_responsavel_id', $unidadeAtivaId)
                        ->orWhere('unidade_validacao_id', $unidadeAtivaId);
                });
        })
        // Usuários CTA sem acesso geral visualizam somente seus setores.
        ->when($unidadeEhCta && !$acessoGeralCta, function (Builder $query) use (
            $usuarioAtivoId
        ) {
            $query->whereIn(
                'setor_cta_id',
                DB::table('malote_cta_setores_usuarios')
                    ->select('setor_id')
                    ->where('usuario_id', $usuarioAtivoId)
            );
        })
        // Para qualquer usuário CTA, a ocorrência respondida pela origem
        // deixa de aparecer como pendência na aba Não conformidades.
        // Ela continua registrada no histórico e aguarda análise do CTA.
        ->when($unidadeEhCta, function (Builder $query) use ($unidadeAtivaId) {
            $query->whereDoesntHave('naoConformidades', function (Builder $nc) use (
                $unidadeAtivaId
            ) {
                $nc->where('status', 'aberto')
                    ->where('unidade_validacao_id', $unidadeAtivaId)
                    ->where('unidade_responsavel_id', $unidadeAtivaId)
                    ->whereNotNull('resposta')
                    ->where('resposta', '<>', '')
                    ->whereNotNull('item_snapshot');
            });
        });
}


    /**
     * Informa se o protocolo já foi concluído.
     * Usado após a conferência para definir a mensagem de retorno.
     */
    private function protocoloConcluido(int $id): bool
    {
        return ProtocoloEnvio::query()
            ->whereKey($id)
            ->where('status', 'concluido')
            ->exists();
    }

    private function gerarNumeroProtocolo(): string
    {
        $data = now()->format('Ymd');
        $prefixo = 'PE-' . $data . '-';

        // Serializa a geração por data para evitar números duplicados em envios simultâneos.
        DB::select('SELECT pg_advisory_xact_lock(?)', [
            crc32('malote-protocolo-' . $data),
        ]);

        $numerosExistentes = ProtocoloEnvio::query()
            ->where('numero_protocolo', 'like', $prefixo . '%')
            ->pluck('numero_protocolo');

        $maiorSequencial = 0;

        foreach ($numerosExistentes as $numeroExistente) {
            if (preg_match('/^PE-' . $data . '-(\d+)$/', $numeroExistente, $matches)) {
                $maiorSequencial = max($maiorSequencial, (int) $matches[1]);
            }
        }

        $sequencial = $maiorSequencial + 1;

        do {
            $numero = $prefixo . str_pad((string) $sequencial, 2, '0', STR_PAD_LEFT);
            $sequencial++;
        } while (ProtocoloEnvio::where('numero_protocolo', $numero)->exists());

        return $numero;
    }
}
 