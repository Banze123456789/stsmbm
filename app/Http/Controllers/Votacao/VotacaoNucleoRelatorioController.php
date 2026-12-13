<?php

namespace App\Http\Controllers\Votacao;

use App\Http\Controllers\Controller;
use App\Models\Votacao\VotacaoEvento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VotacaoNucleoRelatorioController extends Controller
{
    /**
     * Relatório de participação do Núcleo de Votação.
     *
     * O Núcleo pode selecionar:
     *
     * - Unidade
     * - Evento
     *
     * O evento é carregado somente quando estiver vinculado
     * à unidade selecionada em votacao_evento_unidades.
     */
    public function participacao(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | UNIDADES COM VOTAÇÃO
        |--------------------------------------------------------------------------
        |
        | Mostra somente unidades que possuem pelo menos um evento
        | de votação vinculado.
        |
        */

        $unidades = DB::table('votacao_evento_unidades as veu')

            ->join(
                'unidades as un',
                'un.idunidade',
                '=',
                'veu.idunidade'
            )

            ->select(
                'un.idunidade',
                'un.unidade'
            )

            ->distinct()

            ->orderBy(
                'un.unidade'
            )

            ->get();


        /*
        |--------------------------------------------------------------------------
        | VARIÁVEIS INICIAIS
        |--------------------------------------------------------------------------
        */

        $eventos = collect();

        $unidadeSelecionada = null;

        $eventoSelecionado = null;

        $participantes = collect();

        $resumoUnidades = [];

        $resumoCbos = [];

        $totalEleitores = 0;

        $totalVotos = 0;

        $totalNaoVotaram = 0;

        $percentual = 0;


        /*
        |--------------------------------------------------------------------------
        | UNIDADE SELECIONADA
        |--------------------------------------------------------------------------
        */

        if ($request->filled('idunidade')) {

            $unidadeSelecionada = $unidades->firstWhere(
                'idunidade',
                (int) $request->idunidade
            );


            /*
            |--------------------------------------------------------------------------
            | EVENTOS DA UNIDADE
            |--------------------------------------------------------------------------
            */

            if ($unidadeSelecionada) {

                $eventos = VotacaoEvento::query()

                    ->whereExists(function ($query) use ($unidadeSelecionada) {

                        $query->select(
                            DB::raw(1)
                        )

                            ->from(
                                'votacao_evento_unidades as veu'
                            )

                            ->whereColumn(
                                'veu.evento_id',
                                'votacao_eventos.id'
                            )

                            ->where(
                                'veu.idunidade',
                                $unidadeSelecionada->idunidade
                            );

                    })

                    ->orderByDesc(
                        'inicio'
                    )

                    ->get();
            }
        }


        /*
        |--------------------------------------------------------------------------
        | EVENTO SELECIONADO
        |--------------------------------------------------------------------------
        */

        if (
            $request->filled('idunidade')
            &&
            $request->filled('evento_id')
        ) {

            /*
            |--------------------------------------------------------------------------
            | VALIDA UNIDADE
            |--------------------------------------------------------------------------
            */

            if (!$unidadeSelecionada) {

                abort(
                    403,
                    'A unidade selecionada não é válida.'
                );
            }


            /*
            |--------------------------------------------------------------------------
            | VALIDA EVENTO + UNIDADE
            |--------------------------------------------------------------------------
            |
            | Não confiamos somente no select da tela.
            |
            | O evento precisa realmente estar vinculado
            | à unidade selecionada.
            |
            */

            $eventoSelecionado = VotacaoEvento::query()

                ->where(
                    'id',
                    $request->evento_id
                )

                ->whereExists(function ($query) use (
                    $unidadeSelecionada
                ) {

                    $query->select(
                        DB::raw(1)
                    )

                        ->from(
                            'votacao_evento_unidades as veu'
                        )

                        ->whereColumn(
                            'veu.evento_id',
                            'votacao_eventos.id'
                        )

                        ->where(
                            'veu.idunidade',
                            $unidadeSelecionada->idunidade
                        );

                })

                ->first();


            /*
            |--------------------------------------------------------------------------
            | EVENTO NÃO PERTENCE À UNIDADE
            |--------------------------------------------------------------------------
            */

            if (!$eventoSelecionado) {

                abort(
                    403,
                    'O evento selecionado não pertence à unidade informada.'
                );
            }


            /*
            |--------------------------------------------------------------------------
            | ELEITORES
            |--------------------------------------------------------------------------
            |
            | Mesma estrutura utilizada no relatório da Comissão.
            |
            */

            $query = DB::table('usuarios')

                ->select(

                    'usuarios.nome',

                    'usuarios.login as cpf',

                    'usuarios.idunidade',

                    'unidades.unidade',

                    'colaboradores.nr_conselho as conselho_classe',

                    'cbo.descricao as cbo',

                    'votacao_votos.ip',

                    'votacao_votos.dispositivo',

                    'votacao_votos.sistema_operacional',

                    'votacao_votos.navegador',

                    DB::raw("
                        CASE
                            WHEN votacao_votos.id IS NOT NULL
                            THEN 'Votou'
                            ELSE 'Não votou'
                        END AS status
                    ")

                )


                /*
                |--------------------------------------------------------------------------
                | UNIDADE
                |--------------------------------------------------------------------------
                */

                ->leftJoin(
                    'unidades',
                    'unidades.idunidade',
                    '=',
                    'usuarios.idunidade'
                )


                /*
                |--------------------------------------------------------------------------
                | COLABORADOR
                |--------------------------------------------------------------------------
                */

                ->leftJoin(
                    'colaboradores',
                    'colaboradores.id_colab',
                    '=',
                    'usuarios.id_colab'
                )


                /*
                |--------------------------------------------------------------------------
                | CBO
                |--------------------------------------------------------------------------
                */

                ->leftJoin(
                    'cbo',
                    'cbo.codigo',
                    '=',
                    'colaboradores.codigo'
                )


                /*
                |--------------------------------------------------------------------------
                | VOTO
                |--------------------------------------------------------------------------
                |
                | O voto é vinculado ao evento selecionado.
                |
                */

                ->leftJoin(
                    'votacao_votos',
                    function ($join) use ($eventoSelecionado) {

                        $join->on(
                            'votacao_votos.usuario_id',
                            '=',
                            'usuarios.id'
                        )

                            ->where(
                                'votacao_votos.evento_id',
                                '=',
                                $eventoSelecionado->id
                            );

                    }
                )


                /*
                |--------------------------------------------------------------------------
                | SOMENTE USUÁRIOS ATIVOS
                |--------------------------------------------------------------------------
                */

                ->where(
                    'usuarios.ativo',
                    true
                )


                /*
                |--------------------------------------------------------------------------
                | UNIDADE SELECIONADA PELO NÚCLEO
                |--------------------------------------------------------------------------
                */

                ->where(
                    'usuarios.idunidade',
                    $unidadeSelecionada->idunidade
                );


            /*
            |--------------------------------------------------------------------------
            | FILTRO DE CBO DO EVENTO
            |--------------------------------------------------------------------------
            */

            if ($eventoSelecionado->validar_cbo) {

                $cbos = DB::table(
                    'votacao_evento_cbos'
                )

                    ->where(
                        'evento_id',
                        $eventoSelecionado->id
                    )

                    ->pluck(
                        'cbo'
                    );


                $query->whereIn(
                    'colaboradores.codigo',
                    $cbos
                );
            }


            /*
            |--------------------------------------------------------------------------
            | EXECUTA CONSULTA
            |--------------------------------------------------------------------------
            */

            $participantes = $query

                ->orderBy(
                    'usuarios.nome'
                )

                ->get();


            /*
            |--------------------------------------------------------------------------
            | TOTAIS
            |--------------------------------------------------------------------------
            */

            $totalEleitores = $participantes->count();

            $totalVotos = $participantes

                ->where(
                    'status',
                    'Votou'
                )

                ->count();


            $totalNaoVotaram = $participantes

                ->where(
                    'status',
                    'Não votou'
                )

                ->count();


            /*
            |--------------------------------------------------------------------------
            | PERCENTUAL
            |--------------------------------------------------------------------------
            */

            if ($totalEleitores > 0) {

                $percentual = number_format(

                    (
                        $totalVotos
                        /
                        $totalEleitores
                    ) * 100,

                    2,

                    ',',

                    '.'

                );
            }


            /*
            |--------------------------------------------------------------------------
            | RESUMO POR UNIDADE
            |--------------------------------------------------------------------------
            */

            $resumoUnidades = $participantes

                ->groupBy(
                    function ($usuario) {

                        return $usuario->unidade
                            ??
                            'Sem unidade';

                    }
                )

                ->map(function ($usuarios) {

                    $total = $usuarios->count();


                    $votaram = $usuarios

                        ->where(
                            'status',
                            'Votou'
                        )

                        ->count();


                    $naoVotaram = $usuarios

                        ->where(
                            'status',
                            'Não votou'
                        )

                        ->count();


                    $percentual = 0;


                    if ($total > 0) {

                        $percentual = number_format(

                            (
                                $votaram
                                /
                                $total
                            ) * 100,

                            2,

                            ',',

                            '.'

                        );
                    }


                    return [

                        'unidade' =>
                            $usuarios->first()->unidade
                            ??
                            'Sem unidade',

                        'total' =>
                            $total,

                        'votaram' =>
                            $votaram,

                        'nao_votaram' =>
                            $naoVotaram,

                        'percentual' =>
                            $percentual,

                    ];

                })

                ->values();


            /*
            |--------------------------------------------------------------------------
            | RESUMO POR CBO
            |--------------------------------------------------------------------------
            */

            $resumoCbos = $participantes

                ->groupBy(
                    function ($usuario) {

                        return $usuario->cbo
                            ??
                            'Sem CBO';

                    }
                )

                ->map(function ($usuarios) {

                    $total = $usuarios->count();


                    $votaram = $usuarios

                        ->where(
                            'status',
                            'Votou'
                        )

                        ->count();


                    $naoVotaram = $usuarios

                        ->where(
                            'status',
                            'Não votou'
                        )

                        ->count();


                    $percentual = 0;


                    if ($total > 0) {

                        $percentual = number_format(

                            (
                                $votaram
                                /
                                $total
                            ) * 100,

                            2,

                            ',',

                            '.'

                        );
                    }


                    return [

                        'cbo' =>
                            $usuarios->first()->cbo
                            ??
                            'Sem CBO',

                        'total' =>
                            $total,

                        'votaram' =>
                            $votaram,

                        'nao_votaram' =>
                            $naoVotaram,

                        'percentual' =>
                            $percentual,

                    ];

                })

                ->values();

        }


        /*
        |--------------------------------------------------------------------------
        | RETORNO PARA VIEW
        |--------------------------------------------------------------------------
        */

        return view(

            'votacao.nucleo.participacao',

            compact(

                'unidades',

                'eventos',

                'unidadeSelecionada',

                'eventoSelecionado',

                'participantes',

                'totalEleitores',

                'totalVotos',

                'totalNaoVotaram',

                'percentual',

                'resumoUnidades',

                'resumoCbos'

            )

        );
    }


    /**
     * Retorna os eventos vinculados à unidade selecionada.
     *
     * Usado pelo select de eventos da tela do Núcleo.
     */
    public function eventosPorUnidade($idunidade)
    {
        $eventos = VotacaoEvento::query()

            ->whereExists(function ($query) use ($idunidade) {

                $query->select(
                    DB::raw(1)
                )

                    ->from(
                        'votacao_evento_unidades as veu'
                    )

                    ->whereColumn(
                        'veu.evento_id',
                        'votacao_eventos.id'
                    )

                    ->where(
                        'veu.idunidade',
                        $idunidade
                    );

            })

            ->orderByDesc(
                'inicio'
            )

            ->get();


        return response()->json(
            $eventos
        );
    }
}