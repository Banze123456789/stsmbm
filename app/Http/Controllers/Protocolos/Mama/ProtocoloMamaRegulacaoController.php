<?php

namespace App\Http\Controllers\Protocolos\Mama;

use App\Http\Controllers\Controller;
use App\Models\Protocolos\Mama\ProtocoloMamaAcompanhamento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProtocoloMamaRegulacaoController extends Controller
{
    /**
     * Exibe a tela de Regulação do Protocolo de Mama.
     */
    public function index()
    {
        $usuario = Auth::user();

        $idUnidade = $usuario?->idunidade;

        /*
         * Médicos solicitantes ativos da unidade do usuário.
         *
         * A mesma regra utilizada no SIS20:
         * colaboradores.codigo = cbo.codigo
         */
        $medicos = DB::table('colaboradores')
            ->join(
                'cbo',
                'colaboradores.codigo',
                '=',
                'cbo.codigo'
            )
            ->where('colaboradores.ativo', true)
            ->where(
                'colaboradores.id_unidade_exercicio',
                $idUnidade
            )
            ->whereRaw(
                "UPPER(TRIM(COALESCE(cbo.descricao, ''))) LIKE ?",
                ['%MASTOLOG%']
            )
            ->select([
                'colaboradores.id_colab',
                'colaboradores.nome',
                'colaboradores.codigo',
                'cbo.descricao as especialidade',
            ])
            ->orderBy('colaboradores.nome')
            ->get();

        /*
         * Pacientes já inseridas no Protocolo de Mama
         * na unidade do usuário.
         */
        $acompanhamentos = ProtocoloMamaAcompanhamento::with([
            'paciente',
            'medicoSolicitante',
        ])
            ->where('ativo', true)
            ->where(
                'unidades_id',
                $idUnidade
            )
            ->orderByDesc('data_inicio')
            ->get();

        $totalPacientes = $acompanhamentos->count();

        return view(
            'protocolos.mama.regulacao.index',
            compact(
                'acompanhamentos',
                'totalPacientes',
                'medicos'
            )
        );
    }

    /**
     * Insere a paciente no Protocolo de Mama.
     *
     * Registra:
     * - paciente;
     * - médico solicitante;
     * - data da inserção;
     * - usuário que realizou a inserção;
     * - unidade onde a inserção foi realizada.
     */
    public function store(Request $request)
    {
        $dados = $request->validate([
            'idpaciente' => [
                'required',
                'integer',
            ],

            'id_colab_medico_solicitante' => [
                'required',
                'integer',
            ],

            'data_inicio' => [
                'required',
                'date',
                'before_or_equal:today',
            ],
        ], [
            'idpaciente.required' => 'Selecione a paciente.',
            'idpaciente.integer' => 'Paciente inválida.',

            'id_colab_medico_solicitante.required' =>
                'Selecione o médico solicitante.',

            'id_colab_medico_solicitante.integer' =>
                'Médico solicitante inválido.',

            'data_inicio.required' =>
                'Informe a data da inserção.',

            'data_inicio.date' =>
                'A data da inserção informada é inválida.',

            'data_inicio.before_or_equal' =>
                'A data da inserção não pode ser futura.',
        ]);

        $usuario = Auth::user();

        $idUnidade = $usuario?->idunidade;

        /*
         * Confirma que o médico selecionado:
         *
         * - existe;
         * - está ativo;
         * - pertence à unidade do usuário;
         * - possui CBO médico.
         */
        $medico = DB::table('colaboradores')
            ->join(
                'cbo',
                'colaboradores.codigo',
                '=',
                'cbo.codigo'
            )
            ->where(
                'colaboradores.id_colab',
                $dados['id_colab_medico_solicitante']
            )
            ->where('colaboradores.ativo', true)
            ->where(
                'colaboradores.id_unidade_exercicio',
                $idUnidade
            )
            ->whereRaw(
                "UPPER(TRIM(COALESCE(cbo.descricao, ''))) LIKE ?",
                ['%MASTOLOG%']
            )
            ->select([
                'colaboradores.id_colab',
                'colaboradores.nome',
                'colaboradores.codigo',
                'cbo.descricao as especialidade',
            ])
            ->first();

        if (!$medico) {
            return redirect()
                ->back()
                ->withInput()
                ->with(
                    'error',
                    'O médico solicitante selecionado não é um médico ativo da unidade do usuário.'
                );
        }

        /*
         * Impede que a mesma paciente seja inserida
         * novamente enquanto possuir um registro ativo
         * nesta unidade.
         */
        $existe = ProtocoloMamaAcompanhamento::where(
                'idpaciente',
                $dados['idpaciente']
            )
            ->where('ativo', true)
            ->where(
                'unidades_id',
                $idUnidade
            )
            ->exists();

        if ($existe) {
            return redirect()
                ->back()
                ->withInput()
                ->with(
                    'error',
                    'Esta paciente já está inserida no Protocolo de Mama.'
                );
        }

        /*
         * A data da inserção é escolhida pelo usuário da Regulação.
         *
         * O Controller já validou que:
         * - a data foi informada;
         * - é uma data válida;
         * - não é uma data futura.
         */
        $dataInsercao = $dados['data_inicio'];

        /*
         * Criação do registro.
         *
         * usuarios_id:
         * guarda QUEM realizou a inserção.
         *
         * id_colab_medico_solicitante:
         * guarda o médico que solicitou.
         *
         * data_inicio:
         * guarda a data escolhida pelo usuário da Regulação.
         */
        ProtocoloMamaAcompanhamento::create([
            'idpaciente' => $dados['idpaciente'],

            'id_colab_medico_solicitante' =>
                $dados['id_colab_medico_solicitante'],

            'data_inicio' => $dataInsercao,

            'usuarios_id' => Auth::id(),

            'unidades_id' => $idUnidade,

            'ativo' => true,
        ]);

        return redirect()
            ->route('protocolos.mama.regulacao.index')
            ->with(
                'success',
                'Paciente inserida no Protocolo de Mama com sucesso.'
            );
    }
}