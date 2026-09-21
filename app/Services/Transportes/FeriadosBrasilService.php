<?php

namespace App\Services\Transportes;

use Carbon\Carbon;

class FeriadosBrasilService
{
    public function isFeriado(Carbon $data): bool
    {
        $feriados = [
            '01-01',
            '04-21',
            '05-01',
            '09-07',
            '10-12',
            '11-02',
            '11-15',
            '12-25',
        ];


        if(in_array(
            $data->format('m-d'),
            $feriados
        )){

            return true;

        }


        $moveis = $this->feriadosMoveis($data->year);


        return in_array(
            $data->format('Y-m-d'),
            $moveis
        );
    }


    private function feriadosMoveis($ano): array
    {
        $pascoa = Carbon::create($ano, 3, 21)
            ->addDays(
                easter_days($ano)
            );


        return [

            $pascoa->copy()
                ->subDays(47)
                ->format('Y-m-d'), // Carnaval

            $pascoa->copy()
                ->subDays(2)
                ->format('Y-m-d'), // Sexta-feira Santa

            $pascoa->copy()
                ->addDays(60)
                ->format('Y-m-d'), // Corpus Christi

        ];
    }
}