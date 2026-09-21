<?php

namespace App\Services;

use App\Models\Votacao\VotacaoEvento;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class VotacaoElegibilidadeService
{

    public function validar(VotacaoEvento $evento, User $usuario): array
    {


        // =====================================
        // 1 - Evento válido
        // =====================================

        if (!$evento->ativo) {

            return [
                'permitido' => false,
                'mensagem' => 'Esta votação está inativa.'
            ];

        }





        // =====================================
        // 2 - Período da votação
        // =====================================

        $agora = now();



        if ($agora->lt($evento->inicio)) {

            return [
                'permitido' => false,
                'mensagem' => 'A votação ainda não iniciou.'
            ];

        }





        if ($agora->gt($evento->fim)) {

            return [
                'permitido' => false,
                'mensagem' => 'A votação foi encerrada.'
            ];

        }





        // =====================================
        // 3 - Usuário ativo
        // =====================================

        if (!$usuario->ativo) {

            return [
                'permitido' => false,
                'mensagem' => 'Usuário inativo no sistema.'
            ];

        }





        // =====================================
        // 4 - Validar Unidade
        // =====================================

        /*
        |--------------------------------------------------------------------------
        | Regra:
        |
        | - validar_unidade falso:
        |       Todos podem votar.
        |
        | - validar_unidade verdadeiro:
        |       Só valida se existirem unidades cadastradas.
        |
        | - Sem unidades cadastradas:
        |       Considera votação aberta.
        |--------------------------------------------------------------------------
        */


        if ($evento->validar_unidade) {



            $unidadesConfiguradas =

                $evento->unidadesPermitidas();



            if ($unidadesConfiguradas->exists()) {



                $unidadePermitida =

                    $unidadesConfiguradas

                    ->where(
                        'idunidade',
                        $usuario->idunidade
                    )

                    ->exists();





                if (!$unidadePermitida) {

                    return [
                        'permitido' => false,
                        'mensagem' =>
                        'Sua unidade não está autorizada para esta votação.'
                    ];

                }


            }


        }







        // =====================================
        // 5 - Validar CBO
        // =====================================

        /*
        |--------------------------------------------------------------------------
        | Regra:
        |
        | - validar_cbo falso:
        |       Todos podem votar.
        |
        | - validar_cbo verdadeiro:
        |       Só valida se existirem CBOs cadastrados.
        |
        | - Sem CBO cadastrado:
        |       Considera votação aberta.
        |--------------------------------------------------------------------------
        */



        if ($evento->validar_cbo) {



            $cbosConfigurados =

                $evento->cbosPermitidos();





            if ($cbosConfigurados->exists()) {



                if (!$usuario->id_colab) {


                    return [
                        'permitido' => false,
                        'mensagem' =>
                        'Usuário não possui colaborador vinculado.'
                    ];


                }







                $colaborador = DB::table('colaboradores')

                    ->where(
                        'id_colab',
                        $usuario->id_colab
                    )

                    ->first();






                if (!$colaborador) {


                    return [
                        'permitido' => false,
                        'mensagem' =>
                        'Colaborador não encontrado.'
                    ];


                }







                $cboPermitido =

                    $cbosConfigurados

                    ->where(
                        'cbo',
                        $colaborador->codigo
                    )

                    ->exists();







                if (!$cboPermitido) {


                    return [
                        'permitido' => false,
                        'mensagem' =>
                        'Seu CBO não está autorizado para esta votação.'
                    ];


                }


            }


        }







        // =====================================
        // 6 - Eleitor autorizado
        // =====================================


        return [

            'permitido' => true,

            'mensagem' => 'Eleitor autorizado.'

        ];


    }

}