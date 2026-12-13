<?php

namespace App\Http\Controllers\Protocolos\Mama;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProtocoloMamaPacienteController extends Controller
{
    /**
     * Busca pacientes para inclusão no Protocolo de Mama.
     *
     * Pesquisa por:
     * - Nome
     * - Cartão SUS / CNS
     * - CPF
     *
     * Para CNS, primeiro consulta os identificadores indexados.
     * Em seguida resolve possíveis unificações para chegar
     * ao paciente principal.
     */
    public function buscar(Request $request)
    {
        $termo = trim((string) $request->input('term', ''));

        if (mb_strlen($termo) < 2) {
            return response()->json([]);
        }

        $termoNumerico = preg_replace('/\D+/', '', $termo);

        /*
         * =============================================================
         * CNS INDEXADO
         * =============================================================
         *
         * Primeiro procura o CNS na tabela de identificadores.
         * Isso preserva a mesma lógica utilizada no Protocolo
         * de Próstata e no PSE.
         */
        $idsEncontrados = collect();

        if ($termoNumerico !== '') {
            $idsCnsIndexados = DB::table('pacientes_identificadores')
                ->where('tipo', 'CNS')
                ->whereRaw(
                    "regexp_replace(COALESCE(valor, ''), '[^0-9]', '', 'g') = ?",
                    [$termoNumerico]
                )
                ->pluck('idpaciente');

            $idsEncontrados = $idsEncontrados->merge($idsCnsIndexados);
        }

        /*
         * =============================================================
         * BUSCA NORMAL
         * =============================================================
         *
         * Pesquisa diretamente na tabela pacientes por:
         * - Nome
         * - CNS
         * - CPF
         */
        $queryPacientes = DB::table('pacientes')
            ->where(function ($query) use ($termo, $termoNumerico) {

                /*
                 * Nome
                 */
                $query->whereRaw(
                    "UPPER(TRIM(COALESCE(paciente, ''))) LIKE UPPER(?)",
                    ['%' . $termo . '%']
                );

                if ($termoNumerico !== '') {

                    /*
                     * Cartão SUS / CNS
                     */
                    $query->orWhereRaw(
                        "regexp_replace(COALESCE(cartaosus, ''), '[^0-9]', '', 'g') LIKE ?",
                        ['%' . $termoNumerico . '%']
                    );

                    /*
                     * CPF
                     */
                    $query->orWhereRaw(
                        "regexp_replace(COALESCE(cpf, ''), '[^0-9]', '', 'g') LIKE ?",
                        ['%' . $termoNumerico . '%']
                    );
                }
            })
            ->where(function ($query) {
                $query->whereNull('apagado')
                    ->orWhere('apagado', false);
            })
            ->pluck('idpaciente');

        $idsEncontrados = $idsEncontrados->merge($queryPacientes);

        /*
         * =============================================================
         * LIMPA IDS
         * =============================================================
         */
        $idsEncontrados = $idsEncontrados
            ->filter()
            ->unique()
            ->values();

        if ($idsEncontrados->isEmpty()) {
            return response()->json([]);
        }

        /*
         * =============================================================
         * RESOLVE UNIFICAÇÃO
         * =============================================================
         *
         * Caso o paciente encontrado seja um cadastro unificado,
         * percorremos a cadeia até chegar ao paciente principal.
         */
        $idsPrincipais = collect();

        foreach ($idsEncontrados as $idPaciente) {

            $idAtual = $idPaciente;

            for ($i = 0; $i < 10; $i++) {

                $unificacao = DB::table('pacientes_unificacoes')
                    ->where('idpaciente_unificado', $idAtual)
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

                $idAtual = $unificacao->idpaciente_principal;
            }

            $idsPrincipais->push($idAtual);
        }

        $idsPrincipais = $idsPrincipais
            ->unique()
            ->values();

        if ($idsPrincipais->isEmpty()) {
            return response()->json([]);
        }

        /*
         * =============================================================
         * RECUPERA PACIENTE PRINCIPAL
         * =============================================================
         */
        $pacientes = DB::table('pacientes')
            ->whereIn('idpaciente', $idsPrincipais)
            ->where(function ($query) {
                $query->whereNull('apagado')
                    ->orWhere('apagado', false);
            })
            ->select([
                'idpaciente',
                'paciente',
                'cartaosus',
                'cpf',
                'datanascimento',
            ])
            ->orderBy('paciente')
            ->get();

        $resultado = [];

        foreach ($pacientes as $paciente) {

            $cns = trim(
                (string) ($paciente->cartaosus ?? '')
            );

            /*
             * Caso o paciente principal não tenha CNS no campo
             * cartaosus, procura o CNS preservado nos identificadores.
             */
            if ($cns === '') {
                $cns = trim(
                    (string) (
                        DB::table('pacientes_identificadores')
                            ->where(
                                'idpaciente',
                                $paciente->idpaciente
                            )
                            ->where('tipo', 'CNS')
                            ->orderByDesc('principal')
                            ->orderBy('id')
                            ->value('valor') ?? ''
                    )
                );
            }

            /*
             * Para o protocolo, mantemos a mesma regra do
             * Protocolo de Próstata: somente retorna pacientes
             * que possuam CNS.
             */
            if ($cns === '') {
                continue;
            }

            $resultado[] = [
                'idpaciente' => $paciente->idpaciente,
                'paciente' => $paciente->paciente,
                'cartaosus' => $cns,
                'cpf' => $paciente->cpf,
                'datanascimento' => $paciente->datanascimento,
            ];
        }

        return response()->json($resultado);
    }
}