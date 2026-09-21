<?php

namespace App\Http\Controllers\BancoDente;

use App\Http\Controllers\Controller;
use App\Models\BancoDente\BancoDente;
use App\Models\Paciente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BancoDenteController extends Controller
{
    /**
     * Lista os registros do Banco de Dentes
     * somente da unidade do usuário logado.
     */
    public function index(Request $request)
    {
        $idunidade = Auth::user()->idunidade;

        $query = BancoDente::with('paciente')
            ->where('idunidade', $idunidade);

        /*
         * Filtro por paciente.
         */
        if ($request->filled('paciente')) {
            $paciente = trim($request->paciente);

            $query->whereHas('paciente', function ($q) use ($paciente) {
                $q->where('paciente', 'ilike', '%' . $paciente . '%')
                    ->orWhere('cpf', 'ilike', '%' . $paciente . '%');
            });
        }

        /*
         * Filtro por data inicial.
         */
        if ($request->filled('data_inicial')) {
            $query->whereDate(
                'data_extracao',
                '>=',
                $request->data_inicial
            );
        }

        /*
         * Filtro por data final.
         */
        if ($request->filled('data_final')) {
            $query->whereDate(
                'data_extracao',
                '<=',
                $request->data_final
            );
        }

        /*
         * Filtro pelo TCLE.
         */
        if ($request->filled('tcle_pep')) {
            $query->where(
                'tcle_pep',
                $request->tcle_pep
            );
        }

        $registros = $query
            ->orderByDesc('data_extracao')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view(
            'banco_dentes.index',
            compact('registros')
        );
    }

    /**
     * Abre a tela de cadastro.
     */
    public function create(Request $request)
    {
        $paciente = null;

        if ($request->filled('idpaciente')) {
            $paciente = Paciente::find($request->idpaciente);
        }

        return view(
            'banco_dentes.create',
            compact('paciente')
        );
    }

    /**
     * Salva um novo registro.
     */
    public function store(Request $request)
    {
        $request->validate([
            'idpaciente' => [
                'required',
                'integer',
            ],

            'data_extracao' => [
                'required',
                'date',
            ],

            'dentes_extraidos' => [
                'required',
                'string',
            ],

            'tcle_pep' => [
                'required',
                'boolean',
            ],

            'observacoes' => [
                'nullable',
                'string',
            ],
        ], [
            'idpaciente.required' =>
                'Selecione o paciente.',

            'data_extracao.required' =>
                'Informe a data da extração.',

            'data_extracao.date' =>
                'Informe uma data válida.',

            'dentes_extraidos.required' =>
                'Informe os dentes extraídos.',

            'tcle_pep.required' =>
                'Informe se o TCLE foi registrado no PEP.',
        ]);

        /*
         * Garante que o paciente informado realmente existe.
         */
        $paciente = Paciente::findOrFail(
            $request->idpaciente
        );

        /*
         * A unidade vem sempre do usuário logado.
         * Nunca recebemos idunidade pelo formulário.
         */
        BancoDente::create([
            'idunidade' => Auth::user()->idunidade,

            'idpaciente' => $paciente->idpaciente,

            'data_extracao' => $request->data_extracao,

            'dentes_extraidos' =>
                trim($request->dentes_extraidos),

            'tcle_pep' => $request->boolean('tcle_pep'),

            'observacoes' =>
                $request->filled('observacoes')
                    ? trim($request->observacoes)
                    : null,
        ]);

        return redirect()
            ->route('banco-dentes.index')
            ->with(
                'success',
                'Registro do Banco de Dentes cadastrado com sucesso.'
            );
    }

    /**
     * Abre a tela de edição.
     */
    public function edit(BancoDente $bancoDente)
    {
        /*
         * O usuário somente pode editar
         * registros da própria unidade.
         */
        if (
            $bancoDente->idunidade
            != Auth::user()->idunidade
        ) {
            abort(403);
        }

        $bancoDente->load('paciente');

        return view(
            'banco_dentes.edit',
            compact('bancoDente')
        );
    }

    /**
     * Atualiza um registro existente.
     */
    public function update(
        Request $request,
        BancoDente $bancoDente
    ) {
        /*
         * Impede alteração de registros
         * pertencentes a outra unidade.
         */
        if (
            $bancoDente->idunidade
            != Auth::user()->idunidade
        ) {
            abort(403);
        }

        $request->validate([
            'idpaciente' => [
                'required',
                'integer',
            ],

            'data_extracao' => [
                'required',
                'date',
            ],

            'dentes_extraidos' => [
                'required',
                'string',
            ],

            'tcle_pep' => [
                'required',
                'boolean',
            ],

            'observacoes' => [
                'nullable',
                'string',
            ],
        ], [
            'idpaciente.required' =>
                'Selecione o paciente.',

            'data_extracao.required' =>
                'Informe a data da extração.',

            'data_extracao.date' =>
                'Informe uma data válida.',

            'dentes_extraidos.required' =>
                'Informe os dentes extraídos.',

            'tcle_pep.required' =>
                'Informe se o TCLE foi registrado no PEP.',
        ]);

        /*
         * Garante que o paciente informado existe.
         */
        $paciente = Paciente::findOrFail(
            $request->idpaciente
        );

        /*
         * Não alteramos idunidade.
         */
        $bancoDente->update([
            'idpaciente' => $paciente->idpaciente,

            'data_extracao' => $request->data_extracao,

            'dentes_extraidos' =>
                trim($request->dentes_extraidos),

            'tcle_pep' => $request->boolean('tcle_pep'),

            'observacoes' =>
                $request->filled('observacoes')
                    ? trim($request->observacoes)
                    : null,
        ]);

        return redirect()
            ->route('banco-dentes.index')
            ->with(
                'success',
                'Registro do Banco de Dentes atualizado com sucesso.'
            );
    }

    /**
     * Exclui um registro.
     */
    public function destroy(BancoDente $bancoDente)
    {
        /*
         * Impede exclusão de registros
         * pertencentes a outra unidade.
         */
        if (
            $bancoDente->idunidade
            != Auth::user()->idunidade
        ) {
            abort(403);
        }

        $bancoDente->delete();

        return redirect()
            ->route('banco-dentes.index')
            ->with(
                'success',
                'Registro do Banco de Dentes excluído com sucesso.'
            );
    }

    /**
     * Busca pacientes para o cadastro do Banco de Dentes.
     *
     * Permite pesquisar por:
     * - Nome
     * - CPF
     * - CNS
     */
    public function buscarPaciente(Request $request)
    {
        $termo = trim(
            $request->get('term', '')
        );

        if ($termo === '') {
            return response()->json([]);
        }

        $pacientes = Paciente::query()
            ->select([
                'idpaciente',
                'paciente',
                'datanascimento',
                'cpf',
                'cartaosus',
            ])
            ->where(function ($query) use ($termo) {
                $query->where(
                    'paciente',
                    'ilike',
                    '%' . $termo . '%'
                )
                ->orWhere(
                    'cpf',
                    'ilike',
                    '%' . $termo . '%'
                )
                ->orWhere(
                    'cartaosus',
                    'ilike',
                    '%' . $termo . '%'
                );
            })
            ->where(function ($query) {
                $query->whereNull('apagado')
                    ->orWhere('apagado', false)
                    ->orWhere('apagado', 0);
            })
            ->orderBy('paciente')
            ->limit(20)
            ->get();

        return response()->json(
            $pacientes->map(function ($paciente) {
                return [
                    'id' => $paciente->idpaciente,

                    'label' =>
                        $paciente->paciente,

                    'value' =>
                        $paciente->paciente,

                    'idpaciente' =>
                        $paciente->idpaciente,

                    'paciente' =>
                        $paciente->paciente,

                    'datanascimento' =>
                        $paciente->datanascimento,

                    'cpf' =>
                        $paciente->cpf,

                    'cartaosus' =>
                        $paciente->cartaosus,
                ];
            })
        );
    }

    /**
     * Retorna os dados de um paciente selecionado.
     */
    public function paciente($idpaciente)
    {
        $paciente = Paciente::query()
            ->select([
                'idpaciente',
                'paciente',
                'datanascimento',
                'cpf',
                'cartaosus',
            ])
            ->findOrFail($idpaciente);

        return response()->json([
            'idpaciente' =>
                $paciente->idpaciente,

            'paciente' =>
                $paciente->paciente,

            'datanascimento' =>
                $paciente->datanascimento,

            'cpf' =>
                $paciente->cpf,

            'cartaosus' =>
                $paciente->cartaosus,
        ]);
    }
}