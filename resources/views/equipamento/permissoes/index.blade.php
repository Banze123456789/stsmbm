@extends('adminlte::page')

@section('title', 'Permissões - Controle de Equipamentos')


@section('content_header')


<div class="d-flex justify-content-between align-items-center flex-wrap">


    <h1 class="mb-2 mb-md-0">

        <i class="fas fa-user-lock"></i>

        Permissões do Controle de Equipamentos

    </h1>


</div>


@stop






@section('content')


<div class="row">


<div class="col-md-12">



<div class="card card-primary">



    <div class="card-header">


        <h3 class="card-title">


            <i class="fas fa-users"></i>

            Analistas com acesso ao módulo


        </h3>




        <div class="card-tools">


            <a href="{{ route('permissoes.create') }}"
               class="btn btn-success btn-sm">


                <i class="fas fa-user-plus"></i>


                <span class="d-none d-md-inline">

                    Adicionar Analista

                </span>


            </a>


        </div>



    </div>







<div class="card-body">



@if(session('success'))


<div class="alert alert-success">

    <i class="fas fa-check"></i>

    {{ session('success') }}

</div>


@endif







<div class="table-responsive">


<table id="tabela-permissoes"
       class="table table-bordered table-striped table-hover nowrap"
       style="width:100%">



<thead>


<tr>


<th>
    Nome
</th>


<th>
    Login
</th>


<th>
    Unidade
</th>


<th>
    Status
</th>


<th width="80">
    Ação
</th>


</tr>


</thead>





<tbody>



@foreach($permissoes as $permissao)



<tr>



<td>


{{ $permissao->usuario->nome ?? '-' }}


</td>





<td>


{{ $permissao->usuario->login ?? '-' }}


</td>






<td>


{{ $permissao->usuario->unidade->unidade ?? '-' }}


</td>






<td>



@if($permissao->ativo)



<span class="badge badge-success">

<i class="fas fa-check"></i>

Ativo

</span>



@else



<span class="badge badge-danger">

<i class="fas fa-times"></i>

Inativo

</span>



@endif



</td>







<td class="text-center">


<a href="{{ route('permissoes.edit',$permissao->id) }}"
   class="btn btn-warning btn-sm"
   title="Editar">


<i class="fas fa-edit"></i>


</a>


</td>






</tr>



@endforeach



</tbody>



</table>


</div>



</div>



</div>



</div>


</div>


@stop







@section('css')


<style>


.table td,
.table th{

    vertical-align: middle;

}



@media(max-width:768px){


h1{

    font-size:22px;

}



.card-header{

    text-align:center;

}



.card-tools{

    float:none !important;

    margin-top:10px;

}



.card-tools a{

    width:100%;

}



}


</style>


@stop








@section('js')


<script>


$(function(){



$('#tabela-permissoes').DataTable({



    responsive:true,


    autoWidth:false,


    pageLength:25,


    order:[[0,'asc']],



    language:{


        url:

        "//cdn.datatables.net/plug-ins/1.13.6/i18n/pt-BR.json"


    }



});



});



</script>


@stop