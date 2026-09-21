<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class DesfazerUnificacaoPacienteCommand extends Command
{
    protected $signature = 'pacientes:desfazer-unificacao
                            {id : ID do registro em pacientes_unificacoes}
                            {--force : Confirma automaticamente a operação}';

    protected $description =
        'Desfaz manualmente uma unificação específica de paciente';

    public function handle(): int
    {
        $idUnificacao = $this->argument('id');

        $unificacao = DB::table('pacientes_unificacoes')
            ->where('id', $idUnificacao)
            ->first();

        if (!$unificacao) {

            $this->error(
                "Unificação {$idUnificacao} não encontrada."
            );

            return self::FAILURE;
        }

        if ($unificacao->desfeito_at !== null) {

            $this->error(
                "A unificação {$idUnificacao} já foi desfeita em {$unificacao->desfeito_at}."
            );

            return self::FAILURE;
        }

        if (empty($unificacao->dados_paciente_unificado)) {

            $this->error(
                "A unificação {$idUnificacao} não possui o snapshot do paciente original."
            );

            $this->warn(
                'Essa unificação não pode ser restaurada automaticamente com segurança.'
            );

            return self::FAILURE;
        }

        $dadosPaciente = is_array(
            $unificacao->dados_paciente_unificado
        )
            ? $unificacao->dados_paciente_unificado
            : json_decode(
                $unificacao->dados_paciente_unificado,
                true
            );

        if (
            !is_array($dadosPaciente) ||
            empty($dadosPaciente['idpaciente'])
        ) {

            $this->error(
                'O snapshot do paciente está inválido.'
            );

            return self::FAILURE;
        }

        $idPacienteUnificado =
            $unificacao->idpaciente_unificado;

        $idPacienteSnapshot =
            $dadosPaciente['idpaciente'];

        if (
            (int) $idPacienteSnapshot !==
            (int) $idPacienteUnificado
        ) {

            $this->error(
                'O ID do paciente no histórico não corresponde ao snapshot.'
            );

            return self::FAILURE;
        }

        $pacienteAtual = DB::table('pacientes')
            ->where(
                'idpaciente',
                $idPacienteUnificado
            )
            ->first();

        if (!$pacienteAtual) {

            $this->error(
                "Paciente {$idPacienteUnificado} não encontrado."
            );

            return self::FAILURE;
        }

        /*
         * No terminal continua existindo a confirmação manual.
         *
         * Pela tela, --force confirma automaticamente.
         */
        if (!$this->option('force')) {

            $this->newLine();

            $this->warn(
                'ATENÇÃO: esta operação irá desfazer a unificação.'
            );

            $this->line(
                'ID da unificação: ' .
                $idUnificacao
            );

            $this->line(
                'Paciente principal: ' .
                $unificacao->idpaciente_principal
            );

            $this->line(
                'Paciente a restaurar: ' .
                $unificacao->idpaciente_unificado
            );

            $this->newLine();

            if (
                !$this->confirm(
                    'Deseja realmente desfazer esta unificação?'
                )
            ) {

                $this->info(
                    'Operação cancelada.'
                );

                return self::SUCCESS;
            }
        }

        DB::transaction(function () use (
            $idUnificacao,
            $idPacienteUnificado,
            $dadosPaciente
        ) {

            /*
             * Remove o ID porque ele não deve ser alterado.
             */
            $dadosRestauracao = $dadosPaciente;

            unset(
                $dadosRestauracao['idpaciente']
            );

            /*
             * Restaura o cadastro exatamente
             * conforme o snapshot registrado.
             */
            DB::table('pacientes')
                ->where(
                    'idpaciente',
                    $idPacienteUnificado
                )
                ->update(
                    $dadosRestauracao
                );

            /*
             * Marca o histórico como desfeito.
             */
            DB::table('pacientes_unificacoes')
                ->where(
                    'id',
                    $idUnificacao
                )
                ->update([
                    'desfeito_at' => now(),
                ]);
        });

        $this->newLine();

        $this->info(
            'Unificação desfeita com sucesso.'
        );

        $this->line(
            'Paciente restaurado: ' .
            $idPacienteUnificado
        );

        $this->line(
            'Unificação: ' .
            $idUnificacao
        );

        return self::SUCCESS;
    }
}