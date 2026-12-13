<?php

namespace App\Http\Controllers\Votacao;

use App\Http\Controllers\Controller;
use App\Models\Votacao\VotacaoEvento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VotacaoRelatorioController extends Controller
{
    public function participacao(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | USUÁRIO LOGADO
        |--------------------------------------------------------------------------
        */

        $usuario = $request->user();

        $idUnidadeUsuario = $usuario->idunidade;


        /*
        |--------------------------------------------------------------------------
        | EVENTOS PERMITIDOS PARA A COMISSÃO
        |--------------------------------------------------------------------------
        |
        | O usuário somente poderá visualizar eventos que possuam sua unidade
        | cadastrada em votacao_evento_unidades.
        |
        */

        $eventos = VotacaoEvento::query()
            ->whereExists(function ($query) use ($idUnidadeUsuario) {

                $query->select(DB::raw(1))
                    ->from('votacao_evento_unidades as veu')
                    ->whereColumn(
                        'veu.evento_id',
                        'votacao_eventos.id'
                    )
                    ->where(
                        'veu.idunidade',
                        $idUnidadeUsuario
                    );

            })
            ->orderByDesc('inicio')
            ->get();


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
        | BUSCA EVENTO
        |--------------------------------------------------------------------------
        */

        if ($request->evento_id) {

            /*
            |--------------------------------------------------------------------------
            | VALIDA NOVAMENTE A PERMISSÃO DO EVENTO
            |--------------------------------------------------------------------------
            |
            | Não basta esconder o evento no select.
            | Também validamos aqui para impedir acesso direto pela URL.
            |
            */

            $eventoSelecionado = VotacaoEvento::query()

                ->where(
                    'id',
                    $request->evento_id
                )

                ->whereExists(function ($query) use ($idUnidadeUsuario) {

                    $query->select(DB::raw(1))
                        ->from('votacao_evento_unidades as veu')
                        ->whereColumn(
                            'veu.evento_id',
                            'votacao_eventos.id'
                        )
                        ->where(
                            'veu.idunidade',
                            $idUnidadeUsuario
                        );

                })

                ->first();


            /*
            |--------------------------------------------------------------------------
            | EVENTO NÃO PERMITIDO
            |--------------------------------------------------------------------------
            */

            if (! $eventoSelecionado) {

                abort(
                    403,
                    'Você não possui permissão para visualizar este evento.'
                );

            }


            /*
            |--------------------------------------------------------------------------
            | ELEITORES DO EVENTO
            |--------------------------------------------------------------------------
            |
            | Busca usuários ativos considerando:
            |
            | - Unidade permitida
            | - CBO permitido
            |
            | Quando a regra não está ativa,
            | considera todos.
            |
            */

            $query = DB::table('usuarios')

                ->select(

                    'usuarios.nome',

                    'usuarios.login as cpf',

                    'usuarios.idunidade',

                    'unidades.unidade',

                    'cbo.descricao as cbo',

                    'votacao_votos.dispositivo',
                    'votacao_votos.sistema_operacional',
                    'votacao_votos.navegador',
                    'votacao_votos.ip',

                    DB::raw("
                        CASE
                            WHEN votacao_votos.id IS NOT NULL
                            THEN 'Votou'
                            ELSE 'Não votou'
                        END AS status
                    ")

                )

                ->leftJoin(
                    'unidades',
                    'unidades.idunidade',
                    '=',
                    'usuarios.idunidade'
                )

                ->leftJoin(
                    'colaboradores',
                    'colaboradores.id_colab',
                    '=',
                    'usuarios.id_colab'
                )

                ->leftJoin(
                    'cbo',
                    'cbo.codigo',
                    '=',
                    'colaboradores.codigo'
                )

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

                ->where(
                    'usuarios.ativo',
                    true
                );


            /*
            |--------------------------------------------------------------------------
            | FILTRO UNIDADE
            |--------------------------------------------------------------------------
            */

            if ($eventoSelecionado->validar_unidade) {

                $unidades = DB::table('votacao_evento_unidades')

                    ->where(
                        'evento_id',
                        $eventoSelecionado->id
                    )

                    ->pluck('idunidade');

                $query->whereIn(
                    'usuarios.idunidade',
                    $unidades
                );

            }


            /*
            |--------------------------------------------------------------------------
            | FILTRO CBO
            |--------------------------------------------------------------------------
            */

            if ($eventoSelecionado->validar_cbo) {

                $cbos = DB::table('votacao_evento_cbos')

                    ->where(
                        'evento_id',
                        $eventoSelecionado->id
                    )

                    ->pluck('cbo');

                $query->whereIn(
                    'colaboradores.codigo',
                    $cbos
                );

            }


            /*
            |--------------------------------------------------------------------------
            | EXECUTA CONSULTA DOS ELEITORES
            |--------------------------------------------------------------------------
            */

            $participantes = $query

                ->orderBy(
                    'usuarios.nome'
                )

                ->get();


            /*
            |--------------------------------------------------------------------------
            | TOTALIZADORES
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


            if ($totalEleitores > 0) {

                $percentual = number_format(

                    ($totalVotos / $totalEleitores) * 100,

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
                    'idunidade'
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

                            ($votaram / $total) * 100,

                            2,

                            ',',

                            '.'

                        );

                    }


                    return [

                        'unidade' => $usuarios->first()->unidade
                            ?? 'Sem unidade',

                        'total' => $total,

                        'votaram' => $votaram,

                        'nao_votaram' => $naoVotaram,

                        'percentual' => $percentual,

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

                            ($votaram / $total) * 100,

                            2,

                            ',',

                            '.'

                        );

                    }


                    return [

                        'cbo' => $usuarios->first()->cbo
                            ??
                            'Sem CBO',

                        'total' => $total,

                        'votaram' => $votaram,

                        'nao_votaram' => $naoVotaram,

                        'percentual' => $percentual,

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

            'votacao.relatorios.participacao',

            compact(

                'eventos',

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
}