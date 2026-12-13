@extends('adminlte::page')

@section('title', 'Adicionar Núcleo de Votação')

@section('content_header')

    <div class="sis20-modern page-title-wrap">
        <span class="page-title-icon"><i class="fas fa-user-plus"></i></span>
        <div>
        <h1 class="m-0">
            Núcleo de Votação
        </h1>

        <small class="text-muted page-subtitle">
            Adicionar usuário ao Núcleo de Votação
        </small>
        </div>
    </div>

@stop


@section('content')

<div class="sis20-modern">


@if($errors->any())

    <div class="alert alert-danger alert-dismissible fade show">

        <button type="button" class="close" data-dismiss="alert">
            <span>&times;</span>
        </button>

        <i class="fas fa-exclamation-circle mr-1"></i>

        <strong>Verifique os dados informados.</strong>

        <ul class="mb-0 mt-2">

            @foreach($errors->all() as $error)

                <li>
                    {{ $error }}
                </li>

            @endforeach

        </ul>

    </div>

@endif


<div class="row">

    {{-- =====================================================
         FORMULÁRIO
         ===================================================== --}}

    <div class="col-md-8 col-lg-7">

        <div class="card card-primary card-outline">

            <div class="card-header">

                <h3 class="card-title">

                    <i class="fas fa-user-shield mr-2"></i>

                    Dados do usuário

                </h3>

            </div>


            <form
                action="{{ route('votacao-nucleo-usuarios.store') }}"
                method="POST"
            >

                @csrf


                <div class="card-body">


                    {{-- =====================================================
                         USUÁRIO
                         ===================================================== --}}

                    <div class="form-group">

                        <label for="usuarios_id">

                            Usuário

                            <span class="text-danger">*</span>

                        </label>


                        <select
                            name="usuarios_id"
                            id="usuarios_id"
                            class="form-control @error('usuarios_id') is-invalid @enderror"
                            required
                            style="width: 100%;"
                        >

                            <option value="">
                                Digite o nome, unidade ou CPF...
                            </option>


                            @foreach($usuarios as $usuario)

                                @php

                                    $nome = $usuario->nome ?? '';

                                    $unidade = $usuario->unidade_nome
                                        ?? 'Unidade não definida';

                                    $cpf = $usuario->colaborador->cpf
                                        ?? '';

                                @endphp


                                <option
                                    value="{{ $usuario->id }}"
                                    {{ old('usuarios_id') == $usuario->id ? 'selected' : '' }}
                                >

                                    {{ $nome }}
                                    | {{ $unidade }}
                                    @if($cpf)
                                        | CPF: {{ $cpf }}
                                    @endif

                                </option>

                            @endforeach

                        </select>


                        @error('usuarios_id')

                            <span class="invalid-feedback">
                                {{ $message }}
                            </span>

                        @enderror


                        <small class="form-text text-muted">

                            <i class="fas fa-search mr-1"></i>

                            Digite o nome, unidade ou CPF para localizar
                            o usuário.

                        </small>

                    </div>


                    {{-- =====================================================
                         STATUS
                         ===================================================== --}}

                    <div class="form-group">

                        <label for="ativo">

                            Status

                            <span class="text-danger">*</span>

                        </label>


                        <select
                            name="ativo"
                            id="ativo"
                            class="form-control @error('ativo') is-invalid @enderror"
                            required
                        >

                            <option
                                value="1"
                                {{ old('ativo', '1') == '1' ? 'selected' : '' }}
                            >
                                Ativo
                            </option>

                            <option
                                value="0"
                                {{ old('ativo') === '0' ? 'selected' : '' }}
                            >
                                Inativo
                            </option>

                        </select>


                        @error('ativo')

                            <span class="invalid-feedback">
                                {{ $message }}
                            </span>

                        @enderror


                        <small class="form-text text-muted">

                            <i class="fas fa-info-circle mr-1"></i>

                            Usuários ativos terão acesso ao
                            Relatório de Participação do Núcleo.

                        </small>

                    </div>


                </div>


                {{-- =====================================================
                     BOTÕES
                     ===================================================== --}}

                <div class="card-footer">

                    <button
                        type="submit"
                        class="btn btn-success"
                    >

                        <i class="fas fa-save mr-1"></i>

                        Salvar

                    </button>


                    <a
                        href="{{ route('votacao-nucleo-usuarios.index') }}"
                        class="btn btn-secondary"
                    >

                        <i class="fas fa-arrow-left mr-1"></i>

                        Voltar

                    </a>

                </div>


            </form>

        </div>

    </div>


    {{-- =====================================================
         INFORMAÇÕES
         ===================================================== --}}

    <div class="col-md-4 col-lg-5">

        <div class="card card-info card-outline">

            <div class="card-header">

                <h3 class="card-title">

                    <i class="fas fa-info-circle mr-2"></i>

                    Controle de acesso

                </h3>

            </div>


            <div class="card-body">

                <p>

                    Esta tela permite definir quais usuários
                    pertencem ao <strong>Núcleo de Votação</strong>.

                </p>


                <div class="callout callout-success">

                    <h5>

                        <i class="fas fa-user-check mr-1"></i>

                        Ativo

                    </h5>

                    <p class="mb-0">

                        O usuário terá acesso ao
                        <strong>Relatório de Participação do Núcleo</strong>.

                    </p>

                </div>


                <div class="callout callout-secondary">

                    <h5>

                        <i class="fas fa-user-slash mr-1"></i>

                        Inativo

                    </h5>

                    <p class="mb-0">

                        O usuário continuará cadastrado,
                        mas não terá acesso ao relatório.

                    </p>

                </div>


                <hr>


                <div class="text-muted">

                    <i class="fas fa-shield-alt mr-1"></i>

                    O controle de acesso é aplicado somente
                    à tela de
                    <strong>Relatório de Participação do Núcleo</strong>.

                </div>

            </div>

        </div>

    </div>

</div>

</div>
@stop


@section('css')

<style>
    .sis20-modern {
        font-size: 12px;
    }

    .sis20-modern .page-title-wrap {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 14px;
    }

    .sis20-modern .page-title-icon {
        width: 38px;
        height: 38px;
        border-radius: 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: rgba(0,123,255,.09);
        color: #007bff;
        font-size: 17px;
        flex: 0 0 auto;
    }

    .sis20-modern .page-title-wrap h1 {
        font-size: 24px !important;
        line-height: 1.15;
        font-weight: 600;
        margin: 0 !important;
    }

    .sis20-modern .page-subtitle {
        display: block;
        font-size: 12px;
        line-height: 1.35;
        color: #6c757d;
        margin-top: 3px;
    }

    .sis20-modern .card {
        border: 1px solid #e5e9ef;
        border-radius: 9px;
        box-shadow: 0 2px 10px rgba(0,0,0,.045);
        overflow: hidden;
    }

    .sis20-modern .card + .card {
        margin-top: 14px;
    }

    .sis20-modern .card-header {
        background: #fff;
        border-bottom: 1px solid #edf0f3;
        padding: 11px 14px;
    }

    .sis20-modern .card-title {
        font-size: 15px !important;
        font-weight: 600;
        margin: 0;
    }

    .sis20-modern .card-title i {
        font-size: 13px;
    }

    .sis20-modern .card-body {
        padding: 14px;
    }

    .sis20-modern .card-footer {
        background: #fafbfc;
        border-top: 1px solid #edf0f3;
        padding: 10px 14px;
    }

    .sis20-modern label {
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .sis20-modern .form-control,
    .sis20-modern select {
        font-size: 12px;
        min-height: 36px;
        border-radius: 6px;
    }

    .sis20-modern .form-text,
    .sis20-modern small {
        font-size: 11px;
        line-height: 1.4;
    }

    .sis20-modern .btn {
        font-size: 12px;
        line-height: 1.25;
        border-radius: 6px;
        padding: 7px 11px;
    }

    .sis20-modern .btn-sm {
        font-size: 12px;
        padding: 5px 9px;
    }

    .sis20-modern .btn i {
        font-size: 12px;
    }

    .sis20-modern .alert {
        font-size: 12px;
        border-radius: 7px;
        padding: 8px 10px;
        margin-bottom: 12px;
    }

    .sis20-modern .callout {
        margin: 9px 0;
        padding: 9px 11px;
        border-radius: 6px;
    }

    .sis20-modern .callout h5 {
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .sis20-modern .callout p {
        font-size: 11px;
        line-height: 1.4;
    }

    .sis20-modern .table {
        font-size: 12.5px;
    }

    .sis20-modern .table thead th {
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .15px;
        color: #5f6873;
        background: #f8f9fa;
        border-bottom: 1px solid #e2e6ea;
        padding: 9px 10px;
        white-space: nowrap;
    }

    .sis20-modern .table tbody td {
        padding: 8px 10px;
        vertical-align: middle;
        border-top-color: #f0f2f4;
    }

    .sis20-modern .table-hover tbody tr:hover {
        background: #fafcff;
    }

    .sis20-modern .badge {
        font-size: 11px;
        font-weight: 600;
        border-radius: 12px;
        padding: 4px 8px;
    }

    @media (max-width: 767.98px) {
        .sis20-modern .card-body {
            padding: 12px;
        }

        .sis20-modern .page-title-wrap {
            align-items: flex-start;
        }

        .sis20-modern .page-title-wrap h1 {
            font-size: 24px !important;
        }

        .sis20-modern .table thead th,
        .sis20-modern .table tbody td {
            padding: 7px 8px;
        }
    }
</style>

@stop

@section('js')

<script>

$(document).ready(function () {

    $('#usuarios_id').select2({

        theme: 'bootstrap4',

        placeholder: 'Digite o nome, unidade ou CPF...',

        allowClear: true,

        width: '100%'

    });

});

</script>

@stop