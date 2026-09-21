@extends('adminlte::page')

@section('title', 'Adicionar Acesso - Administrador de Reserva de Salas')

@section('content_header')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

        <div>

            <h1 class="m-0">
                <i class="fas fa-user-plus text-primary mr-2"></i>
                Adicionar Acesso
            </h1>

            <small class="text-muted">
                Autorize um usuário a acessar o Administrador de Reserva de Salas.
            </small>

        </div>

        <div class="mt-2 mt-md-0">

            <a
                href="{{ route('reserva-salas.admin.permissoes.index') }}"
                class="btn btn-secondary btn-sm"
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

        <div class="card card-primary card-outline">

            <div class="card-header">

                <h3 class="card-title">
                    <i class="fas fa-user-shield mr-2"></i>
                    Novo Usuário Autorizado
                </h3>

            </div>


            <form
                action="{{ route('reserva-salas.admin.permissoes.store') }}"
                method="POST"
            >

                @csrf


                <div class="card-body">

                    @if($errors->any())

                        <div class="alert alert-danger">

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


                    <div class="alert alert-info mb-0 mt-3">

                        <i class="fas fa-info-circle mr-2"></i>

                        O usuário selecionado terá acesso ao
                        <strong>Administrador de Reserva de Salas</strong>.

                    </div>

                </div>


                <div class="card-footer d-flex justify-content-between">

                    <a
                        href="{{ route('reserva-salas.admin.permissoes.index') }}"
                        class="btn btn-secondary"
                    >

                        <i class="fas fa-times mr-1"></i>
                        Cancelar

                    </a>


                    <button
                        type="submit"
                        class="btn btn-primary"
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

    .card {
        margin-bottom: 0;
    }


    label {
        font-weight: 600;
    }


    .select2-container {
        width: 100% !important;
    }


    .select2-container--default
    .select2-selection--single {

        height: 38px;

        border: 1px solid #ced4da;

        border-radius: .25rem;

    }


    .select2-container--default
    .select2-selection--single
    .select2-selection__rendered {

        line-height: 36px;

        padding-left: 12px;

    }


    .select2-container--default
    .select2-selection--single
    .select2-selection__arrow {

        height: 36px;

    }


    .dados-usuario {

        border: 1px solid #dee2e6;

        border-radius: 6px;

        background: #f8f9fa;

        padding: 15px;

    }


    .info-item {

        background: #fff;

        border: 1px solid #e9ecef;

        border-radius: 5px;

        padding: 10px 12px;

        margin-bottom: 10px;

    }


    .info-label {

        display: block;

        color: #6c757d;

        font-size: 11px;

        font-weight: 600;

        text-transform: uppercase;

        margin-bottom: 3px;

    }


    .info-value {

        display: block;

        color: #212529;

        font-size: 14px;

        font-weight: 500;

    }


    @media (max-width: 767.98px) {

        .card-footer {

            flex-direction: column;

            gap: 8px;

        }


        .card-footer .btn {

            width: 100%;

        }

    }

</style>

@stop