@extends('adminlte::page')

@section('title', 'Cadastrar Colaborador')

@section('content_header')
<div class="colab-page-header">
    <div class="colab-header-main">
        <div class="colab-header-icon"><i class="fas fa-user-plus"></i></div>
        <div>
            <h1>Cadastrar Colaborador</h1>
            <p>Preencha as informações para cadastrar um novo colaborador no sistema.</p>
        </div>
    </div>
    <a href="{{ route('buscacolaboradores') }}" class="btn btn-outline-primary colab-back-top">
        <i class="fas fa-arrow-left"></i> Voltar para a lista
    </a>
</div>
@stop

@section('content')
<form action="{{ route('colaboradores.store') }}" method="POST" class="colab-form">
    @csrf

    <section class="colab-section">
        <div class="colab-section-head">
            <div class="colab-number">01</div>
            <div>
                <h2>Dados Pessoais</h2>
                <span>Informações básicas do colaborador</span>
            </div>
        </div>

        <div class="row colab-fields">
            <div class="col-lg-5 col-md-6">
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Nome <span class="text-danger">*</span></label>
                    <input type="text" name="nome" class="form-control" value="{{ old('nome') }}" placeholder="Digite o nome completo" required>
                </div>
            </div>

            <div class="col-lg-2 col-md-6">
                <div class="form-group">
                    <label><i class="fas fa-id-card"></i> CPF <span class="text-danger">*</span></label>
                    <input type="text" name="cpf" id="cpf" class="form-control" value="{{ old('cpf') }}" maxlength="11" inputmode="numeric" autocomplete="off" placeholder="Somente números" required>
                    @error('cpf') <span class="text-danger field-error">{{ $message }}</span> @enderror
                    <span id="cpfErro" class="text-danger field-error" style="display:none;">CPF inválido.</span>
                </div>
            </div>

            <div class="col-lg-2 col-md-6">
                <div class="form-group">
                    <label><i class="fas fa-toggle-on"></i> Status</label>
                    <select name="ativo" class="form-control">
                        <option value="1" {{ old('ativo',1) == 1 ? 'selected' : '' }}>Ativo</option>
                        <option value="0" {{ old('ativo') === '0' ? 'selected' : '' }}>Inativo</option>
                    </select>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="form-group">
                    <label><i class="fas fa-id-badge"></i> Cartão SUS</label>
                    <input type="text" name="cartao_sus" class="form-control" value="{{ old('cartao_sus') }}" placeholder="Número do Cartão SUS">
                </div>
            </div>
        </div>
    </section>

    <section class="colab-section">
        <div class="colab-section-head">
            <div class="colab-number">02</div>
            <div>
                <h2>Informações Profissionais</h2>
                <span>Cargo, função e unidade de lotação</span>
            </div>
        </div>

        <div class="row colab-fields">
            <div class="col-lg-4 col-md-6">
                <div class="form-group">
                    <label><i class="fas fa-briefcase"></i> Cargo (CBO) <span class="text-danger">*</span></label>
                    <select name="codigo" id="codigo" class="form-control select2" style="width:100%" required>
                        <option value="">Selecione o CBO</option>
                        @foreach($cbos as $cbo)
                            <option value="{{ $cbo->codigo }}" {{ old('codigo') == $cbo->codigo ? 'selected' : '' }}>
                                {{ $cbo->codigo }} - {{ $cbo->descricao }}
                            </option>
                        @endforeach
                    </select>
                    @error('codigo') <span class="text-danger field-error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="form-group">
                    <label><i class="fas fa-cogs"></i> Função</label>
                    <select name="id_funcao" id="id_funcao" class="form-control select2" style="width:100%">
                        <option value="">Selecione a Função</option>
                        @foreach($funcoes as $funcao)
                            <option value="{{ $funcao->id_funcao }}" {{ old('id_funcao') == $funcao->id_funcao ? 'selected' : '' }}>
                                {{ $funcao->descricao }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_funcao') <span class="text-danger field-error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="form-group">
                    <label><i class="fas fa-building"></i> Unidade de Lotação <span class="text-danger">*</span></label>
                    <select name="id_unidade_exercicio" id="id_unidade_exercicio" class="form-control select2" style="width:100%" required>
                        <option value="">Selecione a Unidade</option>
                        @foreach($unidades as $unidade)
                            <option value="{{ $unidade->idunidade }}" {{ old('id_unidade_exercicio') == $unidade->idunidade ? 'selected' : '' }}>
                                {{ $unidade->unidade }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_unidade_exercicio') <span class="text-danger field-error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="form-group">
                    <label><i class="fas fa-certificate"></i> Número do Conselho</label>
                    <input type="text" name="nr_conselho" class="form-control" value="{{ old('nr_conselho') }}" placeholder="Número do conselho">
                </div>
            </div>
        </div>
    </section>

    <section class="colab-section">
        <div class="colab-section-head">
            <div class="colab-number">03</div>
            <div>
                <h2>Outras Informações</h2>
                <span>Contato, nascimento e endereço do colaborador</span>
            </div>
        </div>

        <div class="row colab-fields">
            <div class="col-lg-3 col-md-6">
                <div class="form-group">
                    <label><i class="fas fa-calendar-alt"></i> Data de Nascimento <span class="text-danger">*</span></label>
                    <input type="date" name="datanasc" id="datanasc" class="form-control" value="{{ old('datanasc') }}" max="{{ date('Y-m-d') }}" required>
                    @error('datanasc') <span class="text-danger field-error">{{ $message }}</span> @enderror
                    <span id="datanascErro" class="text-danger field-error" style="display:none;"></span>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="form-group">
                    <label><i class="fas fa-phone"></i> Telefone</label>
                    <input type="text" name="telefone" class="form-control" value="{{ old('telefone') }}" placeholder="Telefone">
                </div>
            </div>

            <div class="col-lg-2 col-md-6">
                <div class="form-group">
                    <label><i class="fas fa-map-marker-alt"></i> CEP</label>
                    <input type="text" name="cep" class="form-control" value="{{ old('cep') }}" placeholder="CEP">
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="form-group">
                    <label><i class="fas fa-road"></i> Endereço</label>
                    <input type="text" name="endereco" class="form-control" value="{{ old('endereco') }}" placeholder="Endereço">
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="form-group">
                    <label><i class="fas fa-map"></i> Bairro</label>
                    <input type="text" name="bairro" class="form-control" value="{{ old('bairro') }}" placeholder="Bairro">
                </div>
            </div>
        </div>
    </section>

    <div class="colab-actions">
        <a href="{{ route('buscacolaboradores') }}" class="btn btn-light colab-cancel">
            <i class="fas fa-times"></i> Cancelar
        </a>
        <button type="submit" class="btn btn-primary colab-save">
            <i class="fas fa-save"></i> Cadastrar Colaborador
        </button>
    </div>
</form>
@stop

@section('plugins.Select2', true)



@section('js')


<script>

$(document).ready(function(){


    $('.select2').select2({

        theme: 'bootstrap4',

        width: '100%',

        placeholder: 'Digite para pesquisar',

        allowClear: true

    });


    // ==========================================================
    // CPF
    // Somente números, máximo 11 dígitos
    // ==========================================================

    $('#cpf').on('input', function(){

        let cpf = $(this).val();

        cpf = cpf.replace(/\D/g, '');

        cpf = cpf.substring(0, 11);

        $(this).val(cpf);

        $('#cpfErro').hide();

    });


    // ==========================================================
    // VALIDAÇÃO DO CPF
    // ==========================================================

    function validarCPF(cpf)
    {
        cpf = cpf.replace(/\D/g, '');

        // Deve possuir exatamente 11 números
        if (cpf.length !== 11) {
            return false;
        }

        // Não permite números repetidos
        if (/^(\d)\1{10}$/.test(cpf)) {
            return false;
        }


        // Primeiro dígito verificador
        let soma = 0;

        for (let i = 0; i < 9; i++) {

            soma += parseInt(cpf.charAt(i)) * (10 - i);

        }

        let resto = soma % 11;

        let digito1 = resto < 2 ? 0 : 11 - resto;


        if (digito1 !== parseInt(cpf.charAt(9))) {
            return false;
        }


        // Segundo dígito verificador
        soma = 0;

        for (let i = 0; i < 10; i++) {

            soma += parseInt(cpf.charAt(i)) * (11 - i);

        }

        resto = soma % 11;

        let digito2 = resto < 2 ? 0 : 11 - resto;


        if (digito2 !== parseInt(cpf.charAt(10))) {
            return false;
        }


        return true;

    }


    // ==========================================================
    // VALIDA DATA DE NASCIMENTO
    // ==========================================================

    $('#datanasc').on('change', function(){

        let dataNascimento = $(this).val();

        let hoje = new Date();
        hoje.setHours(0, 0, 0, 0);

        let dataInformada = new Date(dataNascimento + 'T00:00:00');


        if (dataNascimento !== '' && dataInformada > hoje) {

            $('#datanascErro')
                .text('A data de nascimento não pode ser maior que a data atual.')
                .show();

            $(this).val('');

            return;

        }

        $('#datanascErro').hide();

    });


    // ==========================================================
    // VALIDA CAMPOS ANTES DO ENVIO
    // ==========================================================

    $('form[action="{{ route('colaboradores.store') }}"]').on('submit', function(e){

        let cpf = $('#cpf').val().trim();

        let nome = $('input[name="nome"]').val().trim();

        let dataNascimento = $('#datanasc').val();


        // ------------------------------------------------------
        // NOME
        // ------------------------------------------------------

        if (nome === '') {

            e.preventDefault();

            $('input[name="nome"]').focus();

            return false;

        }


        // ------------------------------------------------------
        // CPF
        // ------------------------------------------------------

        if (cpf === '') {

            e.preventDefault();

            $('#cpfErro')
                .text('O CPF é obrigatório.')
                .show();

            $('#cpf').focus();

            return false;

        }


        if (!/^\d{11}$/.test(cpf)) {

            e.preventDefault();

            $('#cpfErro')
                .text('CPF deve conter exatamente 11 números, sem pontos ou traços.')
                .show();

            $('#cpf').focus();

            return false;

        }


        if (!validarCPF(cpf)) {

            e.preventDefault();

            $('#cpfErro')
                .text('CPF inválido. Verifique os números informados.')
                .show();

            $('#cpf').focus();

            return false;

        }


        // ------------------------------------------------------
        // DATA DE NASCIMENTO
        // ------------------------------------------------------

        if (dataNascimento === '') {

            e.preventDefault();

            $('#datanascErro')
                .text('A data de nascimento é obrigatória.')
                .show();

            $('#datanasc').focus();

            return false;

        }


        let hoje = new Date();

        hoje.setHours(0, 0, 0, 0);

        let dataInformada = new Date(dataNascimento + 'T00:00:00');


        if (dataInformada > hoje) {

            e.preventDefault();

            $('#datanascErro')
                .text('A data de nascimento não pode ser maior que a data atual.')
                .show();

            $('#datanasc').focus();

            return false;

        }


        return true;

    });


});

</script>



<style>
    .content-wrapper { background: #f4f8fd; }

    .colab-page-header {
        background: linear-gradient(135deg, #ffffff 0%, #f8fbff 100%);
        border: 1px solid #dce8f7;
        border-radius: 14px;
        padding: 14px 18px;
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        box-shadow: 0 3px 12px rgba(15, 71, 125, .06);
    }

    .colab-header-main { display:flex; align-items:center; min-width:0; }
    .colab-header-icon {
        width:52px; height:52px; border-radius:14px;
        background: linear-gradient(135deg,#087ff5,#19a7ff);
        color:#fff; display:flex; align-items:center; justify-content:center;
        font-size:24px; margin-right:14px; box-shadow:0 6px 14px rgba(0,123,255,.18);
        flex:0 0 auto;
    }
    .colab-page-header h1 { margin:0; color:#122b63; font-size:24px; font-weight:700; line-height:1.1; }
    .colab-page-header p { margin:4px 0 0; color:#6d7d95; font-size:12px; }
    .colab-back-top { border-radius:10px; font-weight:600; padding:9px 14px; white-space:nowrap; }

    .colab-section {
        background:#fff; border:1px solid #dce8f7; border-radius:14px;
        margin-bottom:14px; padding:16px 18px 4px;
        box-shadow:0 3px 12px rgba(15,71,125,.05);
    }
    .colab-section-head { display:flex; align-items:center; gap:12px; margin-bottom:15px; }
    .colab-number {
        width:42px; height:42px; border-radius:50%; background:#1687f7; color:#fff;
        display:flex; align-items:center; justify-content:center; font-weight:700; font-size:15px; flex:0 0 auto;
    }
    .colab-section-head h2 { margin:0; color:#122b63; font-size:19px; font-weight:700; }
    .colab-section-head span { color:#71819a; font-size:12px; }
    .colab-fields { margin-left:-7px; margin-right:-7px; }
    .colab-fields > [class*="col-"] { padding-left:7px; padding-right:7px; }
    .form-group { margin-bottom:13px; }
    .form-group label { color:#152b59; font-weight:600; font-size:12px; margin-bottom:6px; display:block; }
    .form-group label i { width:18px; margin-right:4px; color:#167df0; }
    .form-control {
        height:39px; border:1px solid #cbd9eb; border-radius:8px; font-size:13px;
        color:#23385d; background:#fff; box-shadow:none; transition:.15s ease;
    }
    .form-control:focus { border-color:#2493ff; box-shadow:0 0 0 3px rgba(36,147,255,.10); }
    .form-control::placeholder { color:#9aaac0; }
    .field-error { font-size:11px; display:block; margin-top:4px; }

    .select2-container--bootstrap4 .select2-selection--single {
        height:39px !important; border:1px solid #cbd9eb !important; border-radius:8px !important;
        background:#fff !important;
    }
    .select2-container--bootstrap4 .select2-selection--single .select2-selection__rendered {
        color:#23385d !important; line-height:37px !important; font-size:13px;
    }
    .select2-container--bootstrap4 .select2-selection--single .select2-selection__arrow { height:37px !important; }
    .select2-container--bootstrap4 .select2-results__option { font-size:13px; }
    .select2-container--bootstrap4 .select2-results__option--highlighted[aria-selected] { background:#1687f7 !important; color:#fff !important; }
    .select2-container--bootstrap4 .select2-results__option[aria-selected="true"] { background:#eaf3ff !important; color:#16366d !important; }

    .colab-actions {
        background:#fff; border:1px solid #dce8f7; border-radius:14px; padding:12px 14px;
        display:flex; justify-content:space-between; align-items:center; gap:10px;
        box-shadow:0 3px 12px rgba(15,71,125,.05); margin-bottom:8px;
    }
    .colab-actions .btn { border-radius:9px; padding:9px 16px; font-weight:600; font-size:13px; }
    .colab-cancel { border:1px solid #d2ddeb; color:#243b64; background:#eef3f9; }
    .colab-save { min-width:210px; background:#1687f7; border-color:#1687f7; box-shadow:0 5px 12px rgba(22,135,247,.18); }

    @media (max-width: 767.98px) {
        .colab-page-header { align-items:flex-start; flex-direction:column; padding:13px; }
        .colab-back-top { width:100%; text-align:center; }
        .colab-page-header h1 { font-size:20px; }
        .colab-section { padding:14px 12px 3px; }
        .colab-section-head h2 { font-size:17px; }
        .colab-number { width:38px; height:38px; font-size:13px; }
        .colab-actions { flex-direction:column-reverse; align-items:stretch; }
        .colab-actions .btn, .colab-save { width:100%; }
    }
</style>


@stop
