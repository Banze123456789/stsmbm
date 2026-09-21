@extends('adminlte::page')

@section('title', 'Empresas')

@section('content_header')

<div class="d-flex justify-content-between align-items-center flex-wrap">

    <h1 class="mb-2 mb-md-0">
        <i class="fas fa-building"></i>
        Empresas de Assistência Técnica
    </h1>

    <a href="{{ route('empresas.create') }}"
       class="btn btn-primary btn-mobile">

        <i class="fas fa-plus"></i>
        Nova Empresa

    </a>

</div>

@stop


@section('content')

<div class="card card-primary">

    <div class="card-header">

        <h3 class="card-title">
            <i class="fas fa-list"></i>
            Relação de Empresas
        </h3>

    </div>

    <div class="card-body">

        @if(session('success'))

            <div class="alert alert-success alert-dismissible fade show">

                {{ session('success') }}

                <button type="button"
                        class="close"
                        data-dismiss="alert">

                    <span>&times;</span>

                </button>

            </div>

        @endif

        <div class="table-responsive">

            <table id="tabelaEmpresas"
                   class="table table-striped table-bordered table-hover"
                   width="100%">

                <thead>

                    <tr>

                        <th>Razão Social</th>

                        <th>Nome Fantasia</th>

                        <th>CNPJ</th>

                        <th>Contato</th>

                        <th>Telefone</th>

                        <th>Status</th>

                        <th class="text-center" width="120">
                            Ações
                        </th>

                    </tr>

                </thead>

                <tbody>

                @foreach($empresas as $empresa)

                    <tr>

                        <td>{{ $empresa->razao_social }}</td>

                        <td>{{ $empresa->nome_fantasia ?? '-' }}</td>

                        <td>{{ $empresa->cnpj ?? '-' }}</td>

                        <td>{{ $empresa->contato ?? '-' }}</td>

                        <td>{{ $empresa->telefone ?? '-' }}</td>

                        <td>

                            @if($empresa->ativo)

                                <span class="badge badge-success">
                                    Ativo
                                </span>

                            @else

                                <span class="badge badge-danger">
                                    Inativo
                                </span>

                            @endif

                        </td>

                        <td class="text-center">

                            <a href="{{ route('empresas.edit',$empresa->id) }}"
                               class="btn btn-warning btn-sm mb-1"
                               title="Editar">

                                <i class="fas fa-edit"></i>

                                <span class="d-none d-lg-inline">
                                    Editar
                                </span>

                            </a>

                            @if($empresa->ativo)

                                <form action="{{ route('empresas.destroy',$empresa->id) }}"
                                      method="POST"
                                      class="d-inline form-excluir">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm btn-excluir"
                                            title="Desativar">

                                        <i class="fas fa-times"></i>

                                        <span class="d-none d-lg-inline">
                                            Desativar
                                        </span>

                                    </button>

                                </form>

                            @endif

                        </td>

                    </tr>

                @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

@stop


@section('css')

<style>

.table td,
.table th{
    vertical-align:middle;
}

.dataTables_wrapper .dataTables_filter{
    margin-bottom:10px;
}

.dataTables_wrapper .dataTables_length{
    margin-bottom:10px;
}

@media (max-width:768px){

    h1{
        font-size:22px;
    }

    .btn-mobile{
        width:100%;
        margin-top:10px;
    }

    .card-header{
        text-align:center;
    }

    .table td,
    .table th{
        white-space:nowrap;
    }

}

</style>

@stop


@section('js')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

$(function(){

    $('#tabelaEmpresas').DataTable({

        responsive:true,

        autoWidth:false,

        scrollX:true,

        pageLength:25,

        order:[[0,'asc']],

        language:{
            url:"https://cdn.datatables.net/plug-ins/1.13.7/i18n/pt-BR.json"
        }

    });


    $('.btn-excluir').click(function(e){

        e.preventDefault();

        let form=$(this).closest('form');

        Swal.fire({

            title:'Desativar empresa?',

            text:'A empresa ficará inativa no sistema.',

            icon:'warning',

            showCancelButton:true,

            confirmButtonText:'Sim, desativar',

            cancelButtonText:'Cancelar',

            confirmButtonColor:'#dc3545',

            cancelButtonColor:'#3085d6'

        }).then((result)=>{

            if(result.isConfirmed){

                form.submit();

            }

        });

    });

});

</script>

@stop