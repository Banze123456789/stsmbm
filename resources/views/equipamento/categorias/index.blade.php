@extends('adminlte::page')

@section('title', 'Categorias de Equipamentos')

@section('content_header')

<div class="d-flex justify-content-between align-items-center">

    <h1>
        <i class="fas fa-tags"></i>
        Categorias de Equipamentos
    </h1>

    <a href="{{ route('categorias.create') }}"
       class="btn btn-primary">

        <i class="fas fa-plus"></i>
        Nova Categoria

    </a>

</div>

@stop


@section('content')

<div class="card">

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


        <table id="tabelaCategorias"
               class="table table-bordered table-striped table-hover">

            <thead>

                <tr>

                    <th>Descrição</th>

                    <th width="120">Status</th>

                    <th width="120">Ações</th>

                </tr>

            </thead>

            <tbody>

                @foreach($categorias as $categoria)

                    <tr>

                        <td>

                            {{ $categoria->descricao }}

                        </td>

                        <td>

                            @if($categoria->ativo)

                                <span class="badge badge-success">

                                    Ativo

                                </span>

                            @else

                                <span class="badge badge-danger">

                                    Inativo

                                </span>

                            @endif

                        </td>

                        <td>

                            <a href="{{ route('categorias.edit',$categoria->id) }}"
                               class="btn btn-warning btn-sm">

                                <i class="fas fa-edit"></i>

                            </a>

                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@stop


@section('js')

<script>

$(function(){

    $('#tabelaCategorias').DataTable({

        responsive:true,

        autoWidth:false,

        pageLength:25,

        language:{

            url:"//cdn.datatables.net/plug-ins/1.13.6/i18n/pt-BR.json"

        }

    });

});

</script>

@stop