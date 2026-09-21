@extends('adminlte::page')

@section('title', 'Vínculos Motorista / Veículo')

@section('content_header')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

    <div>

        <h1 class="mb-0">
            <i class="fas fa-link text-primary"></i>
            Vínculos Motorista / Veículo
        </h1>

        <small class="text-muted">
            Gerencie os vínculos entre motoristas e veículos utilizados pelo Transporte.
        </small>

    </div>


    <div class="mt-3 mt-md-0">

        <a
            href="{{ route('transportes.motoristas_veiculos.create') }}"
            class="btn btn-primary"
        >
            <i class="fas fa-plus"></i>
            Novo Vínculo
        </a>

    </div>

</div>

@stop


@section('content')


@if(session('success'))

<div class="alert alert-success alert-dismissible fade show">

    <i class="fas fa-check-circle"></i>

    {{ session('success') }}

    <button
        type="button"
        class="close"
        data-dismiss="alert"
    >
        <span>&times;</span>
    </button>

</div>

@endif


@if(session('error'))

<div class="alert alert-danger alert-dismissible fade show">

    <i class="fas fa-times-circle"></i>

    {{ session('error') }}

    <button
        type="button"
        class="close"
        data-dismiss="alert"
    >
        <span>&times;</span>
    </button>

</div>

@endif


<div class="card card-primary card-outline">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-list"></i>

            Motoristas e Veículos Vinculados

        </h3>

    </div>


    <div class="card-body table-responsive">

        <table
            id="tabelaVinculos"
            class="table table-bordered table-hover table-striped w-100"
        >

            <thead class="thead-light">

                <tr>

                    <th width="7%">
                        ID
                    </th>

                    <th>
                        Motorista
                    </th>

                    <th>
                        Veículo
                    </th>

                    <th>
                        Placa
                    </th>

                    <th width="13%">
                        Início
                    </th>

                    <th width="13%">
                        Fim
                    </th>

                    <th width="10%">
                        Status
                    </th>

                    <th width="16%" class="text-center">
                        Ações
                    </th>

                </tr>

            </thead>


            <tbody>

                @forelse($vinculos as $vinculo)

                    <tr>

                        {{-- ID --}}

                        <td>
                            {{ $vinculo->id }}
                        </td>


                        {{-- MOTORISTA --}}

                        <td>

                            @if($vinculo->motorista)

                                <strong>
                                    {{ $vinculo->motorista->nome }}
                                </strong>

                            @else

                                <span class="text-muted">
                                    Motorista não encontrado
                                </span>

                            @endif

                        </td>


                        {{-- VEÍCULO --}}

                        <td>

                            @if($vinculo->veiculo)

                                {{ $vinculo->veiculo->descricao }}

                                @if($vinculo->veiculo->modelo)

                                    <small class="text-muted">
                                        ({{ $vinculo->veiculo->modelo }})
                                    </small>

                                @endif

                            @else

                                <span class="text-muted">
                                    Veículo não encontrado
                                </span>

                            @endif

                        </td>


                        {{-- PLACA --}}

                        <td>

                            @if($vinculo->veiculo)

                                <strong>
                                    {{ $vinculo->veiculo->placa }}
                                </strong>

                            @else

                                -

                            @endif

                        </td>


                        {{-- DATA INÍCIO --}}

                        <td>

                            @if($vinculo->data_inicio)

                                {{ \Carbon\Carbon::parse($vinculo->data_inicio)->format('d/m/Y') }}

                            @else

                                -

                            @endif

                        </td>


                        {{-- DATA FIM --}}

                        <td>

                            @if($vinculo->data_fim)

                                {{ \Carbon\Carbon::parse($vinculo->data_fim)->format('d/m/Y') }}

                            @else

                                <span class="text-muted">
                                    Sem término
                                </span>

                            @endif

                        </td>


                        {{-- STATUS --}}

                        <td class="text-center">

                            @if($vinculo->ativo)

                                <span class="badge badge-success">

                                    <i class="fas fa-check-circle"></i>

                                    Ativo

                                </span>

                            @else

                                <span class="badge badge-danger">

                                    <i class="fas fa-times-circle"></i>

                                    Inativo

                                </span>

                            @endif

                        </td>


                        {{-- AÇÕES --}}

                        <td class="text-center">

                            {{-- VISUALIZAR --}}

                            <a
                                href="{{ route(
                                    'transportes.motoristas_veiculos.show',
                                    $vinculo->id
                                ) }}"
                                class="btn btn-info btn-sm"
                                title="Visualizar"
                            >

                                <i class="fas fa-eye"></i>

                            </a>


                            {{-- EDITAR --}}

                            <a
                                href="{{ route(
                                    'transportes.motoristas_veiculos.edit',
                                    $vinculo->id
                                ) }}"
                                class="btn btn-warning btn-sm"
                                title="Editar"
                            >

                                <i class="fas fa-edit"></i>

                            </a>


                            {{-- DESATIVAR --}}

                            @if($vinculo->ativo)

                                <form
                                    action="{{ route(
                                        'transportes.motoristas_veiculos.destroy',
                                        $vinculo->id
                                    ) }}"
                                    method="POST"
                                    class="d-inline formulario-desativar"
                                >

                                    @csrf

                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn btn-danger btn-sm"
                                        title="Desativar vínculo"
                                    >

                                        <i class="fas fa-ban"></i>

                                    </button>

                                </form>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td
                            colspan="8"
                            class="text-center text-muted"
                        >

                            <i class="fas fa-info-circle"></i>

                            Nenhum vínculo Motorista / Veículo cadastrado.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@stop


@section('css')

<style>

    #tabelaVinculos th,
    #tabelaVinculos td {
        vertical-align: middle;
    }


    .badge {
        font-size: 90%;
    }


    @media (max-width: 768px) {

        #tabelaVinculos {
            font-size: 0.85rem;
        }

    }

</style>

@stop


@section('js')

<script>

$(function() {

    $('#tabelaVinculos').DataTable({

        responsive: true,

        autoWidth: false,

        pageLength: 25,

        order: [
            [0, 'desc']
        ],

        language: {

            url: '//cdn.datatables.net/plug-ins/1.13.8/i18n/pt-BR.json'

        }

    });


    /*
    |--------------------------------------------------------------------------
    | Desativar vínculo
    |--------------------------------------------------------------------------
    */

    $('.formulario-desativar').submit(function(e) {

        e.preventDefault();

        let form = this;

        Swal.fire({

            title: 'Desativar vínculo?',

            text: 'O vínculo será encerrado e seu histórico será preservado.',

            icon: 'question',

            showCancelButton: true,

            confirmButtonColor: '#dc3545',

            cancelButtonColor: '#6c757d',

            confirmButtonText: 'Sim, desativar',

            cancelButtonText: 'Cancelar'

        }).then(function(result) {

            if (result.isConfirmed) {

                form.submit();

            }

        });

    });

});

</script>

@stop