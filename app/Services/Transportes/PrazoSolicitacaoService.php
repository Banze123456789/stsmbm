<?php

namespace App\Services\Transportes;

use App\Models\Transportes\Configuracao;
use Carbon\Carbon;

class PrazoSolicitacaoService
{
    /**
     * Valida se a data/hora da viagem respeita
     * o prazo mínimo configurado.
     *
     * REGRA:
     * - O prazo configurado em horas é tratado como dias úteis.
     * - Para 48 horas, a solicitação deve ser feita com
     *   pelo menos 2 dias úteis de antecedência.
     * - Qualquer horário do dia permitido é aceito.
     * - Sábado, domingo e feriado não entram na contagem.
     */
    public function validar(Carbon $dataViagem): bool
    {
        $timezone = 'America/Sao_Paulo';

        $dataViagem =
            $dataViagem
                ->copy()
                ->shiftTimezone($timezone)
                ->startOfDay();


        $limite = $this->calcularLimite($timezone);

        return $dataViagem->greaterThanOrEqualTo($limite);
    }


    /**
     * Calcula a data mínima permitida.
     *
     * A regra é baseada em DIAS ÚTEIS, não em horas do relógio.
     *
     * Exemplo com 48 horas:
     * - Hoje: terça-feira, 18/08
     * - 1º dia útil: quarta-feira, 19/08
     * - 2º dia útil: quinta-feira, 20/08
     * - Resultado: qualquer horário de 20/08 é permitido.
     */
    public function calcularLimite(
        string $timezone = 'America/Sao_Paulo'
    ): Carbon
    {
        $horasNecessarias = $this->getHorasPrazo();

        if ($horasNecessarias <= 0) {
            return Carbon::now($timezone)->startOfDay();
        }


        /*
        |--------------------------------------------------------------------------
        | Converte o prazo para quantidade de dias úteis.
        |--------------------------------------------------------------------------
        |
        | Para o prazo padrão de 48 horas:
        |
        | 48 / 24 = 2 dias úteis.
        |
        | Se houver outra configuração em horas, arredondamos
        | para cima para garantir a antecedência mínima.
        |
        */

        $diasUteisNecessarios =
            (int) ceil(
                $horasNecessarias / 24
            );


        /*
        |--------------------------------------------------------------------------
        | Começa hoje no horário de Brasília.
        |--------------------------------------------------------------------------
        */

        $momento =
            Carbon::now($timezone)
                ->startOfDay();


        /*
        |--------------------------------------------------------------------------
        | Hoje não entra na contagem.
        |--------------------------------------------------------------------------
        */

        $diasContados = 0;


        while ($diasContados < $diasUteisNecessarios) {

            $momento->addDay();


            /*
            |--------------------------------------------------------------------------
            | Só conta dia útil.
            |--------------------------------------------------------------------------
            */

            if ($this->ehDiaUtil($momento)) {
                $diasContados++;
            }
        }


        return $momento->startOfDay();
    }


    /**
     * Verifica se a data é um dia útil.
     */
    private function ehDiaUtil(Carbon $data): bool
    {
        /*
        |--------------------------------------------------------------------------
        | Sábado e domingo
        |--------------------------------------------------------------------------
        */

        if ($data->isWeekend()) {

            return false;
        }


        /*
        |--------------------------------------------------------------------------
        | Feriados nacionais
        |--------------------------------------------------------------------------
        */

        $feriados = new FeriadosBrasilService();


        if ($feriados->isFeriado($data)) {

            return false;
        }


        return true;
    }


    /**
     * Retorna o próximo dia útil mantendo o mesmo horário.
     */
    private function proximoDiaUtil(Carbon $data): Carbon
    {
        $proximo =
            $data
                ->copy()
                ->addDay();


        while (!$this->ehDiaUtil($proximo)) {
            $proximo->addDay();
        }


        return $proximo;
    }


    /**
     * Retorna a quantidade de horas de antecedência.
     *
     * 0 = tempo real.
     */
    public function getHorasPrazo(): int
    {
        $horas = Configuracao::where(
            'chave',
            'prazo_solicitacao_horas'
        )
        ->where(
            'ativo',
            true
        )
        ->value('valor');


        /*
        |--------------------------------------------------------------------------
        | Importante:
        |
        | Se o administrador escolher 0,
        | devemos retornar 0.
        |
        | Portanto não usamos:
        |
        | return $horas ?: 48;
        |
        | porque 0 seria convertido para 48.
        |--------------------------------------------------------------------------
        */

        if ($horas === null || $horas === '') {

            return 48;
        }


        return max(
            0,
            (int) $horas
        );
    }
}