@extends('adminlte::page')

@section('title', 'Adicionar Comissão de Votação')

@section('content_header')

    <div>
        <h1 class="m-0">
            <i class="fas fa-user-plus mr-2"></i>
            Comissão de Votação
        </h1>

        <small class="text-muted">
            Adicionar usuário à Comissão de Votação
        </small>
    </div>

@stop


<style>
.votacao-page{font-size:12px}
.votacao-page .votacao-card{border:1px solid #e3e7ec;border-radius:9px;box-shadow:0 2px 10px rgba(0,0,0,.045);overflow:hidden}
.votacao-page .votacao-card>.card-header{background:#fff;border-bottom:1px solid #edf0f3;padding:11px 14px}
.votacao-page .votacao-card>.card-header .card-title{font-size:15px;font-weight:600;margin:0}
.votacao-page .votacao-card>.card-body{padding:15px}
.votacao-page label{font-size:12px;font-weight:600;margin-bottom:5px}
.votacao-page .form-control,.votacao-page .custom-select{font-size:12px;height:36px;border-radius:6px}
.votacao-page .select2-container--bootstrap4 .select2-selection--single{height:36px;border-radius:6px}
.votacao-page .select2-container--bootstrap4 .select2-selection--single .select2-selection__rendered{font-size:12px;line-height:34px}
.votacao-page .select2-container--bootstrap4 .select2-selection--single .select2-selection__arrow{height:34px}
.votacao-page small,.votacao-page .form-text{font-size:11px}
.votacao-page .btn{font-size:12px;line-height:1.25;border-radius:6px;padding:7px 11px}
.votacao-page .btn i{font-size:12px;margin-right:4px}
.votacao-page .alert{font-size:12px;border-radius:7px;padding:8px 10px}
.votacao-page .votacao-info{height:100%;border:1px solid #e3e7ec;border-radius:9px;background:#fafbfc;padding:13px}
.votacao-page .votacao-info-title{font-size:13px;font-weight:600;margin-bottom:9px}
.votacao-page .votacao-info p,.votacao-page .votacao-info li{font-size:11px;line-height:1.45}
.votacao-page .form-actions{display:flex;justify-content:flex-end;gap:7px;margin-top:14px;padding-top:13px;border-top:1px solid #edf0f3}
@media(max-width:767.98px){.votacao-page .votacao-card>.card-body{padding:12px}.votacao-page .form-actions{flex-direction:column-reverse}.votacao-page .form-actions .btn{width:100%}}
</style>
@section('content')
<div class="votacao-page">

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
                action="{{ route('votacao-comissao-usuarios.store') }}"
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
                            Relatório de Participação.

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
                        href="{{ route('votacao-comissao-usuarios.index') }}"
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
                    pertencem à <strong>Comissão de Votação</strong>.

                </p>


                <div class="callout callout-success">

                    <h5>

                        <i class="fas fa-user-check mr-1"></i>

                        Ativo

                    </h5>

                    <p class="mb-0">

                        O usuário terá acesso ao
                        <strong>Relatório de Participação</strong>.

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
                    <strong>Relatório de Participação</strong>.

                </div>

            </div>

        </div>

    </div>

</div>


</div>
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