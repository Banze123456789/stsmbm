<?php

namespace App\Console\Commands;

use App\Services\UnificacaoCadastro\UnificacaoPacientesService;
use Illuminate\Console\Command;

class UnificarPacientesCommand extends Command
{
    protected $signature = 'pacientes:unificar
                            {--dry-run : Apenas simula a unificação sem alterar o banco}';

    protected $description =
        'Identifica e unifica pacientes duplicados automaticamente';

    public function handle(
        UnificacaoPacientesService $service
    ): int {

        $dryRun = $this->option('dry-run');

        $this->newLine();

        if ($dryRun) {

            $this->info(
                'MODO SIMULAÇÃO'
            );

            $this->line(
                'Nenhum registro será alterado.'
            );

        } else {

            $this->warn(
                'MODO EXECUÇÃO'
            );

            $this->line(
                'A unificação será realizada no banco.'
            );
        }

        $this->newLine();

        $resultado = $service->executar(
            $dryRun
        );

        $this->table(
            [
                'Grupos encontrados',
                'Grupos unificados',
                'Bloqueados por CPF',
                'Pacientes unificados',
                'PSE atualizados',
                'Banco Dentes atualizados',
            ],
            [[
                $resultado[
                    'grupos_encontrados'
                ],

                $resultado[
                    'grupos_unificados'
                ],

                $resultado[
                    'grupos_bloqueados_cpf'
                ],

                $resultado[
                    'pacientes_unificados'
                ],

                $resultado[
                    'pse_atualizados'
                ],

                $resultado[
                    'banco_dentes_atualizados'
                ],
            ]]
        );

        $this->newLine();

        foreach (
            $resultado['detalhes']
            as $detalhe
        ) {

            $duplicados =
                $detalhe['ids_duplicados'];

            $duplicadosTexto =
                empty($duplicados)
                    ? 'nenhum'
                    : implode(
                        ', ',
                        $duplicados
                    );

            $this->line(
                'Principal: ' .
                $detalhe['id_principal'] .
                ' | Duplicados: ' .
                $duplicadosTexto .
                ' | Status: ' .
                $detalhe['status']
            );

            if (
                !empty($detalhe['cpfs'])
            ) {

                $this->line(
                    '  CPF(s): ' .
                    implode(
                        ', ',
                        $detalhe['cpfs']
                    )
                );
            }

            if (
                !empty($detalhe['cns'])
            ) {

                $this->line(
                    '  CNS: ' .
                    implode(
                        ', ',
                        $detalhe['cns']
                    )
                );
            }
        }

        $this->newLine();

        if ($dryRun) {

            $this->info(
                'Simulação concluída. Nenhum dado foi alterado.'
            );

        } else {

            $this->info(
                'Unificação concluída.'
            );
        }

        return self::SUCCESS;
    }
}