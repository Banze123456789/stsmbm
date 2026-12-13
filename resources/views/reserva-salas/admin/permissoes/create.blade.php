@extends('adminlte::page')

@section('title', 'Adicionar Acesso - Administrador de Reserva de Salas')

@section('content_header')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center reserva-page-header">

        <div>
            <h1 class="m-0 reserva-page-title">
                <i class="fas fa-user-plus text-primary mr-2"></i>
                Adicionar Acesso
            </h1>

            <div class="reserva-page-subtitle">
                Autorize um usuário a acessar o Administrador de Reserva de Salas.
            </div>
        </div>

        <div class="mt-2 mt-md-0">
            <a
                href="{{ route('reserva-salas.admin.permissoes.index') }}"
                class="btn btn-secondary btn-sm reserva-btn"
            >
                <i class="fas fa-arrow-left mr-1"></i>
                Voltar
            </a>
        </div>

    </div>

@stop


@section('content')

<div class="row justify-content-center">

    <div class="col-12 col-md-10 col-lg-8">

        <div class="card card-primary card-outline reserva-form-card">

            <div class="card-header reserva-card-header">

                <h3 class="card-title">
                    <i class="fas fa-user-shield mr-2 text-primary"></i>
                    Novo Usuário Autorizado
                </h3>

                <small>
                    Selecione o usuário que receberá acesso ao administrador.
                </small>

            </div>


            <form
                action="{{ route('reserva-salas.admin.permissoes.store') }}"
                method="POST"
            >

                @csrf


                <div class="card-body">

                    @if($errors->any())

                        <div class="alert alert-danger reserva-alert reserva-alert-danger">

                            <i class="fas fa-exclamation-circle mr-2"></i>

                            <strong>
                                Verifique os dados informados.
                            </strong>

                            <ul class="mb-0 mt-2">

                                @foreach($errors->all() as $error)

                                    <li>
                                        {{ $error }}
                                    </li>

                                @endforeach

                            </ul>

                        </div>

                    @endif


                    <div class="form-group">

                        <label for="idusuario">

                            Usuário
                            <span class="text-danger">*</span>

                        </label>


                        <select
                            name="idusuario"
                            id="idusuario"
                            class="form-control select2 @error('idusuario') is-invalid @enderror"
                            data-placeholder="Digite o nome ou CPF para pesquisar"
                            required
                        >

                            <option value=""></option>


                            @foreach($usuarios as $usuario)

                                <option
                                    value="{{ $usuario->id }}"
                                    data-cpf="{{ $usuario->colaborador->cpf ?? '' }}"
                                    data-unidade="{{ $usuario->unidade->unidade ?? '' }}"
                                    {{ old('idusuario') == $usuario->id ? 'selected' : '' }}
                                >

                                    {{ $usuario->nome }}
                                    — CPF: {{ $usuario->colaborador->cpf ?? 'Não informado' }}
                                    — Unidade: {{ $usuario->unidade->unidade ?? 'Não informada' }}

                                </option>

                            @endforeach

                        </select>


                        @error('idusuario')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror


                        <small class="form-text text-muted">
                            Digite o nome ou CPF para localizar o usuário.
                        </small>

                    </div>


                    {{-- =================================================
                         DADOS DO USUÁRIO SELECIONADO
                         ================================================= --}}

                    <div
                        id="dadosUsuario"
                        class="dados-usuario d-none"
                    >

                        <div class="row">

                            <div class="col-12 col-md-6">

                                <div class="info-item">

                                    <span class="info-label">

                                        <i class="fas fa-user mr-1"></i>
                                        Nome

                                    </span>


                                    <span
                                        id="usuarioNome"
                                        class="info-value"
                                    >
                                        -
                                    </span>

                                </div>

                            </div>


                            <div class="col-12 col-md-6">

                                <div class="info-item">

                                    <span class="info-label">

                                        <i class="fas fa-id-card mr-1"></i>
                                        CPF

                                    </span>


                                    <span
                                        id="usuarioCpf"
                                        class="info-value"
                                    >
                                        -
                                    </span>

                                </div>

                            </div>


                            <div class="col-12">

                                <div class="info-item">

                                    <span class="info-label">

                                        <i class="fas fa-building mr-1"></i>
                                        Unidade

                                    </span>


                                    <span
                                        id="usuarioUnidade"
                                        class="info-value"
                                    >
                                        -
                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>


                    <div class="alert alert-info mb-0 mt-3 reserva-alert reserva-alert-info">

                        <i class="fas fa-info-circle mr-2"></i>

                        O usuário selecionado terá acesso ao
                        <strong>Administrador de Reserva de Salas</strong>.

                    </div>

                </div>


                <div class="card-footer d-flex justify-content-between reserva-card-footer">

                    <a
                        href="{{ route('reserva-salas.admin.permissoes.index') }}"
                        class="btn btn-secondary reserva-btn"
                    >

                        <i class="fas fa-times mr-1"></i>
                        Cancelar

                    </a>


                    <button
                        type="submit"
                        class="btn btn-primary reserva-btn"
                    >

                        <i class="fas fa-save mr-1"></i>
                        Autorizar Usuário

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@stop


@section('js')

<script>

    $(document).ready(function () {

        $('#idusuario').select2({
            width: '100%',
            placeholder: 'Digite o nome ou CPF para pesquisar',
            allowClear: true,
            language: {
                noResults: function () {
                    return 'Nenhum usuário encontrado.';
                },
                searching: function () {
                    return 'Pesquisando...';
                }
            }
        });


        function atualizarDadosUsuario() {

            const option = $('#idusuario option:selected');


            if (!option.val()) {

                $('#dadosUsuario').addClass('d-none');

                $('#usuarioNome').text('-');
                $('#usuarioCpf').text('-');
                $('#usuarioUnidade').text('-');

                return;
            }


            const nome = option.text()
                .split('— CPF:')[0]
                .trim();


            const cpf = option.attr('data-cpf') || 'Não informado';

            const unidade = option.attr('data-unidade') || 'Não informada';


            $('#usuarioNome').text(nome);
            $('#usuarioCpf').text(cpf);
            $('#usuarioUnidade').text(unidade);

            $('#dadosUsuario').removeClass('d-none');

        }


        $('#idusuario').on(
            'change',
            function () {

                atualizarDadosUsuario();

            }
        );


        atualizarDadosUsuario();

    });

</script>

@stop


@section('css')

<style>
    /* =========================================================
       RESERVA DE SALAS — PADRÃO SIS20
       ========================================================= */

    .reserva-page-header {
        margin-bottom: 14px;
        gap: 12px;
    }

    .reserva-page-title {
        font-size: 24px;
        font-weight: 500;
        line-height: 1.2;
        color: #212529;
    }

    .reserva-page-title i {
        font-size: 20px;
    }

    .reserva-page-subtitle {
        margin-top: 4px;
        font-size: 12px;
        color: #6c757d;
        line-height: 1.4;
    }

    .reserva-btn {
        min-height: 34px;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
    }

    .reserva-btn i {
        font-size: 11px;
    }

    .reserva-form-card {
        margin-bottom: 0;
        border-radius: 8px;
        border: 1px solid #e1e5e9;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,.04);
    }

    .reserva-card-header {
        padding: 12px 16px;
        background: #f8fafc;
        border-top: 3px solid #007bff;
        border-bottom: 1px solid #e5e8eb;
    }

    .reserva-card-header .card-title {
        margin: 0;
        font-size: 15px;
        font-weight: 600;
        color: #343a40;
    }

    .reserva-card-header small {
        display: block;
        margin-top: 3px;
        margin-left: 29px;
        font-size: 11px;
        color: #6c757d;
    }

    .reserva-form-card .card-body {
        padding: 16px;
    }

    .reserva-form-card label {
        margin-bottom: 5px;
        font-size: 12px;
        font-weight: 600;
        color: #343a40;
    }

    .reserva-form-card .form-text {
        margin-top: 5px;
        font-size: 11px;
    }

    /* Select2 */
    .select2-container {
        width: 100% !important;
        font-size: 12px;
    }

    .select2-container--default .select2-selection--single {
        height: 38px;
        border: 1px solid #ced4da;
        border-radius: 6px;
    }

    .select2-container--default
    .select2-selection--single
    .select2-selection__rendered {
        line-height: 36px;
        padding-left: 12px;
        padding-right: 30px;
        font-size: 12px;
    }

    .select2-container--default
    .select2-selection--single
    .select2-selection__arrow {
        height: 36px;
    }

    .select2-results__option,
    .select2-search__field {
        font-size: 12px !important;
    }

    .select2-container--default.select2-container--focus
    .select2-selection--single,
    .select2-container--default.select2-container--open
    .select2-selection--single {
        border-color: #80bdff;
        box-shadow: 0 0 0 .12rem rgba(0,123,255,.10);
    }

    /* Alertas */
    .reserva-alert {
        padding: 9px 11px;
        margin-bottom: 14px;
        border-radius: 6px;
        font-size: 12px;
    }

    .reserva-alert ul {
        font-size: 11px;
    }

    /* Dados do usuário */
    .dados-usuario {
        padding: 12px;
        border: 1px solid #dfe4e8;
        border-radius: 7px;
        background: #f8fafc;
    }

    .info-item {
        padding: 9px 11px;
        margin-bottom: 8px;
        border: 1px solid #e6e9ec;
        border-radius: 6px;
        background: #fff;
    }

    .info-label {
        display: block;
        margin-bottom: 3px;
        color: #6c757d;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
    }

    .info-value {
        display: block;
        color: #343a40;
        font-size: 12.5px;
        font-weight: 500;
        line-height: 1.4;
    }

    .reserva-alert-info {
        font-size: 12px;
    }

    /* Rodapé */
    .reserva-card-footer {
        padding: 10px 15px;
        background: #f8f9fa;
        border-top: 1px solid #e5e8eb;
    }

    /* Mobile */
    @media (max-width: 767.98px) {
        .reserva-page-header {
            align-items: flex-start !important;
        }

        .reserva-form-card .card-body {
            padding: 13px;
        }

        .reserva-card-footer {
            gap: 8px;
        }
    }

    @media (max-width: 576px) {
        .reserva-page-title {
            font-size: 22px;
        }

        .reserva-page-title i {
            font-size: 18px;
        }

        .reserva-card-footer {
            flex-direction: column-reverse;
        }

        .reserva-card-footer .reserva-btn {
            width: 100%;
        }
    }
</style>

@stop