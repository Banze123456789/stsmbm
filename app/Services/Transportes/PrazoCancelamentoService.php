<?php

namespace App\Services\Transportes;

use App\Models\Transportes\Configuracao;
use Carbon\Carbon;

class PrazoCancelamentoService
{
    /**
     * ID do tipo de serviço:
     *
     * 1 = Transporte de Passageiros
     * 2 = Motoboy
     * 3 = Remanejamento de Vacinas
     */
    private const TIPO_PASSAGEIROS = 1;

    /**
     * Verifica se o prazo de cancelamento deve ser aplicado
     * ao tipo de serviço informado.
     */
    public function aplicaPrazo(int $tipoServicoId): bool
    {
        return $tipoServicoId === self::TIPO_PASSAGEIROS;
    }

    /**
     * Verifica se o transporte ainda pode ser cancelado.
     *
     * Esta regra de prazo é aplicada somente para
     * Transporte de Passageiros.
     *
     * Exemplo:
     *
     * Transporte: 16:00
     * Prazo: 2 horas
     * Limite: 14:00
     */
    public function podeCancelar(
        Carbon $dataHoraTransporte,
        int $tipoServicoId = self::TIPO_PASSAGEIROS
    ): bool {

        /*
        |--------------------------------------------------------------------------
        | Motoboy e Remanejamento de Vacinas
        |--------------------------------------------------------------------------
        |
        | Não possuem a restrição de prazo configurada para passageiros.
        |
        */

        if (!$this->aplicaPrazo($tipoServicoId)) {
            return true;
        }

        $limite = $this->calcularLimite(
            $dataHoraTransporte
        );

        return Carbon::now()->lessThanOrEqualTo(
            $limite
        );
    }

    /**
     * Calcula o horário limite para cancelamento.
     *
     * O prazo é contado retroativamente a partir
     * do horário de início do transporte.
     */
    public function calcularLimite(
        Carbon $dataHoraTransporte
    ): Carbon {

        $horas = $this->getHorasPrazo();

        return $dataHoraTransporte
            ->copy()
            ->subHours($horas);
    }

    /**
     * Retorna a quantidade de horas configurada
     * pelo administrador.
     *
     * Caso a configuração não exista, utiliza
     * 2 horas como padrão.
     */
    public function getHorasPrazo(): int
    {
        $horas = Configuracao::where(
            'chave',
            'prazo_cancelamento_horas'
        )
        ->where(
            'ativo',
            true
        )
        ->value('valor');

        if (
            $horas === null
            || $horas === ''
        ) {
            return 2;
        }

        return max(
            0,
            (int) $horas
        );
    }
}