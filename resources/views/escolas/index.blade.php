@extends('adminlte::page')

@section('title', 'Listar Escolas')

@section('content_header')

<div class="d-flex justify-content-between align-items-center flex-wrap">

    <h1 class="mb-2 mb-md-0">

        <i class="fas fa-school"></i>

        Listar Escolas

    </h1>

    <a href="{{ route('escolas.create') }}"
       class="btn btn-success">

        <i class="fas fa-plus"></i>

        Nova Escola

    </a>

</div>

@stop

@section('content')

<div class="card card-primary">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-list"></i>

            Relação de Escolas

        </h3>

    </div>

    <div class="card-body">

        @if(session('success'))

            <div class="alert alert-success">

                <i class="fas fa-check"></i>

                {{ session('success') }}

            </div>

        @endif

        <div class="table-responsive">

            <table id="table-escolas"
                   class="table table-bordered table-hover table-striped nowrap"
                   style="width:100%">

                <thead>

                    <tr>

                        <th>Descrição</th>

                        <th>Unidade</th>

                        <th>INEP</th>

                        <th>Tipo</th>

                        <th class="text-center">Infantil</th>

                        <th class="text-center">Fundamental</th>

                        <th class="text-center">Médio</th>

                        <th class="text-center">EJA</th>

                        <th class="text-center">Total</th>

                        <th>Status</th>

                        <th width="130">Ações</th>

                    </tr>

                </thead>

                <tbody>

                @foreach($escolas as $escola)

                    <tr>

                        <td>

                            {{ $escola->descricao }}

                        </td>

                        <td>

                            {{ optional($escola->unidade)->unidade ?? 'Não informada' }}

                        </td>

                        <td>

                            {{ $escola->inep }}

                        </td>

                        <td>

                            {{ $escola->tipo }}

                        </td>

                        <td class="text-center">

                            {{ $escola->alunos_infantil ?? '-' }}

                        </td>

                        <td class="text-center">

                            {{ $escola->alunos_fundamental ?? '-' }}

                        </td>

                        <td class="text-center">

                            {{ $escola->alunos_medio ?? '-' }}

                        </td>

                        <td class="text-center">

                            {{ $escola->alunos_eja ?? '-' }}

                        </td>

                        <td class="text-center">

                            <span class="badge badge-primary px-3 py-2">

                                {{ $escola->alunos_total ?? '-' }}

                            </span>

                        </td>

                        <td>

                            @if($escola->ativo)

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

                            <a href="{{ route('escolas.edit',$escola->id) }}"
                               class="btn btn-warning btn-sm"
                               title="Editar">

                                <i class="fas fa-edit"></i>

                            </a>

                            <form action="{{ route('escolas.destroy',$escola->id) }}"
                                  method="POST"
                                  style="display:inline-block;">

                                @csrf

                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-danger btn-sm"
                                        title="Excluir"
                                        onclick="return confirm('Deseja excluir esta escola?')">

                                    <i class="fas fa-trash"></i>

                                </button>

                            </form>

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

    vertical-align: middle;

}

.badge{

    font-size: 0.9rem;

}

@media(max-width:768px){

    h1{

        font-size:22px;

    }

    .card-header{

        text-align:center;

    }

    .btn-success{

        width:100%;

        margin-top:10px;

    }

}

</style>

@stop

@section('js')

<script>

$(document).ready(function(){

    $('#table-escolas').DataTable({

        responsive:true,

        autoWidth:false,

        pageLength:25,

        scrollX:true,

        order:[[0,'asc']],

        language:{

            url:"https://cdn.datatables.net/plug-ins/1.13.7/i18n/pt-BR.json"

        }

    });

});

</script>

@stop