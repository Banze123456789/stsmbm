@extends('adminlte::page')

@section('title', 'Pesquisa Passa Plantão')


@section('content_header')

<div class="pp-pesquisa-title">
    <div class="title-icon">
        <i class="fas fa-search"></i>
    </div>
    <div>
        <h1>Pesquisa Passa Plantão</h1>
        <small>Utilize os filtros para localizar registros de passa plantão.</small>
    </div>
</div>

@stop




@section('css')
<style>
    /* =========================================================
       PESQUISA PASSA PLANTÃO — MODERNO E COMPACTO
       Somente apresentação. Lógica, filtros, DataTables,
       modal, exclusão e rotas permanecem intactos.
       ========================================================= */

    .pp-pesquisa-title {
        display: flex;
        align-items: center;
        gap: 11px;
        margin-bottom: 14px;
    }

    .pp-pesquisa-title .title-icon {
        width: 43px;
        height: 43px;
        min-width: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        background: #e8f2ff;
        color: #007bff;
        font-size: 20px;
    }

    .pp-pesquisa-title h1 {
        margin: 0;
        color: #172033;
        font-size: 25px;
        font-weight: 600;
        line-height: 1.15;
    }

    .pp-pesquisa-title small {
        display: block;
        margin-top: 3px;
        color: #718096;
        font-size: 10.5px;
    }

    .pp-pesquisa-card {
        border: 1px solid #dfe6ee !important;
        border-top: 3px solid #007bff !important;
        border-radius: 8px !important;
        box-shadow: 0 3px 14px rgba(15, 23, 42, .065);
        overflow: visible !important;
    }

    .pp-pesquisa-card > .card-body {
        padding: 15px 16px 16px;
    }

    /* Área de filtros */
    .pp-pesquisa-card form {
        padding: 13px 14px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 7px;
        background: #fbfdff;
    }

    .pp-pesquisa-card form .row {
        margin-left: -6px;
        margin-right: -6px;
    }

    .pp-pesquisa-card form .row > [class*="col-"] {
        padding-left: 6px;
        padding-right: 6px;
    }

    .pp-pesquisa-card form label {
        display: block;
        margin-bottom: 5px;
        color: #263449;
        font-size: 11px;
        font-weight: 700;
    }

    .pp-pesquisa-card form .form-control {
        height: 36px;
        border: 1px solid #cfd8e3;
        border-radius: 6px;
        color: #344054;
        font-size: 11px;
        box-shadow: none;
    }

    .pp-pesquisa-card form .form-control:focus {
        border-color: #80bdff;
        box-shadow: 0 0 0 .12rem rgba(0, 123, 255, .10);
    }

    .pp-pesquisa-card form .btn {
        height: 34px;
        padding: 6px 12px;
        border: 0;
        border-radius: 5px;
        font-size: 11px;
        font-weight: 600;
        box-shadow: none;
    }

    .pp-pesquisa-card form .btn-primary {
        box-shadow: 0 2px 6px rgba(0, 123, 255, .14);
    }

    .pp-pesquisa-card form .btn-secondary {
        margin-left: 4px;
    }

    .pp-pesquisa-card form br {
        display: none;
    }

    .pp-pesquisa-card form + hr {
        margin: 12px 0;
        border-top: 1px solid #e5eaf0;
    }

    /* Aviso */
    .pp-pesquisa-card .alert {
        margin: 0 0 12px;
        padding: 9px 12px;
        border: 1px solid #a9dfeb;
        border-radius: 6px;
        background: #eefbfe;
        color: #16758a;
        font-size: 10.5px;
    }

    /* Tabela */
    .pp-pesquisa-card .table-responsive {
        border-radius: 6px;
    }

    #table-pesquisa {
        margin: 0 !important;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 10.5px;
    }

    #table-pesquisa thead th {
        padding: 9px 8px;
        background: #eef6fc;
        color: #172033;
        border-top: 1px solid #dbe7f1;
        border-bottom: 1px solid #d8e3ed;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
        vertical-align: middle;
    }

    #table-pesquisa thead th:first-child {
        border-left: 1px solid #dbe7f1;
        border-radius: 6px 0 0 0;
    }

    #table-pesquisa thead th:last-child {
        border-right: 1px solid #dbe7f1;
        border-radius: 0 6px 0 0;
    }

    #table-pesquisa tbody td {
        padding: 8px;
        color: #344054;
        border-color: #e5ebf1;
        vertical-align: middle;
        line-height: 1.4;
    }

    #table-pesquisa tbody tr {
        transition: background-color .12s ease;
    }

    #table-pesquisa tbody tr:hover {
        background: #f7fbff;
    }

    #table-pesquisa .badge {
        padding: 5px 7px;
        border-radius: 5px;
        font-size: 9px;
        font-weight: 700;
        white-space: nowrap;
    }

    #table-pesquisa .btn {
        height: 29px;
        padding: 5px 8px;
        border: 0;
        border-radius: 5px;
        font-size: 10px;
        font-weight: 600;
        white-space: nowrap;
        box-shadow: none;
    }

    #table-pesquisa .btn-info {
        box-shadow: 0 2px 5px rgba(23, 162, 184, .12);
    }

    #table-pesquisa .btn-danger {
        box-shadow: 0 2px 5px rgba(220, 53, 69, .10);
    }

    /* DataTables */
    .pp-pesquisa-card .dataTables_wrapper .dataTables_length,
    .pp-pesquisa-card .dataTables_wrapper .dataTables_filter {
        margin-bottom: 9px;
        color: #475569;
        font-size: 10.5px;
    }

    .pp-pesquisa-card .dataTables_wrapper .dataTables_length label,
    .pp-pesquisa-card .dataTables_wrapper .dataTables_filter label {
        margin-bottom: 0;
        font-size: 10.5px;
    }

    .pp-pesquisa-card .dataTables_wrapper .dataTables_length select,
    .pp-pesquisa-card .dataTables_wrapper .dataTables_filter input {
        height: 32px;
        border: 1px solid #d4dde7;
        border-radius: 5px;
        background: #fff;
        font-size: 10px;
        box-shadow: none;
    }

    .pp-pesquisa-card .dataTables_wrapper .dataTables_length select {
        min-width: 52px;
        padding: 4px 7px;
    }

    .pp-pesquisa-card .dataTables_wrapper .dataTables_filter input {
        width: 175px;
        margin-left: 5px;
        padding: 5px 9px;
    }

    .pp-pesquisa-card .dataTables_wrapper .dataTables_info {
        padding-top: 11px;
        color: #64748b;
        font-size: 10px;
    }

    /* Paginação alinhada */
    .pp-pesquisa-card .dataTables_wrapper .dataTables_paginate {
        display: flex !important;
        align-items: center !important;
        justify-content: flex-end !important;
        gap: 5px !important;
        float: right !important;
        padding-top: 5px !important;
        white-space: nowrap;
    }

    .pp-pesquisa-card .dataTables_wrapper .dataTables_paginate .paginate_button {
        box-sizing: border-box !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        min-width: 34px !important;
        height: 34px !important;
        margin: 0 !important;
        padding: 0 10px !important;
        border: 1px solid #d8e0e9 !important;
        border-radius: 6px !important;
        background: #fff !important;
        background-image: none !important;
        color: #526174 !important;
        font-size: 10px !important;
        line-height: 1 !important;
        box-shadow: none !important;
    }

    .pp-pesquisa-card .dataTables_wrapper .dataTables_paginate .paginate_button.previous,
    .pp-pesquisa-card .dataTables_wrapper .dataTables_paginate .paginate_button.next {
        min-width: 72px !important;
    }

    .pp-pesquisa-card .dataTables_wrapper .dataTables_paginate .paginate_button.current,
    .pp-pesquisa-card .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
        min-width: 34px !important;
        height: 34px !important;
        margin: 0 !important;
        border: 1px solid #007bff !important;
        border-radius: 6px !important;
        background: #007bff !important;
        color: #fff !important;
    }

    .pp-pesquisa-card .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        border-color: #b9cde2 !important;
        background: #f4f8fc !important;
        color: #007bff !important;
    }

    .pp-pesquisa-card .dataTables_wrapper .dataTables_paginate .paginate_button.disabled,
    .pp-pesquisa-card .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover {
        border-color: #e1e6ec !important;
        background: #fafbfc !important;
        color: #a0a9b5 !important;
    }

    .pp-pesquisa-card .dataTables_wrapper .dataTables_paginate .paginate_button:before,
    .pp-pesquisa-card .dataTables_wrapper .dataTables_paginate .paginate_button:after {
        display: none !important;
    }

    /* Modal */
    .modal .modal-content {
        border: 0;
        border-radius: 8px;
        box-shadow: 0 12px 35px rgba(15, 23, 42, .18);
        overflow: hidden;
    }

    .modal .modal-header {
        padding: 11px 15px;
    }

    .modal .modal-title {
        font-size: 14px;
        font-weight: 600;
    }

    .modal .modal-body {
        padding: 15px;
        font-size: 11px;
    }

    .modal .modal-body h5 {
        color: #172033;
        font-size: 13px;
        font-weight: 700;
    }

    .modal .modal-footer {
        padding: 9px 14px;
    }

    .modal .modal-footer .btn {
        height: 32px;
        padding: 5px 10px;
        border-radius: 5px;
        font-size: 10.5px;
    }

    @media (max-width: 767.98px) {
        .pp-pesquisa-title h1 {
            font-size: 21px;
        }

        .pp-pesquisa-card > .card-body {
            padding: 10px;
        }

        .pp-pesquisa-card form {
            padding: 11px;
        }

        .pp-pesquisa-card form .btn {
            margin-bottom: 4px;
        }

        .pp-pesquisa-card .dataTables_wrapper .dataTables_filter {
            text-align: left;
        }

        .pp-pesquisa-card .dataTables_wrapper .dataTables_filter input {
            width: 100%;
            max-width: 240px;
        }

        .pp-pesquisa-card .dataTables_wrapper .dataTables_paginate {
            float: none !important;
            justify-content: center !important;
            margin-top: 7px;
        }
    }
</style>
@stop

@section('content')


<style>

.table-responsive{
    overflow-x:auto;
}


@media(max-width:768px){

    .card-body{
        padding:10px;
    }


    .btn{
        margin-bottom:5px;
    }


    h1{
        font-size:1.5rem;
    }


}


</style>



<div class="card pp-pesquisa-card">


<div class="card-body">


<form method="GET"
      action="{{ route('passaplantao.pesquisa') }}">


<div class="row">



<div class="col-12 col-md-3">

<label>
Unidade
</label>


<select name="unidade"
        class="form-control">


<option value="">
Todas
</option>


@foreach($unidades as $unidade)


<option value="{{ $unidade->unidade }}"
{{ request('unidade') == $unidade->unidade ? 'selected' : '' }}>


{{ $unidade->unidade }}


</option>


@endforeach


</select>


</div>




<div class="col-12 col-md-3">


<label>
Descrição
</label>


<input type="text"
       name="descricao"
       class="form-control"
       value="{{ request('descricao') }}">


</div>




<div class="col-12 col-md-2">


<label>
Analista
</label>


<select name="usuario"
        class="form-control">


<option value="">
Todos
</option>


@foreach($usuarios as $usuario)


<option value="{{ $usuario->id }}"
{{ request('usuario') == $usuario->id ? 'selected' : '' }}>


{{ $usuario->nome }}


</option>


@endforeach


</select>


</div>




<div class="col-6 col-md-2">


<label>
Data Inicial
</label>


<input type="date"
       name="data_inicio"
       class="form-control"
       value="{{ request('data_inicio') }}">


</div>




<div class="col-6 col-md-2">


<label>
Data Final
</label>


<input type="date"
       name="data_fim"
       class="form-control"
       value="{{ request('data_fim') }}">


</div>



</div>



<br>



<button class="btn btn-primary">

<i class="fas fa-search"></i>

Pesquisar

</button>



<a href="{{ route('passaplantao.pesquisa') }}"
   class="btn btn-secondary">


<i class="fas fa-eraser"></i>

Limpar


</a>



</form>



<hr>
@if(count($registros) == 0)

<div class="alert alert-info">

    <i class="fas fa-info-circle"></i>

    Nenhum registro encontrado.

</div>

@endif



<div class="table-responsive">


<table id="table-pesquisa"
       class="table table-bordered table-hover table-striped table-sm">


<thead>

<tr>

    <th>
        Data
    </th>


    <th>
        Unidade
    </th>


    <th>
        Analista
    </th>


    <th>
        Descrição
    </th>


    <th width="90">
        Foto
    </th>


    <th width="120">
        Ação
    </th>


    <th width="120">
        Excluir
    </th>


</tr>

</thead>



<tbody>


@foreach($registros as $registro)


<tr>


<td>

{{ \Carbon\Carbon::parse($registro->created_at)->format('d/m/Y H:i') }}

</td>



<td>

{{ $registro->unidade ?? '-' }}

</td>



<td>

{{ $registro->usuario ?? '-' }}

</td>



<td>

<span class="d-none d-md-inline">

{{ Str::limit($registro->descricao,80) }}

</span>


<span class="d-inline d-md-none">

{{ Str::limit($registro->descricao,40) }}

</span>


</td>




<td class="text-center">


@if(!empty($registro->foto))


<span class="badge badge-success">

<i class="fas fa-camera"></i>

Sim

</span>


@else


<span class="badge badge-secondary">

Não

</span>


@endif


</td>





<td class="text-center">


<button class="btn btn-info btn-sm w-100"

data-toggle="modal"

data-target="#modal{{ $registro->id }}">


<i class="fas fa-eye"></i>


<span class="d-none d-md-inline">

Visualizar

</span>


</button>


</td>





<td class="text-center">


@if($registro->usuarios_id == auth()->id())


<button type="button"

class="btn btn-danger btn-sm w-100"

onclick="confirmarExclusao({{ $registro->id }})">


<i class="fas fa-trash"></i>


<span class="d-none d-md-inline">

Excluir

</span>


</button>




<form id="form-delete-{{ $registro->id }}"

action="{{ route('passaplantao.destroy', $registro->id) }}"

method="POST"

style="display:none;">


@csrf

@method('DELETE')


</form>



@else


<span class="text-muted small">

Sem permissão

</span>


@endif



</td>



</tr>



@endforeach



</tbody>


</table>


</div>


</div>


</div>
{{-- MODAIS --}}

@foreach($registros as $registro)

<div class="modal fade"
     id="modal{{ $registro->id }}"
     tabindex="-1"
     role="dialog">


    <div class="modal-dialog modal-lg modal-dialog-scrollable"
         role="document">


        <div class="modal-content">


            <div class="modal-header bg-primary">


                <h5 class="modal-title">

                    <i class="fas fa-clipboard-list"></i>

                    Passa Plantão

                </h5>


                <button type="button"
                        class="close text-white"
                        data-dismiss="modal">

                    <span>
                        &times;
                    </span>

                </button>


            </div>



            <div class="modal-body">


                <div class="row">


                    <div class="col-6 col-md-4 mb-3">

                        <strong>
                            Data:
                        </strong>

                        <br>

                        {{ \Carbon\Carbon::parse($registro->created_at)->format('d/m/Y H:i') }}

                    </div>



                    <div class="col-6 col-md-4 mb-3">

                        <strong>
                            Unidade:
                        </strong>

                        <br>

                        {{ $registro->unidade ?? '-' }}

                    </div>



                    <div class="col-12 col-md-4 mb-3">

                        <strong>
                            Analista:
                        </strong>

                        <br>

                        {{ $registro->usuario ?? '-' }}

                    </div>


                </div>



                <hr>



                <h5>

                    <i class="fas fa-align-left"></i>

                    Descrição

                </h5>



                <div style="white-space:pre-wrap;">

                    {{ $registro->descricao }}

                </div>




                @if(!empty($registro->foto))


                <hr>


                <h5>

                    <i class="fas fa-camera"></i>

                    Evidência do Problema

                </h5>



                <div class="text-center mt-3">


                    <a href="{{ asset('storage/'.$registro->foto) }}"
                       target="_blank">


                        <img src="{{ asset('storage/'.$registro->foto) }}"

                             class="img-fluid img-thumbnail"

                             style="max-height:500px;">


                    </a>



                    <div class="mt-2">

                        <small class="text-muted">

                            Clique na imagem para visualizar em tamanho maior.

                        </small>

                    </div>


                </div>


                @endif



            </div>




            <div class="modal-footer">


                <button class="btn btn-secondary"

                        data-dismiss="modal">


                    Fechar


                </button>


            </div>



        </div>


    </div>


</div>


@endforeach



@stop





@section('js')


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>



<script>


$(document).ready(function () {



    $('#table-pesquisa').DataTable({


        responsive:true,

        autoWidth:false,

        pageLength:25,


        order:[

            [0,'desc']

        ],



        language:{


            url:'https://cdn.datatables.net/plug-ins/1.13.7/i18n/pt-BR.json'


        },



        columnDefs:[


            {

                responsivePriority:1,

                targets:5

            },


            {

                responsivePriority:2,

                targets:3

            },


            {

                responsivePriority:3,

                targets:0

            },


            {

                responsivePriority:100,

                targets:[

                    1,

                    2,

                    4,

                    6

                ]

            }


        ]



    });



});





function confirmarExclusao(id)
{


    Swal.fire({


        title:'Tem certeza?',


        text:'Este registro será removido!',


        icon:'warning',


        showCancelButton:true,


        confirmButtonColor:'#d33',


        cancelButtonColor:'#6c757d',


        confirmButtonText:'Sim, excluir',


        cancelButtonText:'Cancelar'


    })


    .then((result)=>{


        if(result.isConfirmed){


            document
            .getElementById('form-delete-'+id)
            .submit();


        }


    });



}



</script>


@stop