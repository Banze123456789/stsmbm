@extends('adminlte::page')

@section('title', 'Permissões - Controle de Equipamentos')


@section('content_header')


<div class="sis20-page-header d-flex justify-content-between align-items-center flex-wrap">
    <div>
        <h1><i class="fas fa-user-lock text-primary"></i>Permissões do Controle de Equipamentos</h1>
        <span class="sis20-page-subtitle">Gerencie os analistas autorizados a acessar o módulo.</span>
    </div>
</div>


@stop






@section('content')


<div class="row">


<div class="col-md-12">



<div class="card sis20-list-card">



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

/* =========================================================
   SIS20 — padrão visual moderno e compacto
   Apenas apresentação; DataTables/rotas/ações preservados.
   ========================================================= */
.sis20-page-header {
    margin-bottom: 14px;
}

.sis20-page-header h1 {
    margin: 0;
    font-size: 24px;
    line-height: 1.2;
    font-weight: 600;
    color: #343a40;
}

.sis20-page-header h1 i {
    font-size: 20px;
    margin-right: 7px;
}

.sis20-page-subtitle {
    display: block;
    margin-top: 3px;
    font-size: 12px;
    color: #6c757d;
}

.sis20-list-card {
    border: 1px solid #e1e5e9;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,.055);
    overflow: hidden;
}

.sis20-list-card .card-header {
    padding: 11px 15px;
    background: #fff;
    border-bottom: 1px solid #e9ecef;
}

.sis20-list-card .card-title {
    margin: 0;
    font-size: 15px;
    line-height: 1.25;
    font-weight: 600;
}

.sis20-list-card .card-title i {
    font-size: 13px;
    margin-right: 6px;
}

.sis20-list-card .card-tools .btn {
    font-size: 12px;
    padding: 5px 9px;
    border-radius: 5px;
}

.sis20-list-card .card-body {
    padding: 14px 15px;
}

#tabela-permissoes {
    margin-bottom: 0 !important;
    font-size: 12.5px;
}

#tabela-permissoes thead th {
    font-size: 11.5px;
    font-weight: 600;
    white-space: nowrap;
    padding: 8px 9px;
    vertical-align: middle;
    border-top: 0;
}

#tabela-permissoes tbody td {
    font-size: 12.5px;
    padding: 7px 9px;
    vertical-align: middle;
}

#tabela-permissoes .badge {
    font-size: 11px;
    line-height: 1;
    padding: 4px 7px;
    border-radius: 4px;
}

#tabela-permissoes .btn {
    font-size: 12px;
    line-height: 1.2;
    padding: 5px 8px;
    border-radius: 4px;
}

.dataTables_wrapper {
    font-size: 12px;
}

.dataTables_wrapper .dataTables_length,
.dataTables_wrapper .dataTables_filter {
    font-size: 12px;
    margin-bottom: 8px;
}

.dataTables_wrapper .dataTables_length select,
.dataTables_wrapper .dataTables_filter input {
    height: 32px;
    font-size: 12px;
    padding: 4px 7px;
}

.dataTables_wrapper .dataTables_info {
    font-size: 11px;
    padding-top: 8px;
}

.dataTables_wrapper .dataTables_paginate {
    font-size: 11px;
    padding-top: 5px;
}

.dataTables_wrapper .paginate_button {
    padding: 3px 8px !important;
}

@media (max-width: 767.98px) {
    .sis20-page-header h1 {
        font-size: 22px;
    }

    .sis20-list-card {
        border-radius: 6px;
    }

    .sis20-list-card .card-header {
        padding: 10px 11px;
    }

    .sis20-list-card .card-body {
        padding: 10px;
    }

    .sis20-list-card .card-tools {
        width: 100%;
        margin-top: 8px;
    }

    .sis20-list-card .card-tools .btn {
        width: 100%;
    }

    #tabela-permissoes thead th,
    #tabela-permissoes tbody td {
        padding: 6px 7px;
    }
}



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