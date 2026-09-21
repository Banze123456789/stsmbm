<?php

namespace App\Http\Controllers\AtividadesExternas;

use App\Http\Controllers\Controller;
use App\Models\AtividadesExternas\AtividadeExterna;
use App\Models\AtividadesExternas\AtividadeExternaColaborador;
use App\Models\Colaboradores;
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
         * Define se a atividade ainda pode ser editada ou excluída.
         * A regra é a mesma para as duas ações:
         * até 3 dias úteis após o lançamento.
         */
        $atividades->each(function ($atividade) {
            $atividade->pode_alterar = now()->lessThanOrEqualTo(
                $this->adicionarDiasUteis(
                    $atividade->created_at->copy(),
                    3
                )
            );
        });

        return view(
            'atividades_externas.index',
            compact('atividades')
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

        return view(
            'atividades_externas.create',
            compact('colaboradores')
        );
    }


    /**
     * Grava uma nova atividade externa.
     */
    public function store(Request $request)
    {
        $usuario = Auth::user();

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
                'nullable',
                'string',
                'required_if:tipo_atividade,Outros',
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
                'before_or_equal:today',
                function ($attribute, $value, $fail) {
                    $dataInformada = Carbon::parse($value)->startOfDay();
                    $dataMinima = $this->subtrairDiasUteis(
                        now()->startOfDay(),
                        3
                    );

                    if ($dataInformada->lt($dataMinima)) {
                        $fail(
                            'O lançamento permite somente a data atual ou até 3 dias úteis retroativos, sem contar sábados, domingos e feriados.'
                        );
                    }
                },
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
                'after:hora_saida_unidade',
            ],

            'hora_saida_local' => [
                'nullable',
                'date_format:H:i',
                'after_or_equal:hora_chegada_local',
            ],

            'origem_deslocamento' => [
                'nullable',
                'string',
                'in:Unidade,Residência,Outro local',
                'required_if:contabiliza_deslocamento,1',
            ],

            'origem_outro_local' => [
                'nullable',
                'string',
                'max:500',
                'required_if:origem_deslocamento,Outro local',
            ],

            'destino_deslocamento' => [
                'nullable',
                'string',
                'in:Unidade,Residência,Outro evento,Outro local,Não retorna',
                'required_if:contabiliza_deslocamento,1',
            ],

            'destino_outro_local' => [
                'nullable',
                'string',
                'max:500',
                'required_if:destino_deslocamento,Outro evento',
                'required_if:destino_deslocamento,Outro local',
            ],

            'hora_retorno_unidade' => [
                'nullable',
                'date_format:H:i',
                'after:hora_saida_local',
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
                $request->tipo_atividade === 'Outros'
                    ? $request->descricao_atividade
                    : null,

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

        // Permite edição somente até 3 dias úteis após o lançamento.
        $prazoEdicao = $this->adicionarDiasUteis(
            $atividade->created_at->copy(),
            3
        );

        if (now()->greaterThan($prazoEdicao)) {
            return redirect()
                ->route('atividades_externas.index')
                ->with(
                    'error',
                    'O prazo para editar esta atividade externa foi encerrado. A edição é permitida somente até 3 dias úteis após o lançamento, sem contar sábados, domingos e feriados.'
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

        // Permite atualização somente até 3 dias úteis após o lançamento.
        $prazoEdicao = $this->adicionarDiasUteis(
            $atividade->created_at->copy(),
            3
        );

        if (now()->greaterThan($prazoEdicao)) {
            return redirect()
                ->route('atividades_externas.index')
                ->with(
                    'error',
                    'O prazo para editar esta atividade externa foi encerrado. A edição é permitida somente até 3 dias úteis após o lançamento, sem contar sábados, domingos e feriados.'
                );
        }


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
                'nullable',
                'string',
                'required_if:tipo_atividade,Outros',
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
                'before_or_equal:today',
                function ($attribute, $value, $fail) {
                    $dataInformada = Carbon::parse($value)->startOfDay();
                    $dataMinima = $this->subtrairDiasUteis(
                        now()->startOfDay(),
                        3
                    );

                    if ($dataInformada->lt($dataMinima)) {
                        $fail(
                            'O lançamento permite somente a data atual ou até 3 dias úteis retroativos, sem contar sábados, domingos e feriados.'
                        );
                    }
                },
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
                'after:hora_saida_unidade',
            ],

            'hora_saida_local' => [
                'nullable',
                'date_format:H:i',
                'after_or_equal:hora_chegada_local',
            ],

            'origem_deslocamento' => [
                'nullable',
                'string',
                'in:Unidade,Residência,Outro local',
                'required_if:contabiliza_deslocamento,1',
            ],

            'origem_outro_local' => [
                'nullable',
                'string',
                'max:500',
                'required_if:origem_deslocamento,Outro local',
            ],

            'destino_deslocamento' => [
                'nullable',
                'string',
                'in:Unidade,Residência,Outro evento,Outro local,Não retorna',
                'required_if:contabiliza_deslocamento,1',
            ],

            'destino_outro_local' => [
                'nullable',
                'string',
                'max:500',
                'required_if:destino_deslocamento,Outro evento',
                'required_if:destino_deslocamento,Outro local',
            ],

            'hora_retorno_unidade' => [
                'nullable',
                'date_format:H:i',
                'after:hora_saida_local',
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
                $request->tipo_atividade === 'Outros'
                    ? $request->descricao_atividade
                    : null,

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

        // Permite exclusão somente até 3 dias úteis após o lançamento.
        $prazoExclusao = $this->adicionarDiasUteis(
            $atividade->created_at->copy(),
            3
        );

        if (now()->greaterThan($prazoExclusao)) {
            return redirect()
                ->route('atividades_externas.index')
                ->with(
                    'error',
                    'O prazo para excluir esta atividade externa foi encerrado. A exclusão é permitida somente até 3 dias úteis após o lançamento, sem contar sábados, domingos e feriados.'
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

    /**
     * Retorna os feriados considerados para a contagem dos prazos.
     *
     * Mantém a mesma relação de feriados já utilizada no sistema.
     */
    private function feriados(): array
    {
        return [
            '2026-01-01',
            '2026-04-21',
            '2026-05-01',
            '2026-09-07',
            '2026-10-12',
            '2026-11-02',
            '2026-11-15',
            '2026-11-20',
            '2026-12-25',
        ];
    }

    /**
     * Verifica se a data é um dia útil.
     */
    private function isDiaUtil(Carbon $data): bool
    {
        return !$data->isWeekend()
            && !in_array(
                $data->format('Y-m-d'),
                $this->feriados(),
                true
            );
    }

    /**
     * Soma dias úteis sem contar sábados, domingos e feriados.
     */
    private function adicionarDiasUteis(
        Carbon $data,
        int $dias
    ): Carbon {
        $resultado = $data->copy();
        $contador = 0;

        while ($contador < $dias) {
            $resultado->addDay();

            if ($this->isDiaUtil($resultado)) {
                $contador++;
            }
        }

        return $resultado;
    }

    /**
     * Subtrai dias úteis sem contar sábados, domingos e feriados.
     */
    private function subtrairDiasUteis(
        Carbon $data,
        int $dias
    ): Carbon {
        $resultado = $data->copy();
        $contador = 0;

        while ($contador < $dias) {
            $resultado->subDay();

            if ($this->isDiaUtil($resultado)) {
                $contador++;
            }
        }

        return $resultado;
    }
}