@extends('adminlte::page')

@section('title', 'Consolidado PSE + Mutirão')


@section('content_header')

<div class="d-flex justify-content-between align-items-center flex-wrap">

    <div>

        <h1 class="mb-0">

            <i class="fas fa-file-excel text-success"></i>

            Consolidado por Escola - PSE + Mutirão

        </h1>


        <small class="text-muted">

            Relatório consolidado das ações PSE e Mutirão

        </small>


    </div>

</div>

@stop




@section('content')



@if(session('success'))

<div class="alert alert-success">

<i class="fas fa-check-circle"></i>

{{ session('success') }}

</div>

@endif





<div class="card card-primary card-outline">


<div class="card-header">

<h3 class="card-title">

<i class="fas fa-filter"></i>

Filtros do Relatório

</h3>

</div>



<div class="card-body">


<form method="GET"
action="{{ route('pse.relatorios.consolidado') }}">


<div class="row">



@if($gestao)

<div class="col-md-3">

<label>
Unidade
</label>


<select name="idunidade"
class="form-control">


<option value="">
Todas as unidades CEJAM
</option>



@foreach($unidades as $unidade)

<option value="{{ $unidade->idunidade }}"
{{ request('idunidade') == $unidade->idunidade ? 'selected' : '' }}>

{{ $unidade->unidade }}

</option>

@endforeach


</select>

</div>

@endif





<div class="col-md-3">

<label>
Ano
</label>


<select name="ano"
class="form-control">


@foreach($periodos->pluck('ano')->unique() as $itemAno)


<option value="{{ $itemAno }}"
{{ $ano == $itemAno ? 'selected' : '' }}>

{{ $itemAno }}

</option>


@endforeach


</select>


</div>





<div class="col-md-3">

<label>
Mês
</label>


<select name="mes"
class="form-control">



@foreach($periodos->where('ano',$ano) as $periodo)


<option value="{{ $periodo->mes }}"
{{ $mes == $periodo->mes ? 'selected' : '' }}>

{{ str_pad($periodo->mes,2,'0',STR_PAD_LEFT) }}

</option>


@endforeach


</select>


</div>





<div class="col-md-3">

<label>
Tipo
</label>


<input type="text"
class="form-control"
value="PSE + Mutirão"
readonly>


</div>




<div class="col-md-3">

<label>
&nbsp;
</label>


<button type="submit"
class="btn btn-primary btn-block">


<i class="fas fa-search"></i>

Consultar


</button>


</div>



</div>


</form>


</div>


</div>






<div class="card card-success">


<div class="card-header">

<h3 class="card-title">

<i class="fas fa-download"></i>

Exportação

</h3>

</div>



<div class="card-body">


<p class="text-muted">

O relatório completo será gerado em formato Excel contendo todas as unidades e escolas visitadas.

</p>



<a href="{{ route(
'pse.relatorios.consolidado.exportar',
[
'ano'=>$ano,
'mes'=>$mes,
'idunidade'=>request('idunidade')
]
) }}"
class="btn btn-success">


<i class="fas fa-file-excel"></i>

Gerar Excel Consolidado


</a>


</div>


</div>







@if(isset($dados))


<div class="card">


<div class="card-header bg-primary">


<h3 class="card-title">


<i class="fas fa-list"></i>

Prévia do Consolidado


</h3>


</div>



<div class="card-body table-responsive">


<table class="table table-bordered table-striped table-hover">


<thead>

<tr>

<th>Unidade</th>

<th>Escola</th>

<th>Alunos</th>

<th>TCLE</th>

<th>Triagem</th>

<th>Avaliações</th>

</tr>


</thead>



<tbody>



@forelse($dados as $item)



<tr>


<td>

{{ $item['unidade'] ?? '' }}

</td>


<td>

{{ $item['escola'] ?? '' }}

</td>


<td class="text-center">

{{ $item['alunos_total'] ?? 0 }}

</td>


<td class="text-center">

{{ $item['tcle'] ?? 0 }}

</td>


<td class="text-center">

{{ $item['triagem'] ?? 0 }}

</td>


<td class="text-center">

{{ $item['avaliacoes'] ?? 0 }}

</td>


</tr>



@empty


<tr>

<td colspan="6"
class="text-center">

Nenhum dado encontrado.

</td>

</tr>


@endforelse



</tbody>


</table>


</div>


</div>


@endif



@stop