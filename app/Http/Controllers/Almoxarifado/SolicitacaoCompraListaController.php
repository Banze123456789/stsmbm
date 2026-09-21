<?php

namespace App\Http\Controllers\Almoxarifado;

use App\Http\Controllers\Controller;
use App\Models\Almoxarifado\AlmoxarifadoSolicitacaoCompra;
use App\Services\Almoxarifado\SolicitacaoCompraService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SolicitacaoCompraListaController extends Controller
{
    public function index()
    {
        $solicitacoes = AlmoxarifadoSolicitacaoCompra::with([

            'usuario',

            'aprovador',

            'reprovador',

        ])
            ->orderByDesc('id')
            ->get();

        return view(
            'almoxarifado.solicitacao_compra.lista',
            compact('solicitacoes')
        );
    }

    public function show($id)
    {
        $solicitacao = AlmoxarifadoSolicitacaoCompra::with([

            'usuario',

            'aprovador',

            'reprovador',

            'itens.material',

        ])
            ->findOrFail($id);

        return view(
            'almoxarifado.solicitacao_compra.show',
            compact('solicitacao')
        );
    }

    public function aprovar($id)
    {
        $solicitacao =
            AlmoxarifadoSolicitacaoCompra::findOrFail($id);

        if ($solicitacao->status != 'ABERTA') {

            return back()
                ->with(
                    'error',
                    'Esta solicitação não pode mais ser aprovada, pois já foi processada.'
                );
        }

        $solicitacao->update([

            'status' => 'APROVADA',

            'aprovado_por' => Auth::id(),

            'aprovado_em' => now(),

        ]);

        return back()
            ->with(
                'success',
                'Solicitação aprovada com sucesso.'
            );
    }

    public function reprovar(
        Request $request,
        $id
    ) {
        $request->validate([

            'motivo_reprovacao' =>
                'required|string',

        ]);

        $solicitacao =
            AlmoxarifadoSolicitacaoCompra::findOrFail($id);

        if ($solicitacao->status != 'ABERTA') {

            return back()
                ->with(
                    'error',
                    'Esta solicitação não pode mais ser reprovada, pois já foi processada.'
                );
        }

        $solicitacao->update([

            'status' => 'REPROVADA',

            'reprovado_por' => Auth::id(),

            'reprovado_em' => now(),

            'motivo_reprovacao' =>
                $request->motivo_reprovacao,

        ]);

        return back()
            ->with(
                'success',
                'Solicitação reprovada.'
            );
    }

    public function excel(
        $id,
        SolicitacaoCompraService $service
    ) {

        /*
        |--------------------------------------------------------------------------
        | SOLICITAÇÃO
        |--------------------------------------------------------------------------
        */

        $solicitacao =
            AlmoxarifadoSolicitacaoCompra::with([

                'usuario',

                'aprovador',

                'itens.material',

            ])
                ->findOrFail($id);


        /*
        |--------------------------------------------------------------------------
        | ITENS DA SOLICITAÇÃO
        |--------------------------------------------------------------------------
        |
        | A chave é MATERIAL + UNIDADE.
        |
        */

        $itensExcel = $solicitacao->itens

            ->where(
                'origem',
                '!=',
                'EXCLUIDO'
            )

            ->groupBy(function ($item) {

                return

                    $item->material_id
                    . '|'
                    . mb_strtoupper(
                        trim(
                            (string)
                            $item->unidade_snapshot
                        )
                    );

            })

            ->map(function ($grupo) {

                $item =
                    $grupo->first();

                $item->quantidade_sugerida_total =
                    $grupo->sum(
                        'quantidade_sugerida'
                    );

                $item->quantidade_solicitada_total =
                    $grupo->sum(
                        'quantidade_solicitada'
                    );

                $item->estoque_total =
                    $grupo->sum(
                        'em_estoque'
                    );

                $item->valor_total_calculado =

                    ($item->valor_unitario ?? 0)

                    *

                    $item->quantidade_solicitada_total;

                return $item;

            });


        /*
        |--------------------------------------------------------------------------
        | SAÍDAS
        |--------------------------------------------------------------------------
        */

        $saidas = $service->listar(

            $solicitacao->mes,

            $solicitacao->ano,

            null

        );


        /*
        |--------------------------------------------------------------------------
        | TOTAL DE SAÍDA POR MATERIAL
        |--------------------------------------------------------------------------
        */

        $normalizarTipo = function ($nome) {

            $nome = str_replace(
                [
                    "\xC2\xA0",
                    "\xE2\x80\x8B",
                    "\xEF\xBB\xBF"
                ],
                ' ',
                (string) $nome
            );

            $nome = preg_replace(
                '/\s+/u',
                ' ',
                trim($nome)
            );

            return mb_strtoupper($nome);
        };

        $totaisPorTipo = $saidas

            ->groupBy(function ($item) use ($normalizarTipo) {

                return $normalizarTipo(
                    $item->nome
                );

            })

            ->map(function ($grupo) {

                return $grupo->sum(
                    'quantidade'
                );

            });



        /*
        |--------------------------------------------------------------------------
        | CONSOLIDA SAÍDAS POR MATERIAL + UNIDADE
        |--------------------------------------------------------------------------
        */

        $saidasConsolidadas = $saidas

            ->groupBy(function ($item) {

                return

                    $item->id
                    . '|'
                    . mb_strtoupper(
                        trim(
                            (string)
                            $item->unidade
                        )
                    );

            })

            ->map(function ($grupo) use (
                $totaisPorTipo,
                $normalizarTipo
            ) {

                $primeiro =
                    $grupo->first();

                $quantidade =
                    $grupo->sum(
                        'quantidade'
                    );

                $tipo = $normalizarTipo(
                    $primeiro->nome
                );

                $totalMaterial =
                    $totaisPorTipo[$tipo]
                    ?? 0;

                $percentual = 0;

                if ($totalMaterial > 0) {

                    $percentual =

                        (
                            $quantidade
                            /
                            $totalMaterial
                        )
                        *
                        100;

                }

                return (object) [

                    'id' =>
                        $primeiro->id,

                    'codigo' =>
                        $primeiro->codigo,

                    'nome' =>
                        $primeiro->nome,

                    'marca' =>
                        $primeiro->marca,

                    'modelo' =>
                        $primeiro->modelo,

                    'unidade' =>
                        $primeiro->unidade,

                    'centro_custo' =>
                        $primeiro->centro_custo,

                    'quantidade' =>
                        $quantidade,

                    'percentual' =>
                        round(
                            $percentual,
                            1
                        ),

                ];

            })

            ->values();


        /*
        |--------------------------------------------------------------------------
        | TABELA PRINCIPAL
        |--------------------------------------------------------------------------
        */

        $linhas = collect();


        foreach (
            $saidasConsolidadas
            as $saida
        ) {

            $chave =

                $saida->id
                . '|'
                . mb_strtoupper(
                    trim(
                        (string)
                        $saida->unidade
                    )
                );


            $itemSolicitacao =
                $itensExcel->get(
                    $chave
                );


            /*
            |--------------------------------------------------------------------------
            | SITUAÇÃO
            |--------------------------------------------------------------------------
            */

            $situacao = 'AUTOMÁTICO';

            if ($itemSolicitacao) {

                $situacao = match (
                    $itemSolicitacao->origem
                ) {

                    'MANUAL' =>
                        'MANUAL',

                    'ALTERADO' =>
                        'ALTERADO',

                    default =>
                        'AUTOMÁTICO',

                };

            }


            /*
            |--------------------------------------------------------------------------
            | DADOS DA SOLICITAÇÃO
            |--------------------------------------------------------------------------
            */

            $quantidadeSugerida =

                $itemSolicitacao
                    ? (
                        $itemSolicitacao
                            ->quantidade_sugerida_total
                        ?? 0
                    )
                    : 0;


            $quantidadeSolicitada =

                $itemSolicitacao
                    ? (
                        $itemSolicitacao
                            ->quantidade_solicitada_total
                        ?? 0
                    )
                    : 0;


            $estoque =

                $itemSolicitacao
                    ? (
                        $itemSolicitacao
                            ->estoque_total
                        ?? 0
                    )
                    : 0;


            $valorUnitario =

                $itemSolicitacao
                    ? (
                        $itemSolicitacao
                            ->valor_unitario
                        ?? 0
                    )
                    : 0;


            $valorTotal =

                $valorUnitario
                *
                $quantidadeSolicitada;


            /*
            |--------------------------------------------------------------------------
            | LINHA
            |--------------------------------------------------------------------------
            */

            $linhas->push(

                (object) [

                    'material_id' =>
                        $saida->id,

                    /*
                    |--------------------------------------------------------------------------
                    | CÓDIGO TOVS
                    |--------------------------------------------------------------------------
                    */

                    'codigo_tovs' =>
                        $saida->codigo,

                    'nome' =>
                        $saida->nome,

                    'marca' =>

                        $itemSolicitacao
                            ? (
                                $itemSolicitacao
                                    ->marca_snapshot
                                ??
                                $saida->marca
                                ??
                                null
                            )
                            :
                            $saida->marca,

                    'modelo' =>

                        $itemSolicitacao
                            ? (
                                $itemSolicitacao
                                    ->modelo_snapshot
                                ??
                                $saida->modelo
                                ??
                                null
                            )
                            :
                            $saida->modelo,

                    'unidade' =>
                        $saida->unidade,

                    'centro_custo' =>

                        $itemSolicitacao
                            ? (
                                $itemSolicitacao
                                    ->centro_custo_snapshot
                                ??
                                $saida->centro_custo
                                ??
                                null
                            )
                            :
                            $saida->centro_custo,

                    /*
                    |--------------------------------------------------------------------------
                    | % E QTD SAÍDA
                    |--------------------------------------------------------------------------
                    */

                    'percentual' =>
                        $saida->percentual,

                    'quantidade_saida' =>
                        $saida->quantidade,

                    /*
                    |--------------------------------------------------------------------------
                    | DADOS DA SOLICITAÇÃO
                    |--------------------------------------------------------------------------
                    */

                    'quantidade_sugerida' =>
                        $quantidadeSugerida,

                    'quantidade_solicitada' =>
                        $quantidadeSolicitada,

                    'situacao' =>
                        $situacao,

                    'valor_unitario' =>
                        $valorUnitario,

                    'valor_total' =>
                        $valorTotal,

                    'numero_solicitacao_compra' =>

                        $itemSolicitacao
                            ? (
                                $itemSolicitacao
                                    ->numero_solicitacao_compra
                                ?? null
                            )
                            :
                            null,

                    /*
                    |--------------------------------------------------------------------------
                    | DATA APROVAÇÃO
                    |--------------------------------------------------------------------------
                    */

                    'data_aprovacao' =>
                        $solicitacao->aprovado_em,

                    'estoque' =>
                        $estoque,

                    'observacao' =>

                        $itemSolicitacao
                            ? (
                                $itemSolicitacao
                                    ->observacao
                                ?? null
                            )
                            :
                            null,

                ]

            );

        }


        /*
        |--------------------------------------------------------------------------
        | MATERIAIS MANUAIS SEM SAÍDA
        |--------------------------------------------------------------------------
        */

        foreach (
            $itensExcel
            as $chave => $item
        ) {

            $existe =

                $saidasConsolidadas

                    ->contains(
                        function ($saida) use ($item) {

                            return

                                $saida->id
                                ==
                                $item->material_id

                                &&

                                mb_strtoupper(
                                    trim(
                                        (string)
                                        $saida->unidade
                                    )
                                )

                                ===

                                mb_strtoupper(
                                    trim(
                                        (string)
                                        $item->unidade_snapshot
                                    )
                                );

                        }
                    );


            if ($existe) {

                continue;

            }


            /*
            |--------------------------------------------------------------------------
            | CÓDIGO TOVS
            |--------------------------------------------------------------------------
            */

            $codigoTovs =

                optional(
                    $item->material
                )->codigo;


            /*
            |--------------------------------------------------------------------------
            | SITUAÇÃO
            |--------------------------------------------------------------------------
            */

            $situacao = match (
                $item->origem
            ) {

                'MANUAL' =>
                    'MANUAL',

                'ALTERADO' =>
                    'ALTERADO',

                default =>
                    'AUTOMÁTICO',

            };


            $linhas->push(

                (object) [

                    'material_id' =>
                        $item->material_id,

                    'codigo_tovs' =>
                        $codigoTovs,

                    'nome' =>
                        $item->nome_snapshot,

                    'marca' =>
                        $item->marca_snapshot,

                    'modelo' =>
                        $item->modelo_snapshot,

                    'unidade' =>
                        $item->unidade_snapshot,

                    'centro_custo' =>
                        $item->centro_custo_snapshot,

                    'percentual' =>
                        0,

                    'quantidade_saida' =>
                        0,

                    'quantidade_sugerida' =>

                        $item
                            ->quantidade_sugerida_total

                        ??
                        0,

                    'quantidade_solicitada' =>

                        $item
                            ->quantidade_solicitada_total

                        ??
                        0,

                    'situacao' =>
                        $situacao,

                    'valor_unitario' =>

                        $item->valor_unitario

                        ??
                        0,

                    'valor_total' =>

                        $item
                            ->valor_total_calculado

                        ??
                        0,

                    'numero_solicitacao_compra' =>

                        $item
                            ->numero_solicitacao_compra

                        ??
                        null,

                    'data_aprovacao' =>
                        $solicitacao->aprovado_em,

                    'estoque' =>

                        $item
                            ->estoque_total

                        ??
                        0,

                    'observacao' =>

                        $item->observacao

                        ??
                        null,

                ]

            );

        }


        /*
        |--------------------------------------------------------------------------
        | ORDENAÇÃO
        |--------------------------------------------------------------------------
        */

        $linhas = $linhas

            ->sortBy([

                [
                    'nome',
                    'asc'
                ],

                [
                    'unidade',
                    'asc'
                ],

            ])

            ->values();


        /*
        |--------------------------------------------------------------------------
        | CONSOLIDADO DE SAÍDAS
        |--------------------------------------------------------------------------
        */

        $consolidadoSaidas = $saidas

            ->groupBy('nome')

            ->map(function ($grupo) {

                return $grupo->sum(
                    'quantidade'
                );

            })

            ->sortKeys();


        /*
        |--------------------------------------------------------------------------
        | MESES
        |--------------------------------------------------------------------------
        */

        $meses = [

            1 => 'JANEIRO',

            2 => 'FEVEREIRO',

            3 => 'MARÇO',

            4 => 'ABRIL',

            5 => 'MAIO',

            6 => 'JUNHO',

            7 => 'JULHO',

            8 => 'AGOSTO',

            9 => 'SETEMBRO',

            10 => 'OUTUBRO',

            11 => 'NOVEMBRO',

            12 => 'DEZEMBRO',

        ];


        /*
        |--------------------------------------------------------------------------
        | TÍTULO
        |--------------------------------------------------------------------------
        */

        $titulo =

            'Pedido de Material de Informática - Software - '

            .

            ($meses[
                $solicitacao->mes
            ] ?? '')

            .

            ' / '

            .

            $solicitacao->ano;


        /*
        |--------------------------------------------------------------------------
        | NOME DO ARQUIVO
        |--------------------------------------------------------------------------
        */

        $nomeArquivo =

            'Pedido_Material_Informatica_'
            .
            $solicitacao->id
            .
            '.xls';


        /*
        |--------------------------------------------------------------------------
        | GERA EXCEL
        |--------------------------------------------------------------------------
        */

        return response()->streamDownload(

            function () use (

                $solicitacao,

                $titulo,

                $linhas,

                $consolidadoSaidas

            ) {

                echo "\xEF\xBB\xBF";


                echo "

<html>

<head>

<meta charset='UTF-8'>

<style>

table{

    border-collapse:collapse;

    font-family:Arial;

    font-size:10pt;

}

td{

    border:1px solid #000;

    padding:5px;

    vertical-align:top;

}

.titulo{

    font-size:14pt;

    font-weight:bold;

    text-align:center;

}

.cabecalho{

    background:#1F4E78;

    color:white;

    font-weight:bold;

    text-align:center;

}

.total{

    font-weight:bold;

}

</style>

</head>

<body>

";


                /*
                |--------------------------------------------------------------------------
                | TABELA PRINCIPAL
                |--------------------------------------------------------------------------
                |
                | Ordem:
                |
                | Item
                | Código TOVS
                | Descrição
                | Marca
                | Modelo
                | Unidade
                | Centro Custo
                | %
                | Qtd Saída
                | Qtd Sugerida
                | Qtd Solicitada
                | Situação
                | Valor Unit.
                | Total
                | Solic. Compra
                | Data Aprovação
                | Estoque
                | Observação
                |
                */

                echo "

<table>

<tr>

<td colspan='18' class='titulo'>

{$titulo}

</td>

</tr>


<tr>

<td colspan='18'>

Solicitação Nº: {$solicitacao->id}

</td>

</tr>


<tr>

<td colspan='18'>

Solicitante: "

                    .

                    (
                        optional(
                            $solicitacao->usuario
                        )->nome

                        ??

                        optional(
                            $solicitacao->usuario
                        )->name

                        ??

                        '-'
                    )

                    .

                    "

</td>

</tr>


<tr>

<td colspan='18'>

Data Aprovação: "

                    .

                    (
                        $solicitacao->aprovado_em

                        ?

                        $solicitacao
                            ->aprovado_em
                            ->format(
                                'd/m/Y H:i'
                            )

                        :

                        '-'
                    )

                    .

                    "

</td>

</tr>


<tr class='cabecalho'>

<td>

Item

</td>

<td>

Código TOVS

</td>

<td>

Descrição

</td>

<td>

Marca

</td>

<td>

Modelo

</td>

<td>

Unidade

</td>

<td>

Centro Custo

</td>

<td>

%

</td>

<td>

Qtd Saída

</td>

<td>

Qtd Sugerida

</td>

<td>

Qtd Solicitada

</td>

<td>

Situação

</td>

<td>

Valor Unit.

</td>

<td>

Total

</td>

<td>

Solic. Compra

</td>

<td>

Data Aprovação

</td>

<td>

Estoque

</td>

<td>

Observação

</td>

</tr>

";


                $contador = 1;

                $totalGeral = 0;

                $totalSaida = 0;

                $totalSolicitado = 0;


                foreach (
                    $linhas
                    as $item
                ) {

                    $total =
                        $item->valor_total;


                    $totalGeral +=
                        $total;


                    $totalSaida +=
                        $item->quantidade_saida;


                    $totalSolicitado +=
                        $item->quantidade_solicitada;


                    echo "

<tr>


<td>

{$contador}

</td>


<td>

"
                        .
                        (
                            $item->codigo_tovs
                            ?? '-'
                        )
                        ."

</td>


<td>

"
                        .
                        (
                            $item->nome
                            ?? '-'
                        )
                        ."

</td>


<td>

"
                        .
                        (
                            $item->marca
                            ?? '-'
                        )
                        ."

</td>


<td>

"
                        .
                        (
                            $item->modelo
                            ?? '-'
                        )
                        ."

</td>


<td>

"
                        .
                        (
                            $item->unidade
                            ?? '-'
                        )
                        ."

</td>


<td>

"
                        .
                        (
                            $item->centro_custo
                            ?? '-'
                        )
                        ."

</td>


<td align='center'>

"
                        .
                        number_format(
                            $item->percentual,
                            1,
                            ',',
                            '.'
                        )
                        ."

%

</td>


<td align='center'>

{$item->quantidade_saida}

</td>


<td align='center'>

{$item->quantidade_sugerida}

</td>


<td align='center'>

{$item->quantidade_solicitada}

</td>


<td align='center'>

{$item->situacao}

</td>


<td>

R$ "

                        .
                        number_format(
                            $item->valor_unitario,
                            2,
                            ',',
                            '.'
                        )

                        ."

</td>


<td>

R$ "

                        .
                        number_format(
                            $total,
                            2,
                            ',',
                            '.'
                        )

                        ."

</td>


<td>

"
                        .
                        (
                            $item
                                ->numero_solicitacao_compra
                            ?? '-'
                        )
                        ."

</td>


<td>

"
                        .
                        (
                            $item->data_aprovacao

                            ?

                            $item
                                ->data_aprovacao
                                ->format(
                                    'd/m/Y'
                                )

                            :

                            '-'
                        )
                        ."

</td>


<td>

{$item->estoque}

</td>


<td>

"
                        .
                        (
                            $item->observacao
                            ?? '-'
                        )
                        ."

</td>


</tr>

";


                    $contador++;

                }


                /*
                |--------------------------------------------------------------------------
                | TOTAL
                |--------------------------------------------------------------------------
                */

                echo "

<tr class='total'>

<td colspan='7'>

TOTAL

</td>


<td>

</td>


<td align='center'>

{$totalSaida}

</td>


<td>

</td>


<td align='center'>

{$totalSolicitado}

</td>


<td colspan='6'>

</td>

</tr>


</table>


<br><br>

";


                /*
                |--------------------------------------------------------------------------
                | CONSOLIDADO DE SAÍDAS
                |--------------------------------------------------------------------------
                */

                echo "

<table style='width:40%;'>


<tr class='cabecalho'>

<td colspan='2'>

CONSOLIDADO DE SAÍDAS

</td>

</tr>


<tr class='cabecalho'>

<td>

MATERIAL

</td>

<td>

TOTAL

</td>

</tr>

";


                foreach (
                    $consolidadoSaidas
                    as $material => $total
                ) {

                    echo "

<tr>

<td>

{$material}

</td>

<td align='center'>

{$total}

</td>

</tr>

";

                }


                echo "

</table>


</body>

</html>

";

            },

            $nomeArquivo,

            [

                'Content-Type' =>
                    'application/vnd.ms-excel',

            ]

        );
    }
}