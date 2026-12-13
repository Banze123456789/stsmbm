<?php
namespace App\Http\Controllers\Deslocamento;
use App\Http\Controllers\Controller;
use App\Models\Colaboradores;
use App\Models\Deslocamento\DeslocamentoHistorico;
use App\Models\Deslocamento\DeslocamentoRegistro;
use App\Models\Unidade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DeslocamentoController extends Controller
{
    /**
     * Tipos de deslocamento disponíveis.
     */
    private const TIPOS_DESLOCAMENTO = [
        'A pé',
        'Carro particular',
        'Moto',
        'Ônibus',
        'Viatura CEJAM',
    ];

    /**
     * Identifica o colaborador do usuário autenticado.
     */
    private function colaboradorAutenticado(): Colaboradores
    {
        $usuario = auth()->user();

        abort_unless($usuario, 401);

        $colaborador = $usuario->colaborador;

        abort_unless(
            $colaborador instanceof Colaboradores,
            403,
            'Seu usuário não possui um colaborador vinculado.'
        );

        return $colaborador;
    }

    /**
     * Localiza um deslocamento pertencente ao usuário autenticado.
     */
    private function localizarRegistro(int $id): DeslocamentoRegistro
    {
        return DeslocamentoRegistro::query()
            ->where('usuario_id', auth()->id())
            ->where('id_colab', $this->colaboradorAutenticado()->id_colab)
            ->findOrFail($id);
    }

    /**
     * Tela principal de gerenciamento.
     */
    public function index(Request $request)
    {
        $colaborador = auth()->user()?->colaborador;
        $buscou = $request->boolean('buscar');
        $busca = trim((string) $request->query('busca', ''));
        $dataInicio = $request->query('data_inicio');
        $dataFim = $request->query('data_fim');
        $exibirApagados = $request->boolean('exibir_apagados');

        $registrosQuery = DeslocamentoRegistro::query()
            ->with([
                'colaborador',
                'usuario',
                'unidadeOrigem',
                'unidadeDestino',
                'historicos.usuario',
            ]);

        if ($exibirApagados) {
            $registrosQuery->withTrashed();
        }

        if ($buscou) {
            $dadosFiltro = $request->validate([
                'data_inicio' => ['required', 'date_format:Y-m-d'],
                'data_fim' => ['required', 'date_format:Y-m-d', 'after_or_equal:data_inicio'],
                'busca' => ['nullable', 'string', 'max:150'],
                'exibir_apagados' => ['nullable', 'boolean'],
            ], [
                'data_inicio.required' => 'Informe a data inicial para realizar a busca.',
                'data_fim.required' => 'Informe a data final para realizar a busca.',
                'data_fim.after_or_equal' => 'A data final deve ser igual ou posterior à data inicial.',
            ]);

            $inicio = \Illuminate\Support\Carbon::createFromFormat('Y-m-d', $dadosFiltro['data_inicio'])->startOfDay();
            $fim = \Illuminate\Support\Carbon::createFromFormat('Y-m-d', $dadosFiltro['data_fim'])->endOfDay();

            if ($fim->greaterThan($inicio->copy()->addMonthsNoOverflow(3)->endOfDay())) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'data_fim' => 'O período da consulta não pode ultrapassar 3 meses.',
                ]);
            }

            $registrosQuery->whereBetween('saida_em', [$inicio, $fim]);

            if ($busca !== '') {
                $termo = '%' . $busca . '%';
                $registrosQuery->where(function ($query) use ($termo) {
                    $query->where('numero_chamado', 'ILIKE', $termo)
                        ->orWhereHas('colaborador', function ($subQuery) use ($termo) {
                            $subQuery->where('nome', 'ILIKE', $termo);
                        })
                        ->orWhereHas('unidadeOrigem', function ($subQuery) use ($termo) {
                            $subQuery->where('unidade', 'ILIKE', $termo);
                        })
                        ->orWhereHas('unidadeDestino', function ($subQuery) use ($termo) {
                            $subQuery->where('unidade', 'ILIKE', $termo);
                        });
                });
            }
        } else {
            // Não exibe dados até que o usuário informe o período e clique em Buscar.
            $registrosQuery->whereRaw('1 = 0');
        }

        $registros = $registrosQuery
            ->orderByDesc('saida_em')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('deslocamento.index', [
            'colaborador' => $colaborador,
            'registros' => $registros,
            'tiposDeslocamento' => self::TIPOS_DESLOCAMENTO,
            'buscou' => $buscou,
            'busca' => $busca,
            'dataInicio' => $dataInicio,
            'dataFim' => $dataFim,
            'exibirApagados' => $exibirApagados,
        ]);
    }

    /**
     * Relatório de prestação de contas por período.
     */
    public function relatorio(Request $request)
    {
        $buscou = $request->boolean('buscar');
        $dataInicio = $request->query('data_inicio');
        $dataFim = $request->query('data_fim');
        $registros = collect();

        if ($buscou) {
            $dados = $request->validate([
                'data_inicio' => ['required', 'date_format:Y-m-d'],
                'data_fim' => ['required', 'date_format:Y-m-d', 'after_or_equal:data_inicio'],
            ], [
                'data_inicio.required' => 'Informe a data inicial.',
                'data_fim.required' => 'Informe a data final.',
                'data_fim.after_or_equal' => 'A data final deve ser igual ou posterior à data inicial.',
            ]);

            $inicio = \Illuminate\Support\Carbon::createFromFormat('Y-m-d', $dados['data_inicio'])->startOfDay();
            $fim = \Illuminate\Support\Carbon::createFromFormat('Y-m-d', $dados['data_fim'])->endOfDay();

            if ($fim->greaterThan($inicio->copy()->addMonthsNoOverflow(3)->endOfDay())) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'data_fim' => 'O período do relatório não pode ultrapassar 3 meses.',
                ]);
            }

            $registros = DeslocamentoRegistro::query()
                ->with(['colaborador', 'unidadeOrigem', 'unidadeDestino'])
                ->whereBetween('saida_em', [$inicio, $fim])
                ->orderBy('saida_em')
                ->orderBy('id')
                ->get();
        }

        return view('deslocamento.relatorios.index', compact(
            'buscou', 'dataInicio', 'dataFim', 'registros'
        ));
    }

    /**
     * Exporta o relatório em formato compatível com Microsoft Excel.
     */
    public function exportarRelatorio(Request $request)
    {
        $dados = $request->validate([
            'data_inicio' => ['required', 'date_format:Y-m-d'],
            'data_fim' => ['required', 'date_format:Y-m-d', 'after_or_equal:data_inicio'],
        ]);

        $inicio = \Illuminate\Support\Carbon::createFromFormat('Y-m-d', $dados['data_inicio'])->startOfDay();
        $fim = \Illuminate\Support\Carbon::createFromFormat('Y-m-d', $dados['data_fim'])->endOfDay();

        if ($fim->greaterThan($inicio->copy()->addMonthsNoOverflow(3)->endOfDay())) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'data_fim' => 'O período do relatório não pode ultrapassar 3 meses.',
            ]);
        }

        $registros = DeslocamentoRegistro::query()
            ->with(['colaborador', 'unidadeOrigem', 'unidadeDestino'])
            ->whereBetween('saida_em', [$inicio, $fim])
            ->orderBy('saida_em')
            ->orderBy('id')
            ->get();

        $linhas = $registros->map(function ($registro) {
            return [
                $registro->numero_chamado ?? '',
                $registro->colaborador?->nome ?? '',
                $registro->tipo_deslocamento ?? '',
                $registro->unidadeOrigem?->unidade ?? '',
                $registro->unidadeDestino?->unidade ?? '',
                $registro->saida_em?->format('d/m/Y H:i:s') ?? '',
            ];
        });

        $nomeArquivo = 'relatorio_deslocamentos_' . $inicio->format('Ymd') . '_a_' . $fim->format('Ymd') . '.xls';
        $html = view('deslocamento.relatorios.exportar', [
            'linhas' => $linhas,
            'dataInicio' => $inicio,
            'dataFim' => $fim,
        ])->render();

        return response("\xEF\xBB\xBF" . $html, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $nomeArquivo . '"',
            'Cache-Control' => 'no-store, no-cache',
        ]);
    }

    /**
     * Pesquisa unidades para o autocomplete.
     */
    public function buscarUnidades(Request $request)
    {
        $termo = trim((string) $request->get('q', ''));

        if (mb_strlen($termo) < 2) {
            return response()->json([]);
        }

        $unidades = Unidade::query()
            ->where('apagado', false)
            ->where('unidade', 'ILIKE', '%' . $termo . '%')
            ->orderBy('unidade')
            ->limit(20)
            ->get([
                'idunidade',
                'unidade',
            ]);

        return response()->json(
            $unidades->map(function ($unidade) {
                return [
                    'id' => $unidade->idunidade,
                    'text' => $unidade->unidade,
                ];
            })
        );
    }

    /**
     * Registra um novo deslocamento.
     */
    public function store(Request $request)
    {
        $colaborador = $this->colaboradorAutenticado();

        $dados = $request->validate([
            'unidade_origem_id' => [
                'required',
                'integer',
                Rule::exists('unidades', 'idunidade')
                    ->where(fn ($query) => $query->where('apagado', false)),
            ],

            'unidade_destino_id' => [
                'required',
                'integer',
                'different:unidade_origem_id',
                Rule::exists('unidades', 'idunidade')
                    ->where(fn ($query) => $query->where('apagado', false)),
            ],

            'tipo_deslocamento' => [
                'required',
                Rule::in(self::TIPOS_DESLOCAMENTO),
            ],

            'numero_chamado' => [
                'nullable',
                'string',
                'max:100',
            ],

            'motivo' => [
                'required',
                'string',
                'max:5000',
            ],

            'saida_em' => [
                'required',
                'date_format:Y-m-d\TH:i',
                'before_or_equal:now',
            ],
        ], [
            'unidade_origem_id.required' => 'Selecione a unidade de origem.',
            'unidade_origem_id.exists' => 'A unidade de origem é inválida.',

            'unidade_destino_id.required' => 'Selecione a unidade de destino.',
            'unidade_destino_id.exists' => 'A unidade de destino é inválida.',
            'unidade_destino_id.different' => 'A origem e o destino devem ser diferentes.',

            'tipo_deslocamento.required' => 'Selecione o tipo de deslocamento.',
            'tipo_deslocamento.in' => 'O tipo de deslocamento informado é inválido.',

            'numero_chamado.max' => 'O número do chamado deve ter no máximo 100 caracteres.',

            'motivo.required' => 'Informe o motivo do deslocamento.',

            'saida_em.required' => 'Informe a data e a hora da saída.',
            'saida_em.date_format' => 'Informe uma data e hora válidas.',
            'saida_em.before_or_equal' => 'A data e hora da saída não podem ser futuras.',
        ]);

        DB::transaction(function () use ($dados, $colaborador) {
            // Bloqueia o colaborador antes de gravar para serializar alterações
            // simultâneas e manter a unidade de exercício consistente.
            $colaboradorBloqueado = Colaboradores::query()
                ->where('id_colab', $colaborador->id_colab)
                ->lockForUpdate()
                ->firstOrFail();

            $registro = DeslocamentoRegistro::create([
                'usuario_id' => auth()->id(),
                'id_colab' => $colaboradorBloqueado->id_colab,
                'unidade_origem_id' => $dados['unidade_origem_id'],
                'unidade_destino_id' => $dados['unidade_destino_id'],
                'tipo_deslocamento' => $dados['tipo_deslocamento'],
                'numero_chamado' => $dados['numero_chamado'] ?? null,
                'motivo' => $dados['motivo'],
                'saida_em' => $dados['saida_em'],
                'status' => 'concluido',
            ]);

            // Recalcula pela data/hora mais recente. Assim, um lançamento
            // retroativo não substitui indevidamente a unidade atual.
            $this->sincronizarUnidadeExercicio(
                $colaboradorBloqueado,
                (int) $dados['unidade_origem_id']
            );

            DeslocamentoHistorico::create([
                'deslocamento_id' => $registro->id,
                'usuario_id' => auth()->id(),
                'acao' => 'cadastro',
                'descricao' => 'Deslocamento cadastrado.',
                'dados' => [
                    'unidade_origem_id' => $dados['unidade_origem_id'],
                    'unidade_destino_id' => $dados['unidade_destino_id'],
                    'saida_em' => $dados['saida_em'],
                ],
            ]);
        });

        return redirect()
            ->route('deslocamentos.index')
            ->with('success', 'Deslocamento registrado com sucesso.');
    }

    /**
     * Retorna os dados de um registro para edição.
     */
    public function edit(int $id)
    {
        $registro = $this->localizarRegistro($id);

        return response()->json([
            'id' => $registro->id,
            'unidade_origem_id' => $registro->unidade_origem_id,
            'unidade_origem' => $registro->unidadeOrigem?->unidade,
            'unidade_destino_id' => $registro->unidade_destino_id,
            'unidade_destino' => $registro->unidadeDestino?->unidade,
            'tipo_deslocamento' => $registro->tipo_deslocamento,
            'numero_chamado' => $registro->numero_chamado,
            'motivo' => $registro->motivo,
            'saida_em' => $registro->saida_em?->format('Y-m-d\TH:i'),
        ]);
    }

    /**
     * Atualiza um deslocamento do próprio colaborador.
     */
    public function update(Request $request, int $id)
    {
        $registro = $this->localizarRegistro($id);

        $dados = $request->validate([
            'unidade_origem_id' => [
                'required',
                'integer',
                Rule::exists('unidades', 'idunidade')
                    ->where(fn ($query) => $query->where('apagado', false)),
            ],

            'unidade_destino_id' => [
                'required',
                'integer',
                'different:unidade_origem_id',
                Rule::exists('unidades', 'idunidade')
                    ->where(fn ($query) => $query->where('apagado', false)),
            ],

            'tipo_deslocamento' => [
                'required',
                Rule::in(self::TIPOS_DESLOCAMENTO),
            ],

            'numero_chamado' => [
                'nullable',
                'string',
                'max:100',
            ],

            'motivo' => [
                'required',
                'string',
                'max:5000',
            ],

            'saida_em' => [
                'required',
                'date_format:Y-m-d\TH:i',
                'before_or_equal:now',
            ],
        ], [
            'unidade_destino_id.different' => 'A origem e o destino devem ser diferentes.',
            'saida_em.before_or_equal' => 'A data e hora da saída não podem ser futuras.',
        ]);

        DB::transaction(function () use ($registro, $dados) {
            $registroBloqueado = DeslocamentoRegistro::query()
                ->where('usuario_id', auth()->id())
                ->where('id_colab', $registro->id_colab)
                ->lockForUpdate()
                ->findOrFail($registro->id);

            $dadosAnteriores = [
                'unidade_origem_id' => $registroBloqueado->unidade_origem_id,
                'unidade_destino_id' => $registroBloqueado->unidade_destino_id,
                'tipo_deslocamento' => $registroBloqueado->tipo_deslocamento,
                'numero_chamado' => $registroBloqueado->numero_chamado,
                'motivo' => $registroBloqueado->motivo,
                'saida_em' => $registroBloqueado->saida_em?->toDateTimeString(),
            ];

            $registroBloqueado->fill([
                'unidade_origem_id' => $dados['unidade_origem_id'],
                'unidade_destino_id' => $dados['unidade_destino_id'],
                'tipo_deslocamento' => $dados['tipo_deslocamento'],
                'numero_chamado' => $dados['numero_chamado'] ?? null,
                'motivo' => $dados['motivo'],
                'saida_em' => $dados['saida_em'],
            ]);

            $registroBloqueado->save();

            $colaborador = Colaboradores::query()
                ->where('id_colab', $registroBloqueado->id_colab)
                ->lockForUpdate()
                ->firstOrFail();

            $this->sincronizarUnidadeExercicio(
                $colaborador,
                (int) $dados['unidade_origem_id']
            );

            DeslocamentoHistorico::create([
                'deslocamento_id' => $registroBloqueado->id,
                'usuario_id' => auth()->id(),
                'acao' => 'edicao',
                'descricao' => 'Deslocamento atualizado.',
                'dados' => [
                    'antes' => $dadosAnteriores,
                    'depois' => $dados,
                ],
            ]);
        });

        return redirect()
            ->route('deslocamentos.index')
            ->with('success', 'Deslocamento atualizado com sucesso.');
    }

    /**
     * Exclui um deslocamento do próprio colaborador.
     */
    public function destroy(int $id)
    {
        $registro = $this->localizarRegistro($id);

        DB::transaction(function () use ($registro) {
            $registroBloqueado = DeslocamentoRegistro::query()
                ->where('usuario_id', auth()->id())
                ->where('id_colab', $registro->id_colab)
                ->lockForUpdate()
                ->findOrFail($registro->id);

            $colaborador = Colaboradores::query()
                ->where('id_colab', $registroBloqueado->id_colab)
                ->lockForUpdate()
                ->firstOrFail();

            $origemAnterior = (int) $registroBloqueado->unidade_origem_id;

            DeslocamentoHistorico::create([
                'deslocamento_id' => $registroBloqueado->id,
                'usuario_id' => auth()->id(),
                'acao' => 'exclusao',
                'descricao' => 'Deslocamento excluído.',
                'dados' => [
                    'unidade_origem_id' => $registroBloqueado->unidade_origem_id,
                    'unidade_destino_id' => $registroBloqueado->unidade_destino_id,
                    'tipo_deslocamento' => $registroBloqueado->tipo_deslocamento,
                    'numero_chamado' => $registroBloqueado->numero_chamado,
                    'motivo' => $registroBloqueado->motivo,
                    'saida_em' => $registroBloqueado->saida_em?->toDateTimeString(),
                ],
            ]);

            $registroBloqueado->delete();

            $this->sincronizarUnidadeExercicio(
                $colaborador,
                $origemAnterior
            );
        });

        return redirect()
            ->route('deslocamentos.index')
            ->with('success', 'Deslocamento excluído com sucesso.');
    }

    /**
     * Recalcula a unidade de exercício pelo deslocamento mais recente.
     *
     * Se não restar nenhum deslocamento, utiliza a origem informada
     * como unidade de referência.
     */
    private function sincronizarUnidadeExercicio(
        Colaboradores $colaborador,
        int $unidadeFallback
    ): void {
        $ultimoDeslocamento = DeslocamentoRegistro::query()
            ->where('id_colab', $colaborador->id_colab)
            ->orderByDesc('saida_em')
            ->orderByDesc('id')
            ->first();

        $colaborador->id_unidade_exercicio = $ultimoDeslocamento
            ? $ultimoDeslocamento->unidade_destino_id
            : $unidadeFallback;

        $colaborador->save();
    }
}
