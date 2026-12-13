<?php

namespace App\Http\Controllers\Protocolos\Tireoide;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProtocoloTireoidePacienteController extends Controller
{
    public function buscar(Request $request)
    {
        $termo = trim((string) $request->input('term', ''));

        if (mb_strlen($termo) < 2) {
            return response()->json([]);
        }

        $termoNumerico = preg_replace('/\D+/', '', $termo);

        /*
         * Pesquisa:
         * - Nome do paciente
         * - Cartão SUS/CNS
         * - CPF
         *
         * Para o CNS, primeiro consulta os identificadores indexados
         * (pacientes_identificadores), da mesma forma utilizada no PSE.
         * Se não encontrar, pesquisa normalmente em pacientes.cartaosus.
         */

        $idsEncontrados = collect();

        /*
         * =============================================================
         * CNS INDEXADO
         * =============================================================
         *
         * Primeiro procura o CNS na tabela de identificadores.
         * Essa tabela preserva CNSs de cadastros antigos após unificação.
         */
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
         * Se não encontrou pela indexação, pesquisa normalmente
         * na tabela pacientes por nome, CNS ou CPF.
         */
        $queryPacientes = DB::table('pacientes')
            ->where(function ($query) use ($termo, $termoNumerico) {

                // Nome
                $query->whereRaw(
                    "UPPER(TRIM(COALESCE(paciente, ''))) LIKE UPPER(?)",
                    ['%' . $termo . '%']
                );

                if ($termoNumerico !== '') {

                    // Cartão SUS/CNS atual
                    $query->orWhereRaw(
                        "regexp_replace(COALESCE(cartaosus, ''), '[^0-9]', '', 'g') LIKE ?",
                        ['%' . $termoNumerico . '%']
                    );

                    // CPF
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
         * LIMPA OS IDS ENCONTRADOS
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
         * Se o paciente localizado for um cadastro unificado,
         * percorre a cadeia até chegar ao paciente principal.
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

                if ((int) $unificacao->idpaciente_principal === (int) $idAtual) {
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

            $cns = trim((string) ($paciente->cartaosus ?? ''));

            /*
             * Se o cadastro principal não tiver CNS diretamente
             * no campo cartaosus, procura o CNS preservado na
             * indexação.
             */
            if ($cns === '') {
                $cns = trim((string) (
                    DB::table('pacientes_identificadores')
                        ->where('idpaciente', $paciente->idpaciente)
                        ->where('tipo', 'CNS')
                        ->orderByDesc('principal')
                        ->orderBy('id')
                        ->value('valor') ?? ''
                ));
            }

            /*
             * Para o Protocolo de Tireoide, somente retorna
             * paciente que possua Cartão SUS/CNS.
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
