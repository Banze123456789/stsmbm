<?php


namespace App\Services\Pse;


use App\Models\Colaboradores;
use App\Models\Escola;
use App\Models\Paciente;
use App\Models\Pse\PseAvaliacao;
use App\Models\Pse\PseAvaliacaoCarie;
use App\Models\Pse\PseAvaliacaoPeriodontal;
use App\Models\Pse\PseEsb;
use App\Events\PseAtualizados;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class PseService
{


    public function listar(array $filtros = [])
    {

        $query = PseAvaliacao::with([
                'paciente',
                'escola',
                'colaborador',
                'carie',
                'periodontal'
            ])

            ->where(
                'idunidade',
                Auth::user()->idunidade
            )

            ->where(
                'ativo',
                true
            );


        if (!empty($filtros['paciente'])) {

            $query->whereHas('paciente', function ($q) use ($filtros) {

                $q->where(
                    'paciente',
                    'ILIKE',
                    '%' . $filtros['paciente'] . '%'
                );

            });

        }



        if (!empty($filtros['escola'])) {

            $query->whereHas('escola', function ($q) use ($filtros) {

                $q->where(function ($sub) use ($filtros) {

                    $sub->where(
                            'descricao',
                            'ILIKE',
                            '%' . $filtros['escola'] . '%'
                        )

                        ->orWhere(
                            'inep',
                            'ILIKE',
                            '%' . $filtros['escola'] . '%'
                        );

                });

            });

        }



        if (!empty($filtros['dentista'])) {

            $query->whereHas('colaborador', function ($q) use ($filtros) {

                $q->where(
                    'nome',
                    'ILIKE',
                    '%' . $filtros['dentista'] . '%'
                );

            });

        }



        if (!empty($filtros['tipo'])) {

            $query->where(
                'tipo',
                $filtros['tipo']
            );

        }



        if (!empty($filtros['periodo'])) {

            $query->where(
                'periodo',
                $filtros['periodo']
            );

        }



        if (!empty($filtros['risco'])) {

            $query->whereHas('carie', function ($q) use ($filtros) {

                $q->where(
                    'risco',
                    $filtros['risco']
                );

            });

        }



        if (!empty($filtros['data_inicial'])) {

            $query->whereDate(
                'data_avaliacao',
                '>=',
                $filtros['data_inicial']
            );

        }



        if (!empty($filtros['data_final'])) {

            $query->whereDate(
                'data_avaliacao',
                '<=',
                $filtros['data_final']
            );

        }



        return $query

            ->orderByDesc('data_avaliacao')

            ->orderByDesc('id')

            ->paginate(20)

            ->withQueryString();

    }



    public function escolas()
    {

        return Escola::where('ativo', true)

            ->orderBy('descricao')

            ->get();

    }



    public function dentistas($idcolaborador = null)
    {

        return Colaboradores::select(

                'id_colab',

                'nome',

                'nr_conselho'

            )

            ->where(function ($query) use ($idcolaborador) {


                $query->where(function ($q) {


                    $q->where('ativo', true)

                        ->where('codigo', 'like', '2232%')

                        ->where(
                            'id_unidade_exercicio',
                            Auth::user()->idunidade
                        );


                });



                if ($idcolaborador) {

                    $query->orWhere(
                        'id_colab',
                        $idcolaborador
                    );

                }


            })

            ->orderBy('nome')

            ->get();

    }



    public function buscar($id)
    {

        return PseAvaliacao::with([

                'paciente',

                'escola',

                'colaborador',

                'carie',

                'periodontal'

            ])

            ->where(
                'idunidade',
                Auth::user()->idunidade
            )

            ->findOrFail($id);

    }

    public function salvar(array $dados)
{

    DB::beginTransaction();


    try {


        // Valida regra de data do PSE
        $this->validarDataAvaliacao(
            $dados['data_avaliacao']
        );



        // Verifica se o paciente já possui avaliação na mesma data
        $avaliacaoExistente = PseAvaliacao::with([
                'paciente',
                'colaborador'
            ])

            ->where(
                'idunidade',
                Auth::user()->idunidade
            )

            ->where(
                'idpaciente',
                $dados['idpaciente']
            )

            ->whereDate(
                'data_avaliacao',
                $dados['data_avaliacao']
            )

            ->first();



        if ($avaliacaoExistente) {


            throw \Illuminate\Validation\ValidationException::withMessages([


                'idpaciente' => sprintf(

                    "O paciente %s já possui uma avaliação cadastrada nesta unidade.\n\nData: %s\nDentista: %s\nPeríodo: %s",

                    $avaliacaoExistente->paciente->paciente,

                    \Carbon\Carbon::parse(
                        $avaliacaoExistente->data_avaliacao
                    )->format('d/m/Y'),

                    $avaliacaoExistente->colaborador->nome ?? 'Não informado',

                    $avaliacaoExistente->periodo

                )

            ]);

        }




        $avaliacao = PseAvaliacao::create([


            'idunidade' => Auth::user()->idunidade,


            'idescola' => $dados['idescola'],


            'idcolaborador' => $dados['idcolaborador'],


            'idpaciente' => $dados['idpaciente'],


            'id_esb' => $dados['id_esb'],


            'tipo' => $dados['tipo'],


            'turma' => $dados['turma'],


            'periodo' => $dados['periodo'],


            'tcle' => $dados['tcle'],


            'realizou_triagem' => $dados['realizou_triagem'],


            'sangramento' => $dados['sangramento'],


            'pd' => $dados['pd'],


            'pp' => $dados['pp'],


            'todos_permanentes_perdidos' => $dados['todos_permanentes_perdidos'],


            'ca_boca' => $dados['ca_boca'],


            'condicao_oclusal' => $dados['condicao_oclusal'],


            'necessidade_protese' => $dados['necessidade_protese'],


            'risco' => null,


            'tecido_mole' => $dados['tecido_mole'],


            'verniz_fluor' => $dados['verniz_fluor'],


            'recebeu_art' => $dados['recebeu_art'],


            'qtd_art' => $dados['qtd_art'],


            'qtd_cariostatico' => $dados['qtd_cariostatico'],


            'qtd_selante' => $dados['qtd_selante'],


            'encaminhado_ubs' => $dados['encaminhado_ubs'],


            'ti_tc_escolar' => $dados['ti_tc_escolar'],


            'data_avaliacao' => $dados['data_avaliacao'],


            'idade_avaliacao' => $this->calcularIdadeAvaliacao(
                $dados['idpaciente'],
                $dados['data_avaliacao']
            ),


            'observacao' => $dados['observacao'] ?? null,


            'id_sisusuario' => Auth::id(),


            'ativo' => true


        ]);



        PseAvaliacaoCarie::create([


            'pse_avaliacao_id' => $avaliacao->id,


            'a'  => $dados['a'],

            'bd' => $dados['bd'],

            'bp' => $dados['bp'],

            'cd' => $dados['cd'],

            'cp' => $dados['cp'],

            'dd' => $dados['dd'],

            'dp' => $dados['dp'],

            'ed' => $dados['ed'],

            'ep' => $dados['ep'],

            'fd' => $dados['fd'],

            'fp' => $dados['fp'],

            'gd' => $dados['gd'],

            'gp' => $dados['gp'],


            'risco' => $this->calcularRisco($dados)

        ]);



        PseAvaliacaoPeriodontal::create([


            'pse_avaliacao_id' => $avaliacao->id,


            'dp16' => $dados['dp16'],

            'dp11' => $dados['dp11'],

            'dp24' => $dados['dp24'],

            'dp44' => $dados['dp44'],

            'dp31' => $dados['dp31'],

            'dp36' => $dados['dp36'],


            'p_perio' => $this->calcularPPerio($dados)

        ]);



        DB::commit();

        event(new PseAtualizados((int) Auth::user()->idunidade));


    } catch (\Exception $e) {


        DB::rollBack();


        throw $e;


    }

}
public function atualizar($id, array $dados)
{

    DB::beginTransaction();


    try {


        $avaliacao = PseAvaliacao::where(
                'idunidade',
                Auth::user()->idunidade
            )

            ->findOrFail($id);




        $avaliacao->update([


            'idescola' => $dados['idescola'],


            'idcolaborador' => $dados['idcolaborador'],


            'idpaciente' => $dados['idpaciente'],


            'id_esb' => $dados['id_esb'],


            'tipo' => $dados['tipo'],


            'turma' => $dados['turma'],


            'periodo' => $dados['periodo'],


            'tcle' => $dados['tcle'],


            'realizou_triagem' => $dados['realizou_triagem'],


            'sangramento' => $dados['sangramento'],


            'pd' => $dados['pd'],


            'pp' => $dados['pp'],


            'todos_permanentes_perdidos' => $dados['todos_permanentes_perdidos'],


            'ca_boca' => $dados['ca_boca'],


            'condicao_oclusal' => $dados['condicao_oclusal'],


            'necessidade_protese' => $dados['necessidade_protese'],


            'tecido_mole' => $dados['tecido_mole'],


            'verniz_fluor' => $dados['verniz_fluor'],


            'recebeu_art' => $dados['recebeu_art'],


            'qtd_art' => $dados['qtd_art'],


            'qtd_cariostatico' => $dados['qtd_cariostatico'],


            'qtd_selante' => $dados['qtd_selante'],


            'encaminhado_ubs' => $dados['encaminhado_ubs'],


            'ti_tc_escolar' => $dados['ti_tc_escolar'],


            'data_avaliacao' => $dados['data_avaliacao'],


            'idade_avaliacao' => $this->calcularIdadeAvaliacao(
                $dados['idpaciente'],
                $dados['data_avaliacao']
            ),


            'observacao' => $dados['observacao'] ?? null,


            'id_sisusuario' => Auth::id()


        ]);





        if ($avaliacao->carie) {


            $avaliacao->carie->update([


                'a'  => $dados['a'],

                'bd' => $dados['bd'],

                'bp' => $dados['bp'],

                'cd' => $dados['cd'],

                'cp' => $dados['cp'],

                'dd' => $dados['dd'],

                'dp' => $dados['dp'],

                'ed' => $dados['ed'],

                'ep' => $dados['ep'],

                'fd' => $dados['fd'],

                'fp' => $dados['fp'],

                'gd' => $dados['gd'],

                'gp' => $dados['gp'],


                'risco' => $this->calcularRisco($dados)

            ]);

        }





        if ($avaliacao->periodontal) {


            $avaliacao->periodontal->update([


                'dp16' => $dados['dp16'],

                'dp11' => $dados['dp11'],

                'dp24' => $dados['dp24'],

                'dp44' => $dados['dp44'],

                'dp31' => $dados['dp31'],

                'dp36' => $dados['dp36'],


                'p_perio' => $this->calcularPPerio($dados)

            ]);

        }





        DB::commit();

        event(new PseAtualizados((int) $avaliacao->idunidade));


    } catch (\Exception $e) {


        DB::rollBack();


        throw $e;


    }

}
public function inativar($id)
{

    DB::beginTransaction();


    try {


        $avaliacao = PseAvaliacao::where(
                'idunidade',
                Auth::user()->idunidade
            )

            ->findOrFail($id);



        $avaliacao->update([

            'ativo' => false,

            'id_sisusuario' => Auth::id()

        ]);



        DB::commit();

        event(new PseAtualizados((int) $avaliacao->idunidade));



    } catch (\Exception $e) {


        DB::rollBack();


        throw $e;


    }

}




/**
 * Calcula a idade do paciente na data em que a avaliação foi realizada.
 */
protected function calcularIdadeAvaliacao($idpaciente, $dataAvaliacao): ?int
{

    $paciente = Paciente::find($idpaciente);



    if (
        !$paciente ||
        !$paciente->datanascimento ||
        !$dataAvaliacao
    ) {

        return null;

    }



    return Carbon::parse($paciente->datanascimento)

        ->diffInYears(
            Carbon::parse($dataAvaliacao)
        );

}





protected function calcularRisco(array $dados): ?string
{

    $risco = null;



    $campos = [

        'a',
        'bd',
        'bp',
        'cd',
        'cp',
        'dd',
        'dp',
        'ed',
        'ep',
        'fd',
        'fp',
        'gd',
        'gp'

    ];



    foreach ($campos as $campo) {


        if (
            !empty($dados[$campo]) &&
            $dados[$campo] > 0
        ) {


            $risco = strtoupper($campo);


        }


    }



    return $risco;

}





protected function calcularPPerio(array $dados): string
{

    $valores = [

        $dados['dp16'] ?? '0',

        $dados['dp11'] ?? '0',

        $dados['dp24'] ?? '0',

        $dados['dp44'] ?? '0',

        $dados['dp31'] ?? '0',

        $dados['dp36'] ?? '0',

    ];



    $prioridade = [

        '0' => 0,

        '1' => 1,

        '2' => 2,

        'B' => 3,

        '6' => 4,

        '8' => 5

    ];



    $resultado = '0';



    foreach ($valores as $valor) {


        if ($valor === 'X') {

            continue;

        }



        if (
            isset($prioridade[$valor]) &&
            $prioridade[$valor] > $prioridade[$resultado]
        ) {


            $resultado = $valor;


        }


    }



    return $resultado;

}





public function pesquisarEscolas(string $texto)
{

    return Escola::query()


        ->where('ativo', true)


        ->where(function ($query) use ($texto) {


            $query->where(
                    'descricao',
                    'ILIKE',
                    "%{$texto}%"
                )

                ->orWhere(
                    'inep',
                    'ILIKE',
                    "%{$texto}%"
                );


        })


        ->orderBy('descricao')


        ->limit(20)


        ->get([

            'id',

            'descricao',

            'inep'

        ]);

}





protected function validarDataAvaliacao(string $data): void
{

    $dataAvaliacao = Carbon::parse($data)->startOfDay();


    $hoje = Carbon::now()->startOfDay();



    if ($dataAvaliacao->greaterThan($hoje)) {


        throw \Illuminate\Validation\ValidationException::withMessages([

            'data_avaliacao' => 
                'Não é permitido lançar uma avaliação com data futura.'

        ]);


    }



    $mesAnterior = $hoje->copy()->subMonth();



    if (
        $dataAvaliacao->month == $mesAnterior->month &&
        $dataAvaliacao->year == $mesAnterior->year
    ) {


        $quintoDiaUtil = $this->calcularQuintoDiaUtil(
            $hoje->copy()->startOfMonth()
        );



        if ($hoje->greaterThan($quintoDiaUtil)) {


            throw \Illuminate\Validation\ValidationException::withMessages([

                'data_avaliacao' =>
                    'O prazo para lançamento de avaliações do mês anterior encerrou no 5º dia útil.'

            ]);


        }


    }

}





protected function calcularQuintoDiaUtil($dataInicio)
{

    $contador = 0;


    $data = $dataInicio->copy();



    while ($contador < 5) {


        if (!$data->isWeekend()) {


            $contador++;


        }



        if ($contador < 5) {


            $data->addDay();


        }


    }



    return $data;

}


}