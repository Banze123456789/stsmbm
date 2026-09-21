<?php

namespace App\Http\Controllers\Equipamento\Relatorios;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Equipamento\EquipamentoAtendimento;
use App\Models\Equipamento\EquipamentoCategoria;
use App\Models\Equipamento\EquipamentoEmpresa;
use App\Models\Equipamento\Equipamento;
use App\Models\Unidade;
use App\Models\User;
use Carbon\Carbon;


class EquipamentoRelatorioController extends Controller
{

    public function devolvidos(Request $request)
    {

        $query = EquipamentoAtendimento::with([
            'equipamento.categoria',
            'unidadeOrigem',
            'usuario',
            'entrega'
        ])
        ->whereHas('entrega');


        /*
        |--------------------------------------------------------------------------
        | FILTROS
        |--------------------------------------------------------------------------
        */


        if ($request->filled('data_inicio')) {

            $query->whereDate(
                'data_entrada',
                '>=',
                $request->data_inicio
            );

        }


        if ($request->filled('data_fim')) {

            $query->whereDate(
                'data_entrada',
                '<=',
                $request->data_fim
            );

        }


        if ($request->filled('unidade')) {

            $query->where(
                'unidade_origem_id',
                $request->unidade
            );

        }


        if ($request->filled('analista')) {

            $query->where(
                'usuarios_id',
                $request->analista
            );

        }



        if ($request->filled('equipamento_categoria_id')) {

            $query->whereHas(
                'equipamento',
                function ($q) use ($request) {

                    $q->where(
                        'equipamento_categoria_id',
                        $request->equipamento_categoria_id
                    );

                }
            );

        }



        if ($request->filled('equipamento_id')) {

            $query->where(
                'equipamento_id',
                $request->equipamento_id
            );

        }



        if ($request->filled('equipamento_empresa_id')) {

            $query->where(
                'equipamento_empresa_id',
                $request->equipamento_empresa_id
            );

        }



        /*
        |--------------------------------------------------------------------------
        | BUSCA
        |--------------------------------------------------------------------------
        */


        $atendimentos = $query
            ->orderByDesc('data_entrada')
            ->get();



        $tempos = collect();



        foreach ($atendimentos as $atendimento) {


            if ($atendimento->entrega) {


                $inicio = Carbon::parse(
                    $atendimento->data_entrada
                );


                $fim = Carbon::parse(
                    $atendimento->entrega->data_movimentacao
                );


                $horas = $inicio->diffInHours($fim);



                $atendimento->data_devolucao =
                    Carbon::parse(
                        $atendimento->entrega->data_movimentacao
                    )
                    ->format('d/m/Y H:i');



                $atendimento->tempo_atendimento =
                    floor($horas / 24)
                    . 'd '
                    . ($horas % 24)
                    . 'h';



                $atendimento->horas_manutencao =
                    $horas;



                $tempos->push($horas);



            } else {


                $atendimento->data_devolucao = '-';

                $atendimento->tempo_atendimento = '-';

                $atendimento->horas_manutencao = 0;


            }

        }



        /*
        |--------------------------------------------------------------------------
        | INDICADORES
        |--------------------------------------------------------------------------
        */


        $total = $atendimentos->count();



        $tempoMedio = $tempos->count()
            ? round($tempos->avg()) . ' h'
            : '0 h';



        $menorTempo = $tempos->count()
            ? $tempos->min() . ' h'
            : '0 h';



        $maiorTempo = $tempos->count()
            ? $tempos->max() . ' h'
            : '0 h';



        /*
        |--------------------------------------------------------------------------
        | COMBOS
        |--------------------------------------------------------------------------
        */


        $categorias = EquipamentoCategoria::where('ativo', true)
            ->orderBy('descricao')
            ->get();



        $equipamentos = Equipamento::where('ativo', true)
            ->orderBy('descricao')
            ->get();



        $empresas = EquipamentoEmpresa::where('ativo', true)
            ->orderBy('razao_social')
            ->get();



        $unidades = Unidade::orderBy('unidade')
            ->get();



        $analistas = User::orderBy('nome')
            ->get();




        return view(
            'equipamento.relatorios.devolvidos',
            compact(
                'atendimentos',
                'categorias',
                'equipamentos',
                'empresas',
                'unidades',
                'analistas',
                'total',
                'tempoMedio',
                'menorTempo',
                'maiorTempo'
            )
        );

    }

}