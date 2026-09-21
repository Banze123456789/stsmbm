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

            'itens',

        ])
            ->findOrFail($id);

        return view(

            'almoxarifado.solicitacao_compra.show',

            compact('solicitacao')

        );

    }

    public function aprovar($id)
    {

        $solicitacao = AlmoxarifadoSolicitacaoCompra::findOrFail($id);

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

    public function reprovar(Request $request, $id)
    {

        $request->validate([

            'motivo_reprovacao' => 'required|string',

        ]);

        $solicitacao = AlmoxarifadoSolicitacaoCompra::findOrFail($id);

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

            'motivo_reprovacao' => $request->motivo_reprovacao,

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

        $solicitacao = AlmoxarifadoSolicitacaoCompra::with([

            'usuario',

            'aprovador',

            'itens',

        ])
            ->findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | Itens atualizados da solicitação
        |--------------------------------------------------------------------------
        |
        | Mantém a mesma regra do show:
        |
        | Material + Unidade + Centro de custo
        |
        | Excluídos não entram no mapa de compra
        |
        |--------------------------------------------------------------------------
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

                    .'_'

                    .$item->unidade_snapshot

                    .'_'

                    .$item->centro_custo_snapshot;

            })

            ->map(function ($grupo) {

                $item = $grupo->first();

                /*
                |--------------------------------------------------------------------------
                | Quantidades consolidadas
                |--------------------------------------------------------------------------
                */

                $item->quantidade_sugerida_total =

                    $grupo->sum(
                        'quantidade_sugerida'
                    );

                $item->quantidade_solicitada_total =

                    $grupo->sum(
                        'quantidade_solicitada'
                    );

                /*
                |--------------------------------------------------------------------------
                | Estoque
                |--------------------------------------------------------------------------
                */

                $item->estoque_total =

                    $grupo->sum(
                        'em_estoque'
                    );

                /*
                |--------------------------------------------------------------------------
                | Total compra
                |--------------------------------------------------------------------------
                */

                $item->valor_total_calculado =

                    ($item->valor_unitario ?? 0)

                    *

                    $item->quantidade_solicitada_total;

                return $item;

            });

        /*
        |--------------------------------------------------------------------------
        | Registro de saídas
        |--------------------------------------------------------------------------
        */

        $saidas = $service->listar(

            $solicitacao->mes,

            $solicitacao->ano,

            null

        );

        $consolidadoSaidas = $saidas

            ->groupBy('nome')

            ->map(function ($grupo) {

                return $grupo->sum(

                    'quantidade'

                );

            });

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

        $titulo =

            'Pedido de Material de Informática - Software - '

            .

            ($meses[$solicitacao->mes] ?? '')

            .

            ' / '

            .

            $solicitacao->ano;

        $nomeArquivo =

            'Pedido_Material_Informatica_'.$solicitacao->id.'.xls';

        return response()->streamDownload(function () use (

            $solicitacao,

            $titulo,

            $itensExcel,

            $saidas,

            $consolidadoSaidas,

            $meses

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
            | TABELA 1 - MAPA DE COMPRA
            |--------------------------------------------------------------------------
            */

            echo "


<table>




<tr>


<td colspan='15' class='titulo'>


{$titulo}


</td>


</tr>





<tr>


<td colspan='15'>


Solicitação Nº: {$solicitacao->id}


</td>


</tr>





<tr>


<td colspan='15'>


Solicitante: "

.

(optional($solicitacao->usuario)->nome

??

optional($solicitacao->usuario)->name

??

'-')

.

"


</td>


</tr>





<tr>


<td colspan='15'>


Data Aprovação: "

.

(

    $solicitacao->aprovado_em

    ?

    $solicitacao->aprovado_em->format('d/m/Y H:i')

    :

    '-'

)

.

"


</td>


</tr>







<tr class='cabecalho'>


<td>Item</td>


<td>Descrição</td>


<td>Marca</td>


<td>Modelo</td>


<td>Unidade</td>


<td>Centro Custo</td>


<td>Qtd Sugerida</td>


<td>Qtd Solicitada</td>


<td>Situação</td>


<td>Valor Unit.</td>


<td>Total</td>


<td>Solic. Compra</td>


<td>Data Aprovação</td>


<td>Estoque</td>


<td>Observação</td>



</tr>

";

            $contador = 1;

            $totalGeral = 0;

            foreach ($itensExcel as $item) {

                $total = $item->valor_total_calculado;

                $totalGeral += $total;

                $situacao = match ($item->origem) {

                    'MANUAL' => 'MANUAL',

                    'ALTERADO' => 'ALTERADO',

                    default => 'AUTOMÁTICO'

                };

                echo "


<tr>




<td>

{$contador}

</td>





<td>

".($item->nome_snapshot ?? '-').'

</td>





<td>

'.($item->marca_snapshot ?? '-').'

</td>





<td>

'.($item->modelo_snapshot ?? '-').'

</td>





<td>

'.($item->unidade_snapshot ?? '-').'

</td>





<td>

'.($item->centro_custo_snapshot ?? '-')."

</td>





<td align='center'>

{$item->quantidade_sugerida_total}

</td>





<td align='center'>

{$item->quantidade_solicitada_total}

</td>





<td align='center'>

{$situacao}

</td>





<td>

R$ "

.

number_format(

    $item->valor_unitario ?? 0,

    2,

    ',',

    '.'

)

.'

</td>





<td>

R$ '

.

number_format(

    $total,

    2,

    ',',

    '.'

)

.'

</td>





<td>

'.($item->numero_solicitacao_compra ?? '-').'

</td>





<td>

'

.

(

    $solicitacao->aprovado_em

    ?

    $solicitacao->aprovado_em->format('d/m/Y')

    :

    '-'

)

."

</td>





<td>

{$item->estoque_total}

</td>





<td>

".($item->observacao ?? '-').'

</td>





</tr>

';

                $contador++;

            }

            echo "


<tr class='total'>


<td colspan='10'>


TOTAL


</td>



<td>


R$ "

.

number_format(

    $totalGeral,

    2,

    ',',

    '.'

)

."

</td>



<td colspan='4'></td>


</tr>





</table>


<br><br>


";
            /*
            |--------------------------------------------------------------------------
            | TABELA 2 - REGISTRO DE SAÍDAS + CONSOLIDADO
            |--------------------------------------------------------------------------
            */

            echo "


<table width='100%'>


<tr>


<td style='border:none; width:70%; vertical-align:top;'>


<table>


<tr>


<td colspan='7' class='titulo'>


Registro de SAÍDAS de mercadorias estoque - "

.

($meses[$solicitacao->mes] ?? '')

.

' / '

.

$solicitacao->ano

.

"


</td>


</tr>





<tr class='cabecalho'>


<td>

Código Produto

</td>


<td>

Data da saída

</td>


<td>

Equipamento/Peça

</td>


<td>

QUANT

</td>


<td>

Unidade

</td>


<td>

%

</td>


<td>

CÓDIGO DA UNIDADE

</td>


</tr>

";

            foreach ($saidas as $saida) {

                echo '


<tr>



<td>

'.($saida->id ?? '').'

</td>





<td>

'

.

(

    isset($saida->created_at)

    ?

    date(

        'd/m/Y H:i',

        strtotime($saida->created_at)

    )

    :

    ''

)

.'

</td>





<td>

'.($saida->nome ?? '')."

</td>





<td align='center'>

".($saida->quantidade ?? 0).'

</td>





<td>

'.($saida->unidade ?? '')."

</td>





<td align='center'>

"

.

number_format(

    $saida->percentual ?? 0,

    1,

    ',',

    '.'

)

.'

%

</td>





<td>

'.($saida->idunidade ?? '').'

</td>




</tr>

';

            }

            echo "


</table>


</td>







<td style='border:none; width:30px;'>


</td>







<td style='border:none; width:30%; vertical-align:top;'>


<table>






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

            foreach ($consolidadoSaidas as $material => $total) {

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

            echo '


</table>


</td>






</tr>



</table>









</body>


</html>


';

        },

            $nomeArquivo,

            [

                'Content-Type' => 'application/vnd.ms-excel',

            ]);

    }
}
