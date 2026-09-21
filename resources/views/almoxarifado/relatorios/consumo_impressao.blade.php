<!DOCTYPE html>
<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<title>
    Relatório de Consumo
</title>


<style>

body {

    font-family: Arial, sans-serif;

    font-size: 12px;

}


h2 {

    text-align: center;

    margin-bottom: 5px;

}


h4 {

    text-align: center;

    margin-top: 0;

    font-weight: normal;

}



table {

    width: 100%;

    border-collapse: collapse;

    margin-top: 20px;

}



table th {

    background: #ddd;

}



table th,
table td {

    border: 1px solid #999;

    padding: 6px;

}



.text-center {

    text-align: center;

}



.assinatura {

    margin-top: 80px;

}



@media print {


    .no-print {

        display:none;

    }


}


</style>


</head>


<body>



<div class="no-print">

    <button onclick="window.print()">

        Imprimir

    </button>

</div>




<h2>

    Pedido de Material de Informática

</h2>


<h4>

    Período:
    {{ str_pad($mes,2,'0',STR_PAD_LEFT) }}/{{ $ano }}

</h4>





<table>


<thead>


<tr>


<th width="40">

Item

</th>


<th>

Data

</th>


<th>

Descrição

</th>


<th>

Grupo

</th>


<th>

Quantidade

</th>


<th>

Unidade Destino

</th>


<th>

Centro Custo

</th>


</tr>


</thead>



<tbody>


@forelse($movimentacoes as $index => $mov)


<tr>


<td class="text-center">

{{ $index + 1 }}

</td>


<td>

{{ $mov->created_at->format('d/m/Y') }}

</td>


<td>

{{ optional($mov->lote->material)->nome ?? '-' }}

</td>


<td>

{{ optional($mov->lote->material->tipo)->descricao ?? '-' }}

</td>


<td class="text-center">

{{ number_format(
    $mov->quantidade,
    0,
    ',',
    '.'
) }}

</td>


<td>

{{ optional($mov->unidade)->unidade ?? '-' }}

</td>


<td>

{{ optional($mov->unidade)->centro_custo ?? '-' }}

</td>


</tr>



@empty


<tr>


<td colspan="7" class="text-center">

Nenhum registro encontrado.

</td>


</tr>


@endforelse



</tbody>



</table>




<div class="assinatura">


<table style="border:none;">


<tr>


<td style="border:none;width:50%;text-align:center;">


_________________________________

<br>

Responsável Almoxarifado


</td>



<td style="border:none;width:50%;text-align:center;">


_________________________________

<br>

Data


</td>



</tr>


</table>


</div>



</body>

</html>