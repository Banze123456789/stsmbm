<?php

namespace App\Http\Controllers;

use App\Models\Paciente;
use App\Models\Operadora;
use App\Models\Siaracacor;
use App\Models\Unidade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PacienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function buscapaciente()
    {
        return view('paciente.index');
    }

    public function retornobuscapaciente(Request $request)
    {
        $busca = trim((string) $request->valor);

        /*
        |--------------------------------------------------------------------------
        | LOCALIZA OS PACIENTES PELO CRITÉRIO INFORMADO
        |--------------------------------------------------------------------------
        |
        | A busca continua funcionando da mesma forma:
        | - CNS
        | - CPF
        | - Nome
        |
        | A diferença é que, depois de encontrar os registros, todos passam
        | pela resolução da indexação para que um paciente unificado não
        | apareça duplicado.
        |
        */

        $idsEncontrados = collect();

        if (is_numeric($busca) && strlen($busca) > 11) {

            /*
            |------------------------------------------------------------------
            | CNS NO CADASTRO PRINCIPAL
            |------------------------------------------------------------------
            */

            $idsCns = Paciente::query()
                ->whereRaw(
                    "regexp_replace(COALESCE(cartaosus, ''), '\\D', '', 'g') LIKE ?",
                    ['%' . preg_replace('/\D+/', '', $busca) . '%']
                )
                ->pluck('idpaciente');

            $idsEncontrados = $idsEncontrados->merge($idsCns);

            /*
            |------------------------------------------------------------------
            | CNS PRESERVADO NA INDEXAÇÃO
            |------------------------------------------------------------------
            */

            $cns = preg_replace('/\D+/', '', $busca);

            $idsIdentificadores = DB::table('pacientes_identificadores')
                ->where('tipo', 'CNS')
                ->whereRaw(
                    "regexp_replace(COALESCE(valor, ''), '\\D', '', 'g') LIKE ?",
                    ['%' . $cns . '%']
                )
                ->pluck('idpaciente');

            $idsEncontrados = $idsEncontrados->merge($idsIdentificadores);

        } elseif (!is_numeric($busca)) {

            /*
            |------------------------------------------------------------------
            | NOME
            |------------------------------------------------------------------
            */

            $idsNome = Paciente::query()
                ->where('paciente', 'ILIKE', '%' . $busca . '%')
                ->pluck('idpaciente');

            $idsEncontrados = $idsEncontrados->merge($idsNome);

        } elseif (strlen($busca) <= 11 && is_numeric($busca)) {

            /*
            |------------------------------------------------------------------
            | CPF
            |------------------------------------------------------------------
            */

            $cpf = preg_replace('/\D+/', '', $busca);

            $idsCpf = Paciente::query()
                ->whereRaw(
                    "regexp_replace(COALESCE(cpf, ''), '\\D', '', 'g') LIKE ?",
                    ['%' . $cpf . '%']
                )
                ->pluck('idpaciente');

            $idsEncontrados = $idsEncontrados->merge($idsCpf);

        }

        /*
        |--------------------------------------------------------------------------
        | SE NÃO ENCONTROU NADA
        |--------------------------------------------------------------------------
        */

        $idsEncontrados = $idsEncontrados
            ->filter()
            ->unique()
            ->values();

        if ($idsEncontrados->isEmpty()) {
            $pacientes = collect();

            return view('paciente.index', compact('pacientes'));
        }

        /*
        |--------------------------------------------------------------------------
        | RESOLVE A INDEXAÇÃO
        |--------------------------------------------------------------------------
        |
        | Se o registro estiver em pacientes_unificacoes, sobe até chegar
        | ao paciente principal.
        |
        | Se o paciente nunca foi indexado, o próprio idpaciente permanece.
        |
        | O limite de 10 níveis evita qualquer possibilidade de loop caso
        | exista uma inconsistência na cadeia de unificações.
        |
        */

        $idsPrincipais = collect();

        foreach ($idsEncontrados as $idPaciente) {

            $idAtual = (int) $idPaciente;

            for ($i = 0; $i < 10; $i++) {

                $unificacao = DB::table('pacientes_unificacoes')
                    ->where(
                        'idpaciente_unificado',
                        $idAtual
                    )
                    ->whereNull('desfeito_at')
                    ->orderByDesc('created_at')
                    ->first();

                if (!$unificacao) {
                    break;
                }

                if (
                    (int) $unificacao->idpaciente_principal ===
                    (int) $idAtual
                ) {
                    break;
                }

                $idAtual = (int) $unificacao->idpaciente_principal;
            }

            $idsPrincipais->push($idAtual);
        }

        /*
        |--------------------------------------------------------------------------
        | REMOVE DUPLICIDADES
        |--------------------------------------------------------------------------
        |
        | Exemplo:
        |
        | CNS atual  -> paciente principal 100
        | CNS antigo -> paciente unificado 200 -> principal 100
        |
        | Os dois acabam no ID 100 e apenas uma linha será exibida.
        |
        */

        $idsPrincipais = $idsPrincipais
            ->filter()
            ->unique()
            ->values();

        /*
        |--------------------------------------------------------------------------
        | RECUPERA OS PACIENTES PRINCIPAIS
        |--------------------------------------------------------------------------
        */

        $pacientes = Paciente::query()
            ->join(
                'unidades',
                'pacientes.idunidade',
                '=',
                'unidades.idunidade'
            )
            ->whereIn(
                'pacientes.idpaciente',
                $idsPrincipais
            )
            ->select(
                'pacientes.*',
                'unidades.unidade'
            )
            ->orderBy('pacientes.paciente')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | SE O PRINCIPAL ESTIVER MARCADO COMO APAGADO
        |--------------------------------------------------------------------------
        |
        | Mantemos a regra da pesquisa atual sem eliminar pacientes que
        | não passaram pela indexação. A resolução acima já garantiu que,
        | quando existe unificação válida, o resultado aponta para o
        | cadastro principal.
        |
        */

        return view(
            'paciente.index',
            compact('pacientes')
        );
    }

    public function index($request)
    {
        // dd($request);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $operadoras = Operadora::orderBy('operadora')->get();

        $siaracacors = Siaracacor::orderBy('siaracacordc')->get();

        $return = $request->get('return');

        return view(
            'paciente.create',
            compact(
                'operadoras',
                'siaracacors',
                'return'
            )
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | CPF
        |--------------------------------------------------------------------------
        | No cadastro o CPF fica livre para digitação, porém não pode ser
        | gravado se já existir outro paciente com o mesmo CPF.
        */

        $cpf = preg_replace('/\D+/', '', (string) $request->input('cpf'));

        if ($cpf !== '') {

            $cpfExiste = Paciente::query()
                ->whereRaw(
                    "regexp_replace(COALESCE(cpf, ''), '\\D', '', 'g') = ?",
                    [$cpf]
                )
                ->exists();

            if ($cpfExiste) {

                return back()
                    ->withInput()
                    ->withErrors([
                        'cpf' => 'Já existe um paciente cadastrado com este CPF.'
                    ]);
            }
        }

        $dados = $request->except([
            '_token',
            'return',
            'unidade'
        ]);

        $dados['cpf'] = $cpf !== '' ? $cpf : null;

        $dados['idsisconfig'] = Auth::user()->idsisconfig;

        if (empty($dados['idunidade'])) {
            $dados['idunidade'] = Auth::user()->idunidade;
        }

        $paciente = Paciente::create($dados);

        if ($request->filled('return')) {
            return redirect(
                $request->return . '?idpaciente=' . $paciente->idpaciente
            )->with(
                'success',
                'Paciente cadastrado com sucesso!'
            );
        }

        return redirect()
            ->route('buscapaciente')
            ->with(
                'success',
                'Paciente cadastrado com sucesso!'
            );
    }

    /**
     * Display the specified resource.
     */
    public function show(Paciente $paciente)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Paciente $paciente)
    {
        $paciente = Paciente::leftJoin(
            'unidades',
            'pacientes.idunidade',
            '=',
            'unidades.idunidade'
        )
        ->leftJoin(
            'siaracacor',
            'pacientes.siaracacorid',
            '=',
            'siaracacor.siaracacorid'
        )
        ->leftJoin(
            'operadoras',
            'pacientes.idoperadora',
            '=',
            'operadoras.idoperadora'
        )
        ->where(
            'pacientes.idpaciente',
            $paciente->idpaciente
        )
        ->select(
            'pacientes.*',
            'unidades.unidade as unidade'
        )
        ->first();

        $operadoras = Operadora::orderBy('operadora')->get();

        $siaracacors = Siaracacor::orderBy('siaracacordc')->get();

        $return = $request->get('return');

        return view(
            'paciente.edit',
            compact(
                'paciente',
                'operadoras',
                'siaracacors',
                'return'
            )
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Paciente $paciente)
    {
        /*
         * --------------------------------------------------------------------------
         * CPF
         * --------------------------------------------------------------------------
         * Se o paciente já possui CPF, ele continua somente leitura e o valor
         * original é preservado.
         *
         * Se o CPF estiver vazio, permite preencher na edição, mas nunca permite
         * gravar um CPF que já pertença a outro paciente.
         */

        $cpfAtual = preg_replace('/\D+/', '', (string) $paciente->cpf);
        $cpfInformado = preg_replace('/\D+/', '', (string) $request->input('cpf'));

        if ($cpfAtual === '') {
            if ($cpfInformado !== '') {
                $cpfExiste = Paciente::query()
                    ->whereRaw(
                        "regexp_replace(COALESCE(cpf, ''), '\\D', '', 'g') = ?",
                        [$cpfInformado]
                    )
                    ->where('idpaciente', '!=', $paciente->idpaciente)
                    ->exists();

                if ($cpfExiste) {
                    return back()
                        ->withInput()
                        ->with('cpf_duplicado', 'Já existe um paciente cadastrado com este CPF.');
                }

                $cpfParaGravar = $cpfInformado;
            } else {
                $cpfParaGravar = null;
            }
        } else {
            $cpfParaGravar = $paciente->cpf;
        }

        $dados = $request->except([
            '_token',
            '_method',
            'unidade',
            'cpf'
        ]);

        $dados['cpf'] = $cpfParaGravar;

        $paciente->update($dados);

        $paciente->refresh();

        if ($request->filled('return')) {
            return redirect()->route(
                $request->return,
                [
                    'idpaciente' => $paciente->idpaciente
                ]
            )->with(
                'success',
                'Paciente atualizado com sucesso!'
            );
        }

        return redirect()
            ->route('buscapaciente')
            ->with(
                'success',
                'Paciente atualizado com sucesso!'
            );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Paciente $paciente)
    {
        //
    }

    /**
     * Verifica se o CPF informado já está cadastrado.
     */
    public function verificarCpf(Request $request)
    {
        $cpf = preg_replace('/\D+/', '', (string) $request->input('cpf'));

        if (strlen($cpf) !== 11) {
            return response()->json([
                'existe' => false,
                'nome' => null,
            ]);
        }

        $idPaciente = $request->input('idpaciente');

        $paciente = Paciente::query()
            ->whereRaw(
                "regexp_replace(COALESCE(cpf, ''), '\\D', '', 'g') = ?",
                [$cpf]
            )
            ->when(
                !empty($idPaciente),
                function ($query) use ($idPaciente) {
                    $query->where('idpaciente', '!=', $idPaciente);
                }
            )
            ->select('idpaciente', 'paciente')
            ->first();

        return response()->json([
            'existe' => (bool) $paciente,
            'nome' => $paciente?->paciente,
        ]);
    }

    public function buscarunidade(Request $request)
    {
        $term = $request->get('term');

        $unidades = DB::table('unidades')
            ->where(
                'unidade',
                'ILIKE',
                '%' . $term . '%'
            )
            ->limit(10)
            ->get();

        $dados = [];

        foreach ($unidades as $u) {
            $dados[] = [
                'label' => $u->unidade,
                'value' => $u->unidade,
                'id' => $u->idunidade
            ];
        }

        return response()->json($dados);
    }

    public function pesquisar(Request $request)
    {
        $busca = trim($request->get('q'));

        $pacientes = Paciente::query()
            ->select(
                'idpaciente',
                'paciente',
                'cartaosus',
                'cpf',
                'datanascimento',
                'sexo'
            )
            ->when($busca, function ($query) use ($busca) {

                if (is_numeric($busca) && strlen($busca) > 11) {

                    $query->where(
                        'cartaosus',
                        'ILIKE',
                        "%{$busca}%"
                    );

                } elseif (is_numeric($busca)) {

                    $query->where(
                        'cpf',
                        'ILIKE',
                        "%{$busca}%"
                    );

                } else {

                    $query->where(
                        'paciente',
                        'ILIKE',
                        "%{$busca}%"
                    );
                }
            })
            ->orderBy('paciente')
            ->limit(20)
            ->get();

        return response()->json(
            $pacientes->map(function ($paciente) {

                return [
                    'id' => $paciente->idpaciente,
                    'text' => $paciente->paciente,
                    'paciente' => $paciente->paciente,
                    'sus' => $paciente->cartaosus,
                    'cpf' => $paciente->cpf,
                    'sexo' => $paciente->sexo,
                    'datanascimento' => $paciente->datanascimento,
                ];
            })
        );
    }

    public function buscarJson($id)
    {
        $paciente = Paciente::findOrFail($id);

        return response()->json([
            'id' => $paciente->idpaciente,
            'paciente' => $paciente->paciente,
            'sus' => $paciente->cartaosus,
            'cpf' => $paciente->cpf,
            'sexo' => $paciente->sexo,
            'datanascimento' => $paciente->datanascimento,
        ]);
    }
}
