@extends('adminlte::page')



@section('title', 'Nova Unidade')



@section('content_header')

    <div class="sis20-page-header d-flex justify-content-between align-items-center flex-wrap">

        <h1 class="sis20-page-main-title">

            <i class="fas fa-hospital mr-2"></i>

            Cadastro de Nova Unidade

        </h1>

    </div>

@stop



@section('content')

    <div class="container-fluid">

        <div class="card card-primary sis20-unit-card">

            <div class="card-header">

                <h3 class="card-title">

                    <i class="fas fa-edit mr-2 text-primary"></i>

                    Dados da Unidade

                </h3>

            </div>



            <form method="POST" id="form_gravar" action="{{ route('unidades.store') }}">

                @csrf



                <div class="card-body">

                    <div class="row">

                        <div class="col-lg-3 col-md-6">

                            <div class="form-group">

                                <label for="cnes">

                                    CNES <span class="text-danger">*</span>

                                </label>

                                <input

                                    type="text"

                                    class="form-control @error('cnes') is-invalid @enderror"

                                    id="cnes"

                                    name="cnes"

                                    maxlength="7"

                                    value="{{ old('cnes') }}"

                                    placeholder="0000000">

                                <small id="erro-cnes" class="text-danger" style="display:none;">

                                    CNES deve conter exatamente 7 dígitos.

                                </small>

                                @error('cnes')

                                    <small class="text-danger">{{ $message }}</small>

                                @enderror

                            </div>

                        </div>



                        <div class="col-lg-3 col-md-6">

                            <div class="form-group">

                                <label for="centro_custo">

                                    Centro de Custo

                                </label>

                                <input

                                    type="text"

                                    class="form-control @error('centro_custo') is-invalid @enderror"

                                    id="centro_custo"

                                    name="centro_custo"

                                    maxlength="10"

                                    value="{{ old('centro_custo') }}"

                                    placeholder="Ex.: 012345">

                                <small id="erro-centro_custo" class="text-danger" style="display:none;">

                                    Informe no mínimo 6 dígitos.

                                </small>

                                @error('centro_custo')

                                    <small class="text-danger">{{ $message }}</small>

                                @enderror

                            </div>

                        </div>



                        <div class="col-lg-6 col-md-12">

                            <div class="form-group">

                                <label for="unidade">

                                    Unidade <span class="text-danger">*</span>

                                </label>

                                <input

                                    type="text"

                                    class="form-control @error('unidade') is-invalid @enderror"

                                    id="unidade"

                                    name="unidade"

                                    value="{{ old('unidade') }}"

                                    placeholder="Nome da Unidade">

                                @error('unidade')

                                    <small class="text-danger">{{ $message }}</small>

                                @enderror

                            </div>

                        </div>

                    </div>



                    <div class="row">

                        <div class="col-12">

                            <div class="form-group">

                                <label for="endereco">

                                    Endereço <span class="text-danger">*</span>

                                </label>

                                <input

                                    type="text"

                                    class="form-control @error('endereco') is-invalid @enderror"

                                    id="endereco"

                                    name="endereco"

                                    value="{{ old('endereco') }}"

                                    placeholder="Endereço completo">

                                @error('endereco')

                                    <small class="text-danger">{{ $message }}</small>

                                @enderror

                            </div>

                        </div>

                    </div>



                    <div class="row">

                        <div class="col-lg-4 col-md-6">

                            <div class="form-group">

                                <label for="cep">

                                    CEP <span class="text-danger">*</span>

                                </label>

                                <input

                                    type="text"

                                    class="form-control @error('cep') is-invalid @enderror"

                                    id="cep"

                                    name="cep"

                                    maxlength="9"

                                    value="{{ old('cep') }}"

                                    placeholder="00000-000">

                                @error('cep')

                                    <small class="text-danger">{{ $message }}</small>

                                @enderror

                            </div>

                        </div>



                        <div class="col-lg-4 col-md-6">

                            <div class="form-group">

                                <label for="telefone">

                                    Telefone <span class="text-danger">*</span>

                                </label>

                                <input

                                    type="text"

                                    class="form-control @error('telefone') is-invalid @enderror"

                                    id="telefone"

                                    name="telefone"

                                    maxlength="9"

                                    value="{{ old('telefone') }}"

                                    placeholder="0000-0000">

                                @error('telefone')

                                    <small class="text-danger">{{ $message }}</small>

                                @enderror

                            </div>

                        </div>



                        <div class="col-lg-4 col-md-12">

                            <div class="form-group">

                                <label for="email">

                                    E-mail <span class="text-danger">*</span>

                                </label>

                                <input

                                    type="email"

                                    class="form-control @error('email') is-invalid @enderror"

                                    id="email"

                                    name="email"

                                    value="{{ old('email') }}"

                                    placeholder="email@dominio.com.br">

                                <small id="erro-email" class="text-danger" style="display:none;">

                                    E-mail inválido.

                                </small>

                                @error('email')

                                    <small class="text-danger">{{ $message }}</small>

                                @enderror

                            </div>

                        </div>

                    </div>



                    <div class="row">

                        <div class="col-12">

                            <div class="form-group">

                                <label for="responsavel">

                                    Responsável <span class="text-danger">*</span>

                                </label>

                                <input

                                    type="text"

                                    class="form-control @error('responsavel') is-invalid @enderror"

                                    id="responsavel"

                                    name="responsavel"

                                    value="{{ old('responsavel') }}"

                                    placeholder="Nome do responsável">

                                <small class="form-text text-muted" style="font-size:11px; margin-top:4px; display:block;">

                                    Para o sistema de notificações o responsável deve possuir perfil de gerente no módulo Usuários.

                                </small>

                                @error('responsavel')

                                    <small class="text-danger">{{ $message }}</small>

                                @enderror

                            </div>

                        </div>

                    </div>



                    <div class="row">

                        <div class="col-lg-4 col-md-6">

                            <div class="form-group">

                                <label for="id_sts">

                                    Supervisão <span class="text-danger">*</span>

                                </label>

                                <select name="id_sts" id="id_sts" class="form-control @error('id_sts') is-invalid @enderror">

                                    <option value="0">Selecione</option>

                                    @foreach($result_supervisao as $item)

                                        <option value="{{ trim($item->id_sts) }}"

                                            {{ (string) old('id_sts') === (string) trim($item->id_sts) ? 'selected' : '' }}>

                                            {{ $item->descricao }}

                                        </option>

                                    @endforeach

                                </select>

                                @error('id_sts')

                                    <small class="text-danger">{{ $message }}</small>

                                @enderror

                            </div>

                        </div>



                        <div class="col-lg-4 col-md-6">

                            <div class="form-group">

                                <label for="coordenadoria">

                                    Coordenadoria <span class="text-danger">*</span>

                                </label>

                                <select name="coordenadoria" id="coordenadoria" class="form-control @error('coordenadoria') is-invalid @enderror">

                                    <option value="0">Selecione</option>

                                    @foreach($result_coordenadoria as $item)

                                        <option value="{{ trim($item->coordenadoria) }}"

                                            {{ (string) old('coordenadoria') === (string) trim($item->coordenadoria) ? 'selected' : '' }}>

                                            {{ $item->coordenadoria }}

                                        </option>

                                    @endforeach

                                </select>

                                @error('coordenadoria')

                                    <small class="text-danger">{{ $message }}</small>

                                @enderror

                            </div>

                        </div>



                        <div class="col-lg-4 col-md-12">

                            <div class="form-group">

                                <label for="idservico">

                                    Serviço <span class="text-danger">*</span>

                                </label>

                                <select name="idservico" id="idservico" class="form-control @error('idservico') is-invalid @enderror">

                                    <option value="0">Selecione</option>

                                    @foreach($servicos as $servico)

                                        <option value="{{ $servico->idservico }}"

                                            {{ (string) old('idservico') === (string) $servico->idservico ? 'selected' : '' }}>

                                            {{ $servico->descricao }}

                                        </option>

                                    @endforeach

                                </select>

                                @error('idservico')

                                    <small class="text-danger">{{ $message }}</small>

                                @enderror

                            </div>

                        </div>

                    </div>



                    <div class="row">

                        <div class="col-lg-4 col-md-6">

                            <div class="form-group">

                                <label for="os">OS</label>

                                <input

                                    type="text"

                                    class="form-control"

                                    id="os"

                                    name="os"

                                    value="{{ old('os', 'cejam') }}">

                            </div>

                        </div>



                        <div class="col-lg-4 col-md-6">

                            <div class="form-group">

                                <label for="cod_servico">Código do Serviço</label>

                                <input

                                    type="text"

                                    class="form-control @error('cod_servico') is-invalid @enderror"

                                    id="cod_servico"

                                    name="cod_servico"

                                    value="{{ old('cod_servico') }}"

                                    placeholder="Código do serviço">

                                @error('cod_servico')

                                    <small class="text-danger">{{ $message }}</small>

                                @enderror

                            </div>

                        </div>



                        <div class="col-lg-4 col-md-6">

                            <div class="form-group">

                                <label for="is_cta">CTA</label>

                                <div class="custom-control custom-checkbox mt-2">

                                    <input

                                        type="checkbox"

                                        class="custom-control-input"

                                        id="is_cta"

                                        name="is_cta"

                                        value="1"

                                        {{ old('is_cta') ? 'checked' : '' }}>

                                    <label class="custom-control-label" for="is_cta">É CTA</label>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>



                <div class="card-footer">

                    <div class="row">

                        <div class="col-md-6 col-12 mb-2 mb-md-0">

                            <a href="{{ route('unidades.index') }}" class="btn btn-secondary btn-block">

                                <i class="fas fa-arrow-left mr-1"></i>

                                Cancelar

                            </a>

                        </div>



                        <div class="col-md-6 col-12">

                            <button type="button" id="atualizar" class="btn btn-primary btn-block">

                                <i class="fas fa-save mr-1"></i>

                                Salvar Unidade

                            </button>

                        </div>

                    </div>

                </div>

            </form>

        </div>

    </div>

@stop



@section('css')

<style>

    .sis20-page-header {

        display: flex;

        align-items: center;

        justify-content: space-between;

        gap: 12px;

        margin-bottom: 16px;

        flex-wrap: wrap;

    }



    .sis20-page-main-title {

        margin: 0;

        font-size: 24px;

        line-height: 1.3;

        font-weight: 700;

        color: #1e293b;

        display: flex;

        align-items: center;

        gap: 10px;

    }



    .sis20-page-main-title i {

        font-size: 24px;

        color: #0d6efd;

    }



    .sis20-unit-card {

        border: 1px solid #dbe4ee;

        border-radius: 9px;

        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);

        overflow: hidden;

        background: #fff;

    }



    .sis20-unit-card .card-header {

        min-height: 52px;

        padding: 12px 16px;

        display: flex;

        align-items: center;

        background: #f8fafc;

        border-bottom: 1px solid #dbe4ee;

    }



    .sis20-unit-card .card-header .card-title {

        margin: 0;

        font-size: 15px;

        font-weight: 700;

        color: #1e293b;

        display: flex;

        align-items: center;

        gap: 8px;

    }



    .sis20-unit-card .card-body {

        padding: 16px;

        background: #fff;

    }



    .sis20-unit-card .card-footer {

        padding: 12px 16px;

        background: #f8fafc;

        border-top: 1px solid #dbe4ee;

    }



    .sis20-unit-card .form-group {

        margin-bottom: 14px;

    }



    .sis20-unit-card label {

        display: block;

        margin-bottom: 6px;

        font-size: 12px;

        font-weight: 600;

        color: #334155;

    }



    .sis20-unit-card .form-control,

    .sis20-unit-card select.form-control {

        height: 38px;

        min-height: 38px;

        font-size: 12px;

        border-radius: 6px;

        border-color: #dbe4ee;

        background-color: #fff;

        padding: 8px 12px;

        transition: all 0.2s ease;

    }



    .sis20-unit-card .form-control:focus,

    .sis20-unit-card select.form-control:focus {

        border-color: #0d6efd;

        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);

    }



    .sis20-unit-card select.form-control {

        appearance: none;

        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www\.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3E%3C/svg%3E");

        background-repeat: no-repeat;

        background-position: right 0.75rem center;

        background-size: 16px 12px;

        padding-right: 2.5rem;

    }



    .sis20-unit-card .custom-control {

        padding-left: 0;

        margin-top: 4px;

    }



    .sis20-unit-card .custom-control-label {

        margin-left: 8px;

        font-size: 12px;

        color: #334155;

        cursor: pointer;

    }



    .sis20-unit-card .btn {

        height: 38px;

        padding: 0 16px;

        font-size: 12px;

        font-weight: 600;

        border-radius: 6px;

        display: inline-flex;

        align-items: center;

        justify-content: center;

        gap: 6px;

        transition: all 0.2s ease;

    }



    .sis20-unit-card .btn-block {

        width: 100%;

    }



    .sis20-unit-card .btn-primary {

        background-color: #0d6efd;

        border-color: #0d6efd;

    }



    .sis20-unit-card .btn-secondary {

        background-color: #6c757d;

        border-color: #6c757d;

    }



    .sis20-unit-card small {

        display: block;

        font-size: 11px;

        margin-top: 4px;

    }



    .row {

        margin-left: -8px;

        margin-right: -8px;

    }



    .row > [class*='col-'] {

        padding-left: 8px;

        padding-right: 8px;

    }



    @media (max-width: 768px) {

        .sis20-page-main-title {

            font-size: 20px;

        }



        .sis20-page-main-title i {

            font-size: 18px;

        }



        .sis20-page-header {

            align-items: flex-start;

            margin-bottom: 12px;

        }



        .sis20-unit-card .card-header {

            min-height: 48px;

            padding: 10px 12px;

        }



        .sis20-unit-card .card-body {

            padding: 12px;

        }



        .sis20-unit-card .card-footer {

            padding: 10px 12px;

        }



        .sis20-unit-card .form-group {

            margin-bottom: 12px;

        }



        .sis20-unit-card .btn {

            height: 36px;

            font-size: 11px;

        }



        .row {

            margin-left: -6px;

            margin-right: -6px;

        }



        .row > [class*='col-'] {

            padding-left: 6px;

            padding-right: 6px;

        }

    }



    @media (max-width: 576px) {

        .sis20-page-main-title {

            font-size: 18px;

        }



        .sis20-unit-card .card-footer {

            padding: 10px;

        }



        .sis20-unit-card .form-group {

            margin-bottom: 10px;

        }



        .sis20-unit-card label {

            font-size: 11.5px;

        }

    }

</style>

@stop



@section('js')

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootbox.js/4.4.0/bootbox.min.js"></script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>



<script>

$(function () {

    $('#cnes').on('input', function () {

        this.value = this.value.replace(/\D/g, '');



        if (this.value.length === 7) {

            $('#erro-cnes').hide();

        } else {

            $('#erro-cnes').show();

        }

    });



    $('#centro_custo').on('input', function () {

        this.value = this.value.replace(/\D/g, '');



        if (this.value.length >= 6) {

            $('#erro-centro_custo').hide();

        } else {

            $('#erro-centro_custo').show();

        }

    });



    $('#cep').on('input', function () {
        let v = $(this).val().replace(/\D/g, '').substring(0, 8);

        if (v.length > 5) {
            v = v.substring(0, 5) + '-' + v.substring(5);
        }

        $(this).val(v);
    });

    $('#telefone').on('input', function () {
        let v = $(this).val().replace(/\D/g, '').substring(0, 8);

        if (v.length > 4) {
            v = v.substring(0, 4) + '-' + v.substring(4);
        }

        $(this).val(v);
    });



    $('#email').on('keyup blur', function () {

        let email = $(this).val();

        let regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;



        if (regex.test(email)) {

            $('#erro-email').hide();

        } else {

            $('#erro-email').show();

        }

    });



    $('#atualizar').click(function () {

        let erro = '';



        if ($('#cnes').val().length !== 7) {

            erro += '- CNES inválido.<br>';

        }



        if ($('#centro_custo').val().trim() !== '' && $('#centro_custo').val().length < 6) {

            erro += '- Centro de Custo inválido.<br>';

        }



        if ($('#unidade').val().trim() === '') {

            erro += '- Informe a Unidade.<br>';

        }



        if ($('#email').val().trim() === '') {

            erro += '- Informe o E-mail.<br>';

        }



        let regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (!regex.test($('#email').val())) {

            erro += '- E-mail inválido.<br>';

        }



        if ($('#responsavel').val().trim() === '') {

            erro += '- Informe o Responsável.<br>';

        }



        if ($('#id_sts').val() === '0') {

            erro += '- Selecione a Supervisão.<br>';

        }



        if ($('#coordenadoria').val() === '0') {

            erro += '- Selecione a Coordenadoria.<br>';

        }



        if ($('#idservico').val() === '0') {

            erro += '- Selecione o Serviço.<br>';

        }



        if ($('#cep').val().replace(/\D/g, '').length !== 8) {
            erro += '- CEP inválido. Informe 8 dígitos.<br>';
        }

        if ($('#telefone').val().replace(/\D/g, '').length !== 8) {
            erro += '- Telefone inválido. Informe 8 dígitos.<br>';
        }

        if (erro !== '') {

            Swal.fire({

                icon: 'error',

                title: 'Campos obrigatórios',

                html: erro,

                confirmButtonColor: '#0d6efd'

            });

            return;

        }



        Swal.fire({

            icon: 'question',

            title: 'Confirmar cadastro?',

            text: 'Deseja salvar esta unidade?',

            showCancelButton: true,

            confirmButtonColor: '#0d6efd',

            cancelButtonColor: '#6c757d',

            confirmButtonText: 'Salvar',

            cancelButtonText: 'Cancelar'

        }).then((result) => {

            if (result.isConfirmed) {

                $('#cep').val($('#cep').val().replace(/\D/g, ''));
                $('#telefone').val($('#telefone').val().replace(/\D/g, ''));
                $('#form_gravar').submit();

            }

        });

    });

});

</script>

@stop