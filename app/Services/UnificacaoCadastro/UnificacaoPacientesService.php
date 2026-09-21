<?php

namespace App\Services\UnificacaoCadastro;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class UnificacaoPacientesService
{
    /**
     * Localiza e unifica pacientes duplicados.
     *
     * Critério de duplicidade:
     * - nome exatamente igual;
     * - data de nascimento exatamente igual;
     * - nome da mãe exatamente igual.
     *
     * O menor idpaciente será sempre o cadastro principal.
     *
     * Grupos com mais de um CPF diferente NÃO serão unificados
     * automaticamente.
     */
    public function executar(bool $dryRun = true): array
    {
        $grupos = DB::table('pacientes')
            ->select(
                'paciente',
                'datanascimento',
                'mae',
                DB::raw('MIN(idpaciente) AS id_principal'),
                DB::raw('COUNT(*) AS quantidade')
            )
            ->whereRaw("COALESCE(apagado, B'0') = B'0'")
            ->whereNotNull('paciente')
            ->whereRaw("TRIM(paciente) <> ''")
            ->whereNotNull('datanascimento')
            ->whereNotNull('mae')
            ->whereRaw("TRIM(mae) <> ''")
            ->groupBy(
                'paciente',
                'datanascimento',
                'mae'
            )
            ->havingRaw('COUNT(*) > 1')
            ->orderBy('id_principal')
            ->get();

        $resultado = [
            'grupos_encontrados' => $grupos->count(),
            'grupos_unificados' => 0,
            'grupos_bloqueados_cpf' => 0,
            'pacientes_unificados' => 0,
            'pse_atualizados' => 0,
            'banco_dentes_atualizados' => 0,
            'detalhes' => [],
        ];

        foreach ($grupos as $grupo) {

            $pacientes = DB::table('pacientes')
                ->whereRaw("COALESCE(apagado, B'0') = B'0'")
                ->where('paciente', $grupo->paciente)
                ->whereDate(
                    'datanascimento',
                    $grupo->datanascimento
                )
                ->where('mae', $grupo->mae)
                ->orderBy('idpaciente')
                ->get();

            if ($pacientes->count() < 2) {
                continue;
            }

            $principal = $pacientes->first();

            $duplicados = $pacientes
                ->slice(1)
                ->values();

            $cpfs = $pacientes
                ->pluck('cpf')
                ->map(function ($cpf) {
                    return $this->normalizarCpf($cpf);
                })
                ->filter()
                ->unique()
                ->values();

            $cns = $pacientes
                ->pluck('cartaosus')
                ->map(function ($cartaosus) {
                    return $this->normalizarValor($cartaosus);
                })
                ->filter()
                ->unique()
                ->values();

            $detalhe = [
                'id_principal' => $principal->idpaciente,

                'ids_duplicados' => $duplicados
                    ->pluck('idpaciente')
                    ->values()
                    ->all(),

                'paciente' => $principal->paciente,

                'datanascimento' =>
                    $principal->datanascimento,

                'mae' => $principal->mae,

                'cpfs' => $cpfs->all(),

                'cns' => $cns->all(),

                'status' => null,
            ];

            /*
             * Regra da unificação automática.
             */
            if ($cpfs->count() > 1) {

                $resultado['grupos_bloqueados_cpf']++;

                $detalhe['status'] =
                    'BLOQUEADO_CPF_DIFERENTE';

                $resultado['detalhes'][] =
                    $detalhe;

                continue;
            }

            /*
             * Modo simulação.
             */
            if ($dryRun) {

                $detalhe['status'] =
                    'SIMULACAO';

                $resultado['detalhes'][] =
                    $detalhe;

                continue;
            }

            /*
             * Execução real.
             */
            DB::transaction(function () use (
                $principal,
                $duplicados,
                $pacientes,
                $cpfs,
                &$resultado
            ) {

                $idPrincipal =
                    $principal->idpaciente;

                /*
                 * CPF encontrado em qualquer cadastro
                 * passa para o principal somente se
                 * o principal ainda não possuir CPF.
                 */
                $cpfPrincipal =
                    $cpfs->first();

                if (
                    !$this->normalizarCpf(
                        $principal->cpf
                    )
                    && $cpfPrincipal
                ) {

                    DB::table('pacientes')
                        ->where(
                            'idpaciente',
                            $idPrincipal
                        )
                        ->update([
                            'cpf' =>
                                $cpfPrincipal,
                        ]);
                }

                /*
                 * Preserva todos os CNS.
                 */
                foreach ($pacientes as $paciente) {

                    $cns =
                        $this->normalizarValor(
                            $paciente->cartaosus
                        );

                    if (!$cns) {
                        continue;
                    }

                    DB::table(
                        'pacientes_identificadores'
                    )->updateOrInsert(
                        [
                            'tipo' => 'CNS',
                            'valor' => $cns,
                        ],
                        [
                            'idpaciente' =>
                                $idPrincipal,

                            'principal' =>
                                $paciente->idpaciente ===
                                $idPrincipal,

                            'updated_at' =>
                                now(),

                            'created_at' =>
                                now(),
                        ]
                    );
                }

                /*
                 * Processa cada duplicado.
                 */
                foreach ($duplicados as $duplicado) {

                    /*
                     * Migra PSE.
                     */
                    $resultado[
                        'pse_atualizados'
                    ] += DB::table(
                        'pse_avaliacoes'
                    )
                        ->where(
                            'idpaciente',
                            $duplicado->idpaciente
                        )
                        ->update([
                            'idpaciente' =>
                                $idPrincipal,
                        ]);

                    /*
                     * Migra Banco de Dentes.
                     */
                    $resultado[
                        'banco_dentes_atualizados'
                    ] += DB::table(
                        'banco_dentes'
                    )
                        ->where(
                            'idpaciente',
                            $duplicado->idpaciente
                        )
                        ->update([
                            'idpaciente' =>
                                $idPrincipal,
                        ]);

                    /*
                     * Salva o cadastro original completo
                     * antes de desativar.
                     */
                    $dadosPacienteOriginal =
                        (array) $duplicado;

                    /*
                     * Registra histórico.
                     */
                    DB::table(
                        'pacientes_unificacoes'
                    )->insert([
                        'idpaciente_principal' =>
                            $idPrincipal,

                        'idpaciente_unificado' =>
                            $duplicado->idpaciente,

                        'motivo' =>
                            'Unificação automática por nome, data de nascimento e nome da mãe.',

                        'dados_paciente_unificado' =>
                            json_encode(
                                $dadosPacienteOriginal,
                                JSON_UNESCAPED_UNICODE |
                                JSON_UNESCAPED_SLASHES
                            ),

                        'usuario_id' =>
                            null,

                        'created_at' =>
                            now(),
                    ]);

                    /*
                     * Desativa o duplicado.
                     */
                    DB::table('pacientes')
                        ->where(
                            'idpaciente',
                            $duplicado->idpaciente
                        )
                        ->update([
                            'apagado' =>
                                DB::raw("B'1'"),
                        ]);

                    $resultado[
                        'pacientes_unificados'
                    ]++;
                }

                $resultado[
                    'grupos_unificados'
                ]++;
            });

            $detalhe['status'] =
                'UNIFICADO';

            $resultado['detalhes'][] =
                $detalhe;
        }

        return $resultado;
    }


    /**
     * Mantém compatibilidade com a operação manual
     * de apenas um paciente.
     */
    public function unificarManual(
        int $idPacientePrincipal,
        int $idPacienteUnificado,
        ?string $motivo = null
    ): int {

        return $this->unificarManualMultiplos(
            $idPacientePrincipal,
            [
                $idPacienteUnificado,
            ],
            $motivo
        )[0];
    }


    /**
     * Unificação manual de vários pacientes.
     *
     * Um único paciente é mantido como principal.
     * Todos os demais são unificados em uma única transação.
     *
     * Retorna os IDs dos registros criados em
     * pacientes_unificacoes.
     */
    public function unificarManualMultiplos(
        int $idPacientePrincipal,
        array $idsPacientesUnificados,
        ?string $motivo = null
    ): array {

        /*
         * Remove IDs duplicados e converte para inteiro.
         */
        $idsPacientesUnificados =
            collect($idsPacientesUnificados)
                ->map(function ($id) {
                    return (int) $id;
                })
                ->filter(function ($id) {
                    return $id > 0;
                })
                ->unique()
                ->values()
                ->all();

        if (empty($idsPacientesUnificados)) {

            throw new RuntimeException(
                'Nenhum paciente foi selecionado para unificação.'
            );
        }

        /*
         * O principal não pode aparecer entre
         * os pacientes a serem unificados.
         */
        if (
            in_array(
                $idPacientePrincipal,
                $idsPacientesUnificados,
                true
            )
        ) {

            throw new RuntimeException(
                'O paciente principal não pode ser selecionado para unificação.'
            );
        }

        return DB::transaction(function () use (
            $idPacientePrincipal,
            $idsPacientesUnificados,
            $motivo
        ) {

            /*
             * Busca e bloqueia o principal.
             */
            $principal = DB::table('pacientes')
                ->where(
                    'idpaciente',
                    $idPacientePrincipal
                )
                ->lockForUpdate()
                ->first();

            if (!$principal) {

                throw new RuntimeException(
                    "Paciente principal {$idPacientePrincipal} não encontrado."
                );
            }

            /*
             * Principal precisa estar ativo.
             */
            $apagadoPrincipal =
                (string) $principal->apagado;

            if (
                $apagadoPrincipal !== '0' &&
                $apagadoPrincipal !== '00'
            ) {

                throw new RuntimeException(
                    "O paciente principal {$idPacientePrincipal} não está ativo."
                );
            }

            /*
             * Busca todos os pacientes selecionados.
             */
            $pacientes = DB::table('pacientes')
                ->whereIn(
                    'idpaciente',
                    $idsPacientesUnificados
                )
                ->orderBy('idpaciente')
                ->lockForUpdate()
                ->get();

            if (
                $pacientes->count() !==
                count($idsPacientesUnificados)
            ) {

                $encontrados =
                    $pacientes
                        ->pluck('idpaciente')
                        ->map(function ($id) {
                            return (int) $id;
                        })
                        ->all();

                $faltantes =
                    array_values(
                        array_diff(
                            $idsPacientesUnificados,
                            $encontrados
                        )
                    );

                throw new RuntimeException(
                    'Um ou mais pacientes selecionados não foram encontrados: ' .
                    implode(', ', $faltantes)
                );
            }

            /*
             * Todos os selecionados precisam estar ativos.
             */
            foreach ($pacientes as $paciente) {

                $apagado =
                    (string) $paciente->apagado;

                if (
                    $apagado !== '0' &&
                    $apagado !== '00'
                ) {

                    throw new RuntimeException(
                        "O paciente {$paciente->idpaciente} não está ativo e não pode ser unificado."
                    );
                }
            }

            /*
             * Motivo.
             */
            $motivoFinal =
                trim((string) $motivo);

            if ($motivoFinal === '') {

                $motivoFinal =
                    'Unificação manual de pacientes.';
            }

            /*
             * Usuário responsável.
             */
            $usuarioId =
                Auth::id();

            /*
             * =====================================================
             * CPF
             * =====================================================
             *
             * Se o principal não tiver CPF, só copiamos CPF
             * quando houver exatamente um CPF diferente
             * entre os cadastros envolvidos.
             *
             * Não escolhemos CPF aleatoriamente.
             */
            $cpfs = collect([
                $principal->cpf,
                ...$pacientes
                    ->pluck('cpf')
                    ->all(),
            ])
                ->map(function ($cpf) {
                    return $this->normalizarCpf($cpf);
                })
                ->filter()
                ->unique()
                ->values();

            $cpfPrincipal =
                $this->normalizarCpf(
                    $principal->cpf
                );

            if (
                !$cpfPrincipal &&
                $cpfs->count() > 1
            ) {

                throw new RuntimeException(
                    'Existem CPFs diferentes entre os cadastros selecionados. Corrija os cadastros antes da unificação manual.'
                );
            }

            if (
                !$cpfPrincipal &&
                $cpfs->count() === 1
            ) {

                DB::table('pacientes')
                    ->where(
                        'idpaciente',
                        $idPacientePrincipal
                    )
                    ->update([
                        'cpf' =>
                            $cpfs->first(),
                    ]);
            }

            /*
             * =====================================================
             * CNS
             * =====================================================
             *
             * Preserva todos os CNS no paciente principal.
             */
            $pacientesComCns =
                collect([
                    $principal,
                    ...$pacientes->all(),
                ]);

            foreach (
                $pacientesComCns as $paciente
            ) {

                $cns =
                    $this->normalizarValor(
                        $paciente->cartaosus
                    );

                if (!$cns) {
                    continue;
                }

                DB::table(
                    'pacientes_identificadores'
                )->updateOrInsert(
                    [
                        'tipo' => 'CNS',
                        'valor' => $cns,
                    ],
                    [
                        'idpaciente' =>
                            $idPacientePrincipal,

                        'principal' =>
                            $paciente->idpaciente ===
                            $idPacientePrincipal,

                        'updated_at' =>
                            now(),

                        'created_at' =>
                            now(),
                    ]
                );
            }

            /*
             * =====================================================
             * PROCESSAMENTO DOS DUPLICADOS
             * =====================================================
             */
            $idsHistorico = [];

            foreach ($pacientes as $paciente) {

                /*
                 * Snapshot completo antes de qualquer alteração.
                 */
                $dadosPacienteOriginal =
                    (array) $paciente;

                /*
                 * Migra PSE.
                 */
                DB::table('pse_avaliacoes')
                    ->where(
                        'idpaciente',
                        $paciente->idpaciente
                    )
                    ->update([
                        'idpaciente' =>
                            $idPacientePrincipal,
                    ]);

                /*
                 * Migra Banco de Dentes.
                 */
                DB::table('banco_dentes')
                    ->where(
                        'idpaciente',
                        $paciente->idpaciente
                    )
                    ->update([
                        'idpaciente' =>
                            $idPacientePrincipal,
                    ]);

                /*
                 * Cria histórico individual.
                 */
                $idUnificacao =
                    DB::table(
                        'pacientes_unificacoes'
                    )->insertGetId([
                        'idpaciente_principal' =>
                            $idPacientePrincipal,

                        'idpaciente_unificado' =>
                            $paciente->idpaciente,

                        'motivo' =>
                            $motivoFinal,

                        'dados_paciente_unificado' =>
                            json_encode(
                                $dadosPacienteOriginal,
                                JSON_UNESCAPED_UNICODE |
                                JSON_UNESCAPED_SLASHES
                            ),

                        'usuario_id' =>
                            $usuarioId,

                        'created_at' =>
                            now(),
                    ]);

                $idsHistorico[] =
                    $idUnificacao;

                /*
                 * Desativa o paciente.
                 */
                DB::table('pacientes')
                    ->where(
                        'idpaciente',
                        $paciente->idpaciente
                    )
                    ->update([
                        'apagado' =>
                            DB::raw("B'1'"),
                    ]);
            }

            return $idsHistorico;
        });
    }


    /**
     * Remove pontuação do CPF.
     */
    private function normalizarCpf(
        ?string $cpf
    ): ?string {

        if ($cpf === null) {
            return null;
        }

        $cpf = preg_replace(
            '/\D+/',
            '',
            $cpf
        );

        return $cpf !== ''
            ? $cpf
            : null;
    }


    /**
     * Limpa valores de texto.
     */
    private function normalizarValor(
        ?string $valor
    ): ?string {

        if ($valor === null) {
            return null;
        }

        $valor = trim($valor);

        return $valor !== ''
            ? $valor
            : null;
    }
}