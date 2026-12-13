<?php

namespace App\Http\Controllers\AtividadesExternas;

use App\Http\Controllers\Controller;
use App\Models\AtividadesExternas\AtividadeExterna;
use App\Models\AtividadesExternas\AtividadeExternaColaborador;
use App\Models\Colaboradores;
use App\Services\AtividadesExternas\PrazoAtividadeExternaService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AtividadeExternaController extends Controller
{
    /**
     * Lista as atividades externas da unidade do usuário logado.
     */
    public function index()
    {
        $usuario = Auth::user();

        $atividades = AtividadeExterna::query()
            ->where('unidade_id', $usuario->idunidade)
            ->with([
                'usuario',
                'participantes.colaborador' => function ($query) {
                    $query
                        ->leftJoin(
                            'cbo',
                            'colaboradores.codigo',
                            '=',
                            'cbo.codigo'
                        )
                        ->leftJoin(
                            'funcoes_colaboradores',
                            'colaboradores.id_funcao',
                            '=',
                            'funcoes_colaboradores.id_funcao'
                        )
                        ->select(
                            'colaboradores.*',
                            'cbo.descricao as cbo_descricao',
                            'funcoes_colaboradores.descricao as funcao_descricao'
                        );
                },
            ])
            ->orderByDesc('data')
            ->orderByDesc('id')
            ->get();

        /*
         * Os prazos de edição e exclusão são independentes e configuráveis.
         * Mantemos pode_alterar para compatibilidade com a listagem atual.
         */
        $servicoPrazo = app(PrazoAtividadeExternaService::class);

        $atividades->each(function ($atividade) use ($servicoPrazo) {
            $dataAtividade = Carbon::parse($atividade->data);

            $atividade->pode_editar = $servicoPrazo->podeEditar($dataAtividade);
            $atividade->pode_excluir = $servicoPrazo->podeExcluir($dataAtividade);
            $atividade->pode_alterar = $atividade->pode_editar || $atividade->pode_excluir;
        });

        $configuracao = $servicoPrazo->configuracao();

        return view(
            'atividades_externas.index',
            compact('atividades', 'configuracao')
        );
    }


    /**
     * Formulário para cadastrar uma nova atividade externa.
     */
    public function create()
    {
        $usuario = Auth::user();

        $colaboradores = Colaboradores::query()
            ->where('colaboradores.id_unidade_exercicio', $usuario->idunidade)
            ->where('colaboradores.ativo', true)
            ->leftJoin(
                'cbo',
                'colaboradores.codigo',
                '=',
                'cbo.codigo'
            )
            ->leftJoin(
                'funcoes_colaboradores',
                'colaboradores.id_funcao',
                '=',
                'funcoes_colaboradores.id_funcao'
            )
            ->select(
                'colaboradores.id_colab',
                'colaboradores.nome',
                'colaboradores.codigo',
                'cbo.descricao as cbo_descricao',
                'funcoes_colaboradores.descricao as funcao_descricao'
            )
            ->orderBy('colaboradores.nome')
            ->get();

        $configuracao = app(PrazoAtividadeExternaService::class)->configuracao();

        return view(
            'atividades_externas.create',
            compact('colaboradores', 'configuracao')
        );
    }


    /**
     * Grava uma nova atividade externa.
     */
    public function store(Request $request)
    {
        $usuario = Auth::user();

        $dataMinimaCadastro = app(PrazoAtividadeExternaService::class)
            ->dataMinimaCadastro()
            ->format('Y-m-d');

        $request->validate([
            'tipo_atividade' => [
                'required',
                'string',
                'max:50',
            ],

            'modalidade' => [
                'required',
                'in:Online,Presencial',
            ],

            'endereco_evento' => [
                'nullable',
                'string',
                'max:500',
                'required_if:modalidade,Presencial',
            ],

            'descricao_atividade' => [
                'required',
                'string',
                'max:255',
            ],

            'instituicao_responsavel' => [
                'required',
                'string',
                'max:50',
            ],

            'outra_instituicao' => [
                'nullable',
                'string',
                'required_if:instituicao_responsavel,Outros',
            ],

            'data' => [
                'required',
                'date',
                'after_or_equal:' . $dataMinimaCadastro,
            ],

            'periodo' => [
                'required',
                'string',
                'max:20',
            ],

            'hora_inicio' => [
                'required',
                'date_format:H:i',
            ],

            'hora_fim' => [
                'required',
                'date_format:H:i',
                'after:hora_inicio',
            ],

            'contabiliza_deslocamento' => [
                'nullable',
                'boolean',
            ],

            'hora_saida_unidade' => [
                'nullable',
                'date_format:H:i',
            ],

            'hora_chegada_local' => [
                'nullable',
                'date_format:H:i',
            ],

            'hora_saida_local' => [
                'nullable',
                'date_format:H:i',
            ],

            'origem_deslocamento' => [
                'nullable',
                'string',
                'in:Unidade,Residência,Outro local',
            ],

            'origem_outro_local' => [
                'nullable',
                'string',
                'max:500',
            ],

            'destino_deslocamento' => [
                'nullable',
                'string',
                'in:Unidade,Residência,Outro evento,Outro local,Não retorna',
            ],

            'destino_outro_local' => [
                'nullable',
                'string',
                'max:500',
            ],

            'hora_retorno_unidade' => [
                'nullable',
                'date_format:H:i',
            ],

            'colaboradores' => [
                'required',
                'array',
                'min:1',
            ],

            'colaboradores.*' => [
                'required',
                'integer',
                'exists:colaboradores,id_colab',
            ],
        ]);


        /*
         * Garante que todos os colaboradores
         * pertencem à unidade do usuário.
         */
        $colaboradoresPermitidos = Colaboradores::query()
            ->whereIn(
                'id_colab',
                $request->input('colaboradores', [])
            )
            ->where(
                'id_unidade_exercicio',
                $usuario->idunidade
            )
            ->pluck('id_colab')
            ->toArray();


        if (
            count($colaboradoresPermitidos)
            !== count($request->input('colaboradores', []))
        ) {

            return back()
                ->withInput()
                ->withErrors([
                    'colaboradores' =>
                        'Um ou mais colaboradores selecionados não pertencem à sua unidade.'
                ]);
        }


        /*
         * Se não houver deslocamento,
         * limpa os horários de deslocamento.
         */
        $contabilizaDeslocamento =
            $request->boolean('contabiliza_deslocamento');


        /*
         * Validações adicionais dos horários de deslocamento.
         * Mantém os campos opcionais: somente valida quando informados.
         */
        if ($contabilizaDeslocamento) {
            $horaInicio = $request->hora_inicio;
            $horaFim = $request->hora_fim;
            $saidaOrigem = $request->hora_saida_unidade;
            $chegadaEvento = $request->hora_chegada_local;
            $saidaEvento = $request->hora_saida_local;
            $chegadaDestino = $request->hora_retorno_unidade;

            if ($saidaOrigem && $horaInicio && $saidaOrigem >= $horaInicio) {
                return back()->withInput()->withErrors([
                    'hora_saida_unidade' =>
                        'A hora de saída da origem deve ser anterior à hora de início da atividade.'
                ]);
            }

            if ($saidaOrigem && $horaFim && $saidaOrigem >= $horaFim) {
                return back()->withInput()->withErrors([
                    'hora_saida_unidade' =>
                        'A hora de saída da origem não pode ficar entre o início e o término da atividade.'
                ]);
            }

            if ($saidaOrigem && $chegadaEvento && $chegadaEvento < $saidaOrigem) {
                return back()->withInput()->withErrors([
                    'hora_chegada_local' =>
                        'A hora de chegada ao evento não pode ser anterior à hora de saída da origem.'
                ]);
            }

            if ($chegadaEvento && $saidaEvento && $saidaEvento < $chegadaEvento) {
                return back()->withInput()->withErrors([
                    'hora_saida_local' =>
                        'A hora de saída do evento não pode ser anterior à hora de chegada ao evento.'
                ]);
            }

            if ($saidaEvento && $chegadaDestino && $request->destino_deslocamento !== 'Não retorna' && $chegadaDestino <= $saidaEvento) {
                return back()->withInput()->withErrors([
                    'hora_retorno_unidade' =>
                        'A hora de chegada ao destino deve ser posterior à hora de saída do evento.'
                ]);
            }
        }


        $dados = [
            'unidade_id' => $usuario->idunidade,

            'idusuario' => Auth::id(),

            'tipo_atividade' =>
                $request->tipo_atividade,

            'modalidade' =>
                $request->modalidade,

            'endereco_evento' =>
                $request->modalidade === 'Presencial'
                    ? $request->endereco_evento
                    : null,

            'descricao_atividade' =>
                $request->descricao_atividade,

            'instituicao_responsavel' =>
                $request->instituicao_responsavel,

            'outra_instituicao' =>
                $request->instituicao_responsavel === 'Outros'
                    ? $request->outra_instituicao
                    : null,

            'data' =>
                $request->data,

            'periodo' =>
                $request->periodo,

            'hora_inicio' =>
                $request->hora_inicio,

            'hora_fim' =>
                $request->hora_fim,

            'contabiliza_deslocamento' =>
                $contabilizaDeslocamento,

            'hora_saida_unidade' =>
                $contabilizaDeslocamento
                    ? $request->hora_saida_unidade
                    : null,

            'hora_chegada_local' =>
                $contabilizaDeslocamento
                    ? $request->hora_chegada_local
                    : null,

            'hora_saida_local' =>
                $contabilizaDeslocamento
                    ? $request->hora_saida_local
                    : null,

            'origem_deslocamento' =>
                $contabilizaDeslocamento
                    ? $request->origem_deslocamento
                    : null,

            'origem_outro_local' =>
                $contabilizaDeslocamento &&
                $request->origem_deslocamento === 'Outro local'
                    ? $request->origem_outro_local
                    : null,

            'destino_deslocamento' =>
                $contabilizaDeslocamento
                    ? $request->destino_deslocamento
                    : null,

            'destino_outro_local' =>
                $contabilizaDeslocamento &&
                in_array(
                    $request->destino_deslocamento,
                    ['Outro evento', 'Outro local'],
                    true
                )
                    ? $request->destino_outro_local
                    : null,

            'retorno_unidade' =>
                $contabilizaDeslocamento
                    ? ($request->destino_deslocamento === 'Unidade' ? true : false)
                    : null,

            'hora_retorno_unidade' =>
                $contabilizaDeslocamento &&
                $request->destino_deslocamento !== 'Não retorna'
                    ? $request->hora_retorno_unidade
                    : null,
        ];


        try {
            DB::transaction(function () use (
                $dados,
                $colaboradoresPermitidos
            ) {

                $atividade = (new AtividadeExterna)->forceFill($dados);
                $atividade->save();


                foreach ($colaboradoresPermitidos as $colaboradorId) {

                    AtividadeExternaColaborador::create([
                        'atividade_externa_id' =>
                            $atividade->id,

                        'colaborador_id' =>
                            $colaboradorId,
                    ]);
                }
            });
        } catch (\Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Não foi possível gravar a atividade. Detalhe: ' . $e->getMessage());
        }


        return redirect()
            ->route('atividades_externas.index')
            ->with(
                'success',
                'Atividade externa registrada com sucesso.'
            );
    }


    /**
     * Exibe os detalhes da atividade externa.
     */
    public function show($id)
    {
        $usuario = Auth::user();

        $atividade = AtividadeExterna::query()
            ->where('id', $id)
            ->where('unidade_id', $usuario->idunidade)
            ->with([
                'unidade',
                'usuario',
            ])
            ->firstOrFail();


        /*
         * Carrega os participantes trazendo também
         * a descrição do CBO através de:
         *
         * colaboradores.codigo = cbo.codigo
         */
        $atividade->setRelation(
            'participantes',
            AtividadeExternaColaborador::query()
                ->where(
                    'atividade_externa_id',
                    $atividade->id
                )
                ->with([
                    'colaborador' => function ($query) {

                        $query
                            ->leftJoin(
                                'cbo',
                                'colaboradores.codigo',
                                '=',
                                'cbo.codigo'
                            )
                            ->leftJoin(
                                'funcoes_colaboradores',
                                'colaboradores.id_funcao',
                                '=',
                                'funcoes_colaboradores.id_funcao'
                            )
                            ->select(
                                'colaboradores.*',
                                'cbo.descricao as cbo_descricao',
                                'funcoes_colaboradores.descricao as funcao_descricao'
                            );
                    }
                ])
                ->get()
        );


        return view(
            'atividades_externas.show',
            compact('atividade')
        );
    }


    /**
     * Formulário para editar uma atividade externa.
     */
    public function edit($id)
    {
        $usuario = Auth::user();

        $atividade = AtividadeExterna::query()
            ->where('id', $id)
            ->where('unidade_id', $usuario->idunidade)
            ->with([
                'participantes',
            ])
            ->firstOrFail();

        // Prazo de edição configurável em dias úteis.
        $servicoPrazo = app(PrazoAtividadeExternaService::class);
        $prazoEdicao = $servicoPrazo->prazoEdicao(Carbon::parse($atividade->data));

        if (now()->greaterThan($prazoEdicao)) {
            return redirect()
                ->route('atividades_externas.index')
                ->with(
                    'error',
                    'O prazo para editar esta atividade externa foi encerrado conforme a configuração de prazos do módulo.'
                );
        }


        $colaboradores = Colaboradores::query()
            ->where('colaboradores.id_unidade_exercicio', $usuario->idunidade)
            ->where('colaboradores.ativo', true)
            ->leftJoin(
                'cbo',
                'colaboradores.codigo',
                '=',
                'cbo.codigo'
            )
            ->leftJoin(
                'funcoes_colaboradores',
                'colaboradores.id_funcao',
                '=',
                'funcoes_colaboradores.id_funcao'
            )
            ->select(
                'colaboradores.id_colab',
                'colaboradores.nome',
                'colaboradores.codigo',
                'cbo.descricao as cbo_descricao',
                'funcoes_colaboradores.descricao as funcao_descricao'
            )
            ->orderBy('colaboradores.nome')
            ->get();


        return view(
            'atividades_externas.edit',
            compact(
                'atividade',
                'colaboradores'
            )
        );
    }


    /**
     * Atualiza uma atividade externa.
     */
    public function update(Request $request, $id)
    {
        $usuario = Auth::user();

        $atividade = AtividadeExterna::query()
            ->where('id', $id)
            ->where('unidade_id', $usuario->idunidade)
            ->firstOrFail();

        // Prazo de edição configurável em dias úteis.
        $servicoPrazo = app(PrazoAtividadeExternaService::class);
        $prazoEdicao = $servicoPrazo->prazoEdicao(Carbon::parse($atividade->data));

        if (now()->greaterThan($prazoEdicao)) {
            return redirect()
                ->route('atividades_externas.index')
                ->with(
                    'error',
                    'O prazo para editar esta atividade externa foi encerrado conforme a configuração de prazos do módulo.'
                );
        }

        $dataMinimaCadastro = $servicoPrazo
            ->dataMinimaCadastro()
            ->format('Y-m-d');

        $request->validate([
            'tipo_atividade' => [
                'required',
                'string',
                'max:50',
            ],

            'modalidade' => [
                'required',
                'in:Online,Presencial',
            ],

            'endereco_evento' => [
                'nullable',
                'string',
                'max:500',
                'required_if:modalidade,Presencial',
            ],

            'descricao_atividade' => [
                'required',
                'string',
                'max:255',
            ],

            'instituicao_responsavel' => [
                'required',
                'string',
                'max:50',
            ],

            'outra_instituicao' => [
                'nullable',
                'string',
                'required_if:instituicao_responsavel,Outros',
            ],

            'data' => [
                'required',
                'date',
                'after_or_equal:' . $dataMinimaCadastro,
            ],

            'periodo' => [
                'required',
                'string',
                'max:20',
            ],

            'hora_inicio' => [
                'required',
                'date_format:H:i',
            ],

            'hora_fim' => [
                'required',
                'date_format:H:i',
                'after:hora_inicio',
            ],

            'contabiliza_deslocamento' => [
                'nullable',
                'boolean',
            ],

            'hora_saida_unidade' => [
                'nullable',
                'date_format:H:i',
            ],

            'hora_chegada_local' => [
                'nullable',
                'date_format:H:i',
            ],

            'hora_saida_local' => [
                'nullable',
                'date_format:H:i',
            ],

            'origem_deslocamento' => [
                'nullable',
                'string',
                'in:Unidade,Residência,Outro local',
            ],

            'origem_outro_local' => [
                'nullable',
                'string',
                'max:500',
            ],

            'destino_deslocamento' => [
                'nullable',
                'string',
                'in:Unidade,Residência,Outro evento,Outro local,Não retorna',
            ],

            'destino_outro_local' => [
                'nullable',
                'string',
                'max:500',
            ],

            'hora_retorno_unidade' => [
                'nullable',
                'date_format:H:i',
            ],

            'colaboradores' => [
                'required',
                'array',
                'min:1',
            ],

            'colaboradores.*' => [
                'required',
                'integer',
                'exists:colaboradores,id_colab',
            ],
        ]);


        /*
         * Garante que os colaboradores pertencem
         * à unidade do usuário.
         */
        $colaboradoresPermitidos = Colaboradores::query()
            ->whereIn(
                'id_colab',
                $request->input('colaboradores', [])
            )
            ->where(
                'id_unidade_exercicio',
                $usuario->idunidade
            )
            ->pluck('id_colab')
            ->toArray();


        if (
            count($colaboradoresPermitidos)
            !== count($request->input('colaboradores', []))
        ) {

            return back()
                ->withInput()
                ->withErrors([
                    'colaboradores' =>
                        'Um ou mais colaboradores selecionados não pertencem à sua unidade.'
                ]);
        }


        $contabilizaDeslocamento =
            $request->boolean('contabiliza_deslocamento');


        $atividade->forceFill([

            'tipo_atividade' =>
                $request->tipo_atividade,

            'modalidade' =>
                $request->modalidade,

            'endereco_evento' =>
                $request->modalidade === 'Presencial'
                    ? $request->endereco_evento
                    : null,

            'descricao_atividade' =>
                $request->descricao_atividade,

            'instituicao_responsavel' =>
                $request->instituicao_responsavel,

            'outra_instituicao' =>
                $request->instituicao_responsavel === 'Outros'
                    ? $request->outra_instituicao
                    : null,

            'data' =>
                $request->data,

            'periodo' =>
                $request->periodo,

            'hora_inicio' =>
                $request->hora_inicio,

            'hora_fim' =>
                $request->hora_fim,

            'contabiliza_deslocamento' =>
                $contabilizaDeslocamento,

            'hora_saida_unidade' =>
                $contabilizaDeslocamento
                    ? $request->hora_saida_unidade
                    : null,

            'hora_chegada_local' =>
                $contabilizaDeslocamento
                    ? $request->hora_chegada_local
                    : null,

            'hora_saida_local' =>
                $contabilizaDeslocamento
                    ? $request->hora_saida_local
                    : null,

            'origem_deslocamento' =>
                $contabilizaDeslocamento
                    ? $request->origem_deslocamento
                    : null,

            'origem_outro_local' =>
                $contabilizaDeslocamento &&
                $request->origem_deslocamento === 'Outro local'
                    ? $request->origem_outro_local
                    : null,

            'destino_deslocamento' =>
                $contabilizaDeslocamento
                    ? $request->destino_deslocamento
                    : null,

            'destino_outro_local' =>
                $contabilizaDeslocamento &&
                in_array(
                    $request->destino_deslocamento,
                    ['Outro evento', 'Outro local'],
                    true
                )
                    ? $request->destino_outro_local
                    : null,

            'retorno_unidade' =>
                $contabilizaDeslocamento
                    ? ($request->destino_deslocamento === 'Unidade' ? true : false)
                    : null,

            'hora_retorno_unidade' =>
                $contabilizaDeslocamento &&
                $request->destino_deslocamento !== 'Não retorna'
                    ? $request->hora_retorno_unidade
                    : null,
        ]);


        DB::transaction(function () use (
            $atividade,
            $colaboradoresPermitidos
        ) {

            /*
             * Remove somente os vínculos da atividade.
             * A atividade continua existindo.
             */
            AtividadeExternaColaborador::query()
                ->where(
                    'atividade_externa_id',
                    $atividade->id
                )
                ->delete();


            /*
             * Recria os participantes.
             */
            foreach ($colaboradoresPermitidos as $colaboradorId) {

                AtividadeExternaColaborador::create([
                    'atividade_externa_id' =>
                        $atividade->id,

                    'colaborador_id' =>
                        $colaboradorId,
                ]);
            }
        });


        return redirect()
            ->route('atividades_externas.index')
            ->with(
                'success',
                'Atividade externa atualizada com sucesso.'
            );
    }


    /**
     * Exclusão lógica da atividade externa.
     */
    public function destroy($id)
    {
        $usuario = Auth::user();

        $atividade = AtividadeExterna::query()
            ->where('id', $id)
            ->where('unidade_id', $usuario->idunidade)
            ->firstOrFail();

        // Prazo de exclusão configurável em dias úteis.
        $servicoPrazo = app(PrazoAtividadeExternaService::class);
        $prazoExclusao = $servicoPrazo->prazoExclusao(Carbon::parse($atividade->data));

        if (now()->greaterThan($prazoExclusao)) {
            return redirect()
                ->route('atividades_externas.index')
                ->with(
                    'error',
                    'O prazo para excluir esta atividade externa foi encerrado conforme a configuração de prazos do módulo.'
                );
        }


        /*
         * Soft Delete.
         * 
         * O registro não é removido fisicamente
         * do banco de dados.
         */
        $atividade->delete();


        return redirect()
            ->route('atividades_externas.index')
            ->with( 
                'success',
                'Atividade externa excluída com sucesso.'
            );
    }

}
