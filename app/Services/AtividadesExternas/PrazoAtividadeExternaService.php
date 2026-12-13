<?php

namespace App\Services\AtividadesExternas;

use App\Models\AtividadesExternas\AtividadeExternaConfiguracao;
use Carbon\Carbon;

class PrazoAtividadeExternaService
{
    public function configuracao(): AtividadeExternaConfiguracao
    {
        return AtividadeExternaConfiguracao::atual(); 
    }

    /**
     * O cadastro retroativo é contado em dias corridos,
     * mantendo a regra que já existia no store().
     */
    public function dataMinimaCadastro(): Carbon
    {  
        return today()->subDays(
            (int) $this->configuracao()->dias_cadastro_retroativo
        );
    }  

    public function prazoEdicao(Carbon $dataAtividade): Carbon
    {
        return $this->adicionarDiasUteis(
            $dataAtividade->copy()->startOfDay(),
            (int) $this->configuracao()->dias_edicao
        )->endOfDay();
    }

    public function prazoExclusao(Carbon $dataAtividade): Carbon
    {
        return $this->adicionarDiasUteis(
            $dataAtividade->copy()->startOfDay(),
            (int) $this->configuracao()->dias_exclusao
        )->endOfDay();
    }

    public function podeEditar(Carbon $dataAtividade): bool
    {
        return now()->lessThanOrEqualTo($this->prazoEdicao($dataAtividade));
    }

    public function podeExcluir(Carbon $dataAtividade): bool
    {
        return now()->lessThanOrEqualTo($this->prazoExclusao($dataAtividade));
    }

    /**
     * Relação de feriados que já estava no controller original.
     * Ela contém somente os feriados de 2026.
     */
    private function feriados(): array
    {
        return [
            '2026-01-01',
            '2026-04-21',
            '2026-05-01',
            '2026-09-07',
            '2026-10-12',
            '2026-11-02',
            '2026-11-15',
            '2026-11-20',
            '2026-12-25',
        ];
    }

    private function isDiaUtil(Carbon $data): bool
    {
        return !$data->isWeekend()
            && !in_array($data->format('Y-m-d'), $this->feriados(), true);
    }

    private function adicionarDiasUteis(Carbon $data, int $dias): Carbon
    {
        $resultado = $data->copy();
        $contador = 0;

        while ($contador < $dias) {
            $resultado->addDay();

            if ($this->isDiaUtil($resultado)) {
                $contador++;
            }
        }

        return $resultado;
    }
}
