@extends('adminlte::page')

@section('title', 'Candidatos')

@section('content_header')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

    <div>

        <h1 class="mb-0">

            <i class="fas fa-users"></i>

            Candidatos do Evento

        </h1>

        <small class="text-muted">

            Gerenciamento dos candidatos

        </small>

    </div>

</div>

@stop


@section('content')


{{-- =====================================================
     ALERTAS
     ===================================================== --}}

@if(session('success'))

    <div class="alert alert-success alert-dismissible fade show">

        <i class="fas fa-check-circle mr-1"></i>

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

        <i class="fas fa-exclamation-circle mr-1"></i>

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


{{-- =====================================================
     CARD
     ===================================================== --}}

<div class="card card-primary card-outline">


    {{-- =================================================
         HEADER
         ================================================= --}}

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-calendar-check mr-1"></i>

            Evento:
            <strong>{{ $evento->titulo }}</strong>

        </h3>


        <div class="card-tools">


            {{-- ADICIONAR --}}
            <a
                href="{{ route(
                    'votacao-candidatos.create',
                    ['evento' => $evento->id]
                ) }}"
                class="btn btn-success btn-sm"
            >

                <i class="fas fa-user-plus mr-1"></i>

                Adicionar Candidato

            </a>


            {{-- VOLTAR --}}
            <a
                href="{{ route('votacao-eventos.index') }}"
                class="btn btn-secondary btn-sm"
            >

                <i class="fas fa-arrow-left mr-1"></i>

                Voltar

            </a>

        </div>

    </div>


    {{-- =================================================
         BODY
         ================================================= --}}

    <div class="card-body">


        @if($candidatos->count() == 0)

            <div class="alert alert-warning">

                <i class="fas fa-info-circle mr-1"></i>

                Nenhum candidato cadastrado neste evento.

            </div>

        @else


            <div class="table-responsive">

                <table
                    id="table-candidatos"
                    class="table table-bordered table-hover table-striped"
                >

                    <thead>

                        <tr>

                            <th width="90">
                                Foto
                            </th>

                            <th>
                                Nome
                            </th>

                            <th>
                                Unidade
                            </th>

                            <th>
                                CPF
                            </th>

                            <th width="120">
                                Status Foto
                            </th>

                            <th width="100">
                                Status
                            </th>

                            <th width="80">
                                Votos
                            </th>

                            <th width="180">
                                Ações
                            </th>

                        </tr>

                    </thead>


                    <tbody>


                    @foreach($candidatos as $candidato)

                        <tr>


                            {{-- =================================================
                                 FOTO
                                 ================================================= --}}

                            <td class="text-center">

                                @if(!empty($candidato->foto))

                                    <img
                                        src="{{ asset(
                                            'storage/'.$candidato->foto
                                        ) }}"
                                        width="45"
                                        height="45"
                                        class="img-circle"
                                        style="
                                            object-fit:cover;
                                            border:2px solid #28a745;
                                        "
                                    >

                                @else

                                    <img
                                        src="{{ asset('img/avatar.png') }}"
                                        width="45"
                                        height="45"
                                        class="img-circle"
                                        style="opacity:.6;"
                                    >

                                @endif

                            </td>


                            {{-- =================================================
                                 NOME
                                 ================================================= --}}

                            <td>

                                <i class="fas fa-user-circle text-muted mr-1"></i>

                                {{ $candidato->usuario->nome }}

                            </td>


                            {{-- =================================================
                                 UNIDADE
                                 ================================================= --}}

                            <td>

                                <i class="fas fa-building text-muted mr-1"></i>

                                {{ $candidato->unidade ?? 'Unidade não definida' }}

                            </td>


                            {{-- =================================================
                                 CPF
                                 ================================================= --}}

                            <td>

                                {{ $candidato->usuario->login }}

                            </td>


                            {{-- =================================================
                                 STATUS FOTO
                                 ================================================= --}}

                            <td>

                                @if(!empty($candidato->foto))

                                    <span class="badge badge-success">

                                        <i class="fas fa-image mr-1"></i>

                                        Com foto

                                    </span>

                                @else

                                    <span class="badge badge-secondary">

                                        <i class="fas fa-user mr-1"></i>

                                        Sem foto

                                    </span>

                                @endif

                            </td>


                            {{-- =================================================
                                 STATUS
                                 ================================================= --}}

                            <td>

                                @if($candidato->ativo)

                                    <span class="badge badge-success">

                                        <i class="fas fa-check mr-1"></i>

                                        Ativo

                                    </span>

                                @else

                                    <span class="badge badge-danger">

                                        <i class="fas fa-ban mr-1"></i>

                                        Inativo

                                    </span>

                                @endif

                            </td>


                            {{-- =================================================
                                 VOTOS
                                 ================================================= --}}

                            <td class="text-center">

                                @if($candidato->votos_count > 0)

                                    <span class="badge badge-primary">

                                        {{ $candidato->votos_count }}

                                    </span>

                                @else

                                    <span class="badge badge-secondary">

                                        0

                                    </span>

                                @endif

                            </td>


                            {{-- =================================================
                                 AÇÕES
                                 ================================================= --}}

                            <td class="text-center">


                                {{-- ATIVAR / INATIVAR --}}
                                <form
                                    action="{{ route(
                                        'votacao-candidatos.update',
                                        $candidato->id
                                    ) }}"
                                    method="POST"
                                    style="display:inline;"
                                >

                                    @csrf

                                    @method('PUT')

                                    <button
                                        type="submit"
                                        class="btn btn-warning btn-sm"
                                        data-toggle="tooltip"
                                        title="{{
                                            $candidato->ativo
                                                ? 'Inativar candidato'
                                                : 'Ativar candidato'
                                        }}"
                                    >

                                        <i class="fas fa-sync-alt"></i>

                                    </button>

                                </form>


                                {{-- FOTO --}}
                                <a
                                    href="{{ route(
                                        'candidatos.foto',
                                        $candidato->id
                                    ) }}"
                                    class="btn btn-info btn-sm"
                                    data-toggle="tooltip"
                                    title="Alterar foto do candidato"
                                >

                                    <i class="fas fa-camera"></i>

                                </a>


                                {{-- =================================================
                                     EXCLUIR
                                     ================================================= --}}

                                @if($candidato->votos_count > 0)

                                    <button
                                        type="button"
                                        class="btn btn-secondary btn-sm"
                                        disabled
                                        data-toggle="tooltip"
                                        title="Este candidato possui votos e não pode ser excluído"
                                    >

                                        <i class="fas fa-lock"></i>

                                    </button>

                                @else

                                    <form
                                        action="{{ route(
                                            'votacao-candidatos.destroy',
                                            $candidato->id
                                        ) }}"
                                        method="POST"
                                        class="form-excluir"
                                        style="display:inline;"
                                    >

                                        @csrf

                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn btn-danger btn-sm"
                                            data-toggle="tooltip"
                                            title="Excluir candidato"
                                        >

                                            <i class="fas fa-trash"></i>

                                        </button>

                                    </form>

                                @endif


                            </td>


                        </tr>

                    @endforeach


                    </tbody>

                </table>

            </div>

        @endif


    </div>


    {{-- =================================================
         FOOTER
         ================================================= --}}

    <div class="card-footer text-muted">

        <i class="fas fa-info-circle mr-1"></i>

        Candidatos com votos registrados não podem ser excluídos.

    </div>


</div>

@stop


{{-- =====================================================
     PLUGINS
     ===================================================== --}}

@section('plugins.Datatables', true)


@section('js')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<script>

$(function () {


    // =====================================================
    // TOOLTIPS
    // =====================================================

    $('[data-toggle="tooltip"]').tooltip();


    // =====================================================
    // DATATABLE
    // =====================================================

    $('#table-candidatos').DataTable({

        responsive: true,

        autoWidth: false,

        pageLength: 25,

        language: {

            url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/pt-BR.json'

        },

        order: [

            [1, 'asc']

        ]

    });


    // =====================================================
    // EXCLUSÃO DO CANDIDATO
    // =====================================================

    document
        .querySelectorAll('.form-excluir')
        .forEach(function (form) {


            form.addEventListener('submit', function (e) {

                e.preventDefault();


                Swal.fire({

                    title: 'Remover candidato?',

                    text: 'Esta ação não poderá ser desfeita.',

                    icon: 'warning',

                    showCancelButton: true,

                    confirmButtonColor: '#dc3545',

                    cancelButtonColor: '#6c757d',

                    confirmButtonText:
                        '<i class="fas fa-trash mr-1"></i> Sim, remover',

                    cancelButtonText:
                        '<i class="fas fa-times mr-1"></i> Cancelar',

                    reverseButtons: false

                }).then(function (result) {


                    // =================================================
                    // IMPORTANTE:
                    // Só envia o DELETE depois da confirmação.
                    // =================================================

                    if (result.isConfirmed) {

                        form.submit();

                    }

                });


            });

        });


});

</script>

@stop