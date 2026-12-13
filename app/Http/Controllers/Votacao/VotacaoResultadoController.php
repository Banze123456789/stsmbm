<?php

namespace App\Http\Controllers\Votacao;

use App\Http\Controllers\Controller;
use App\Models\Unidade;
use App\Models\Votacao\VotacaoCandidato;
use App\Models\Votacao\VotacaoEvento;
use App\Models\Votacao\VotacaoEventoUnidade;
use App\Models\Votacao\VotacaoVoto;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VotacaoResultadoController extends Controller
{

    /**
     * Lista as unidades disponíveis para resultado.
     */
   public function listar()
{
    $usuario = Auth::user();

    $unidadeUsuario = Unidade::where(
        'idunidade',
        $usuario->idunidade
    )->first();


    $query = DB::table('votacao_evento_unidades as veu')

        ->join(
            'unidades as u',
            'u.idunidade',
            '=',
            'veu.idunidade'
        )

        ->join(
            'votacao_eventos as ve',
            've.id',
            '=',
            'veu.evento_id'
        )

        ->where('ve.ativo', true)

        ->whereNotNull('ve.resultado_em');



    /*
    |--------------------------------------------------------------------------
    | CTA visualiza todas as unidades
    |--------------------------------------------------------------------------
    */

    if (
        !$unidadeUsuario ||
        !$unidadeUsuario->is_cta
    ) {

        $query->where(
            'veu.idunidade',
            $usuario->idunidade
        );

    }



    $unidades = $query

        ->select(

            'veu.idunidade',

            'u.unidade as nome_unidade',

            DB::raw('MIN(ve.id) as id'),

            DB::raw('MIN(ve.inicio) as inicio'),

            DB::raw('MAX(ve.fim) as fim'),

            've.resultado_em'

        )

        ->groupBy(

            'veu.idunidade',

            'u.unidade',

            've.resultado_em'

        )

        ->orderBy(
            'u.unidade'
        )

        ->orderBy(
            've.resultado_em'
        )

        ->get();



    return view(
        'votacao.resultado.listar',
        compact('unidades')
    );
}


    /**
     * Resultado consolidado da unidade.
     * Porém cada evento será apurado separado.
     */
    public function index($eventoId)
    {

        $eventoBase = VotacaoEvento::findOrFail(
            $eventoId
        );


        /*
        |--------------------------------------------------------------------------
        | Descobre a unidade do evento
        |--------------------------------------------------------------------------
        */

        $idUnidade = VotacaoEventoUnidade::where(
            'evento_id',
            $eventoBase->id
        )->value('idunidade');



        if (!$idUnidade) {

            abort(
                404,
                'Evento sem unidade vinculada.'
            );

        }



        /*
        |--------------------------------------------------------------------------
        | Validação de acesso
        |--------------------------------------------------------------------------
        */

        $usuario = Auth::user();


        $unidadeUsuario = Unidade::where(
            'idunidade',
            $usuario->idunidade
        )->first();



        if (

            !$unidadeUsuario ||

            (
                !$unidadeUsuario->is_cta &&

                !$this->usuarioParticipaEvento(
                    $eventoBase->id,
                    $usuario->idunidade
                )

            )

        ) {

            abort(
                403,
                'Usuário sem permissão para visualizar este resultado.'
            );

        }



        /*
        |--------------------------------------------------------------------------
        | Busca todos os eventos desta unidade
        |--------------------------------------------------------------------------
        */

        $resultadoReferencia = Carbon::parse($eventoBase->resultado_em);


        $idsEventos = VotacaoEventoUnidade::where(
                'idunidade',
                $idUnidade
            )
            ->whereHas('evento', function ($query) use ($resultadoReferencia) {

                $query->whereDate(
                        'resultado_em',
                        $resultadoReferencia->format('Y-m-d')
                    )
                    ->whereTime(
                        'resultado_em',
                        $resultadoReferencia->format('H:i:s')
                    );

            })
            ->pluck('evento_id');


        $eventos = VotacaoEvento::whereIn(
            'id',
            $idsEventos
        )

        ->where('ativo', true)

        ->orderBy('id')

        ->get();




        if ($eventos->isEmpty()) {

            abort(404);

        }



        /*
        |--------------------------------------------------------------------------
        | Cada evento terá sua própria apuração
        |--------------------------------------------------------------------------
        */


        $resultados = [];



        foreach ($eventos as $evento) {


            $resultados[] = [

                'evento' => $evento,

                'resumo' => $this->obterResumoEvento(
                    $evento->id,
                    $idUnidade
                ),

                'ranking' => $this->obterRankingEvento(
                    $evento->id
                ),

            ];


        }



        return view(

            'votacao.resultado.index',

            [

                'unidadeNome' => $this->nomeUnidade(
                    $idUnidade
                ),

                'resultados' => $resultados,

            ]

        );

    }

        /**
     * Verifica se a unidade do usuário participa do evento.
     */
    private function usuarioParticipaEvento(
        int $eventoId,
        int $idUnidade
    ): bool {

        return VotacaoEventoUnidade::where(
                'evento_id',
                $eventoId
            )
            ->where(
                'idunidade',
                $idUnidade
            )
            ->exists();

    }



    /**
     * Retorna nome da unidade.
     */
    private function nomeUnidade($idUnidade): string
    {

        return Unidade::where(
                'idunidade',
                $idUnidade
            )
            ->value('unidade')
            ??
            'Unidade';

    }




    /**
     * Resumo individual do evento.
     */
    private function obterResumoEvento(
        int $eventoId,
        int $idUnidade
    ): array {

        /*
        |--------------------------------------------------------------------------
        | TOTAL DE ELEITORES HABILITADOS
        |--------------------------------------------------------------------------
        | Replica os critérios do Relatório de Participação: usuários ativos,
        | aplicando filtros de unidade e CBO somente quando configurados no evento.
        */

        $evento = VotacaoEvento::findOrFail($eventoId);

        $queryEleitores = DB::table('usuarios')
            ->leftJoin(
                'colaboradores',
                'colaboradores.id_colab',
                '=',
                'usuarios.id_colab'
            )
            ->where('usuarios.ativo', true);

        if ($evento->validar_unidade) {
            $unidadesPermitidas = DB::table('votacao_evento_unidades')
                ->where('evento_id', $eventoId)
                ->pluck('idunidade');

            $queryEleitores->whereIn(
                'usuarios.idunidade',
                $unidadesPermitidas
            );
        }

        if ($evento->validar_cbo) {
            $cbosPermitidos = DB::table('votacao_evento_cbos')
                ->where('evento_id', $eventoId)
                ->pluck('cbo');

            $queryEleitores->whereIn(
                'colaboradores.codigo',
                $cbosPermitidos
            );
        }

        $totalEleitores = $queryEleitores
            ->distinct()
            ->count('usuarios.id');

        return [

            'total_candidatos' => VotacaoCandidato::where(
                    'evento_id',
                    $eventoId
                )
                ->where(
                    'ativo',
                    true
                )
                ->count(),



            'total_votos' => VotacaoVoto::where(
                    'evento_id',
                    $eventoId
                )
                ->where(
                    'ativo',
                    true
                )
                ->where(
                    'tipo_voto',
                    'CANDIDATO'
                )
                ->count(),



            'total_brancos' => VotacaoVoto::where(
                    'evento_id',
                    $eventoId
                )
                ->where(
                    'ativo',
                    true
                )
                ->where(
                    'tipo_voto',
                    'BRANCO'
                )
                ->count(),



            'total_nulos' => VotacaoVoto::where(
                    'evento_id',
                    $eventoId
                )
                ->where(
                    'ativo',
                    true
                )
                ->where(
                    'tipo_voto',
                    'NULO'
                )
                ->count(),



            'total_eleitores' => $totalEleitores,

            'total_votantes' => VotacaoVoto::where(
                    'evento_id',
                    $eventoId
                )
                ->where(
                    'ativo',
                    true
                )
                ->whereNotNull('usuario_id')
                ->distinct('usuario_id')
                ->count('usuario_id'),


        ];

    }





    /**
     * Ranking individual por evento.
     */
    private function obterRankingEvento(
        int $eventoId
    ): array {


        $totalVotos = VotacaoVoto::where(
                'evento_id',
                $eventoId
            )
            ->where(
                'ativo',
                true
            )
            ->where(
                'tipo_voto',
                'CANDIDATO'
            )
            ->count();




        $candidatos = DB::table(
                'votacao_candidatos as c'
            )


            ->leftJoin(
                'votacao_votos as v',
                function ($join) use ($eventoId) {


                    $join->on(
                        'v.candidato_id',
                        '=',
                        'c.id'
                    )

                    ->where(
                        'v.evento_id',
                        $eventoId
                    )

                    ->where(
                        'v.ativo',
                        true
                    )

                    ->where(
                        'v.tipo_voto',
                        'CANDIDATO'
                    );


                }
            )


            ->where(
                'c.evento_id',
                $eventoId
            )


            ->where(
                'c.ativo',
                true
            )


            ->select(

                'c.id',

                'c.nome_exibicao',

                'c.unidade',

                'c.cargo',

                'c.foto',

                DB::raw(
                    'COUNT(v.id) as votos'
                )

            )


            ->groupBy(

                'c.id',

                'c.nome_exibicao',

                'c.unidade',

                'c.cargo',

                'c.foto'

            )


            ->orderByDesc(
                DB::raw(
                    'COUNT(v.id)'
                )
            )


            ->orderBy(
                'c.nome_exibicao'
            )


            ->get();





        foreach ($candidatos as $candidato) {


            $candidato->votos = (int) $candidato->votos;


            $candidato->percentual =
                $this->calcularPercentual(

                    $candidato->votos,

                    $totalVotos

                );


        }





        return $candidatos->toArray();

    }





    /**
     * Calcula percentual.
     */
    private function calcularPercentual(
        int $votos,
        int $totalVotos
    ): float {


        if ($totalVotos <= 0) {

            return 0;

        }


        return round(
            ($votos / $totalVotos) * 100,
            2
        );

    }

}