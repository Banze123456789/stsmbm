@extends('adminlte::page')



@section('title', 'Adicionar Usuário aos Protocolos')



@section('content_header')

<div class="sis20-page-header">

    <div>

        <div class="sis20-page-title">

            <i class="fas fa-user-plus text-primary"></i>

            <h1>Protocolos</h1>

        </div>

        <div class="sis20-page-subtitle">Adicionar usuário aos Protocolos</div>

    </div>

</div>

@stop



@section('content')

@if($errors->any())

    <div class="alert alert-danger alert-dismissible fade show">

        <button type="button" class="close" data-dismiss="alert">

            <span>&times;</span>

        </button>

        <i class="fas fa-exclamation-circle mr-1"></i>

        <strong>Verifique os dados informados.</strong>

        <ul class="mb-0 mt-2">

            @foreach($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>

@endif



<div class="row">

    <div class="col-md-8 col-lg-7">

        <div class="card card-primary card-outline sis20-form-card">

            <div class="card-header">

                <h3 class="card-title">

                    <i class="fas fa-user-shield mr-2"></i>

                    Dados do usuário

                </h3>

            </div>



            <form action="{{ route('protocolos-usuarios.store') }}" method="POST">

                @csrf



                <div class="card-body">



                    <div class="form-group">

                        <label for="usuarios_id">

                            Usuário <span class="text-danger">*</span>

                        </label>



                        <select

                            name="usuarios_id"

                            id="usuarios_id"

                            class="form-control @error('usuarios_id') is-invalid @enderror"

                            required

                            style="width: 100%;"

                        >

                            <option value="">Digite o nome, unidade ou CPF...</option>



                            @foreach($usuarios as $usuario)

                                @php

                                    $nome = $usuario->nome ?? '';

                                    $unidade = $usuario->unidade_nome ?? 'Unidade não definida';

                                    $cpf = $usuario->colaborador->cpf ?? '';

                                @endphp



                                <option

                                    value="{{ $usuario->id }}"

                                    {{ old('usuarios_id') == $usuario->id ? 'selected' : '' }}

                                >

                                    {{ $nome }} | {{ $unidade }}



                                    @if($cpf)

                                        | CPF: {{ $cpf }}

                                    @endif

                                </option>

                            @endforeach

                        </select>



                        @error('usuarios_id')

                            <span class="invalid-feedback">{{ $message }}</span>

                        @enderror



                        <small class="form-text text-muted">

                            <i class="fas fa-search mr-1"></i>

                            Digite o nome, unidade ou CPF para localizar o usuário.

                        </small>

                    </div>



                    <div class="form-group">

                        <label for="ativo">

                            Status <span class="text-danger">*</span>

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

                            <span class="invalid-feedback">{{ $message }}</span>

                        @enderror



                        <small class="form-text text-muted">

                            <i class="fas fa-info-circle mr-1"></i>

                            Usuários ativos terão acesso à

                            <strong>Central de Protocolos</strong>.

                        </small>

                    </div>



                    {{-- =====================================================

                         ACESSOS DOS PROTOCOLOS

                    ====================================================== --}}

                    <div class="protocolos-acesso-section">



                        <div class="protocolos-acesso-header">

                            <div>

                                <h4>

                                    <i class="fas fa-key mr-1"></i>

                                    Acessos aos Protocolos

                                </h4>



                                <p>

                                    Selecione um ou mais acessos para cada protocolo.

                                </p>

                            </div>

                        </div>



                        {{-- =================================================

                             PRÓSTATA

                        ================================================== --}}

                        <div class="protocolo-acesso-card prostata">



                            <div class="protocolo-acesso-title">



                                <div class="protocolo-acesso-icon">

                                    <i class="fas fa-male"></i>

                                </div>



                                <div>

                                    <strong>Próstata</strong>

                                    <small>

                                        Selecione os acessos permitidos

                                    </small>

                                </div>



                            </div>



                            <div class="protocolo-acesso-options">



                                {{-- REGULAÇÃO --}}

                                <label class="protocolo-access-option">



                                    <input

                                        type="checkbox"

                                        name="prostata_acessos[]"

                                        value="regulacao"

                                        {{ in_array('regulacao', old('prostata_acessos', [])) ? 'checked' : '' }}

                                    >



                                    <span class="protocolo-option-content">



                                        <span class="protocolo-option-icon regulacao">

                                            <i class="fas fa-search"></i>

                                        </span>



                                        <span class="protocolo-option-text">

                                            <strong>Regulação</strong>

                                            <small>

                                                Acesso à fila e telas de regulação.

                                            </small>

                                        </span>



                                        <span class="protocolo-option-check">

                                            <i class="fas fa-check"></i>

                                        </span>



                                    </span>



                                </label>



                                {{-- ACOMPANHAMENTO --}}

                                <label class="protocolo-access-option">



                                    <input

                                        type="checkbox"

                                        name="prostata_acessos[]"

                                        value="acompanhamento"

                                        {{ in_array('acompanhamento', old('prostata_acessos', [])) ? 'checked' : '' }}

                                    >



                                    <span class="protocolo-option-content">



                                        <span class="protocolo-option-icon acompanhamento">

                                            <i class="fas fa-user-md"></i>

                                        </span>



                                        <span class="protocolo-option-text">

                                            <strong>Acompanhamento</strong>

                                            <small>

                                                Acesso ao acompanhamento dos pacientes.

                                            </small>

                                        </span>



                                        <span class="protocolo-option-check">

                                            <i class="fas fa-check"></i>

                                        </span>



                                    </span>



                                </label>



                                {{-- PESQUISA DE PACIENTES --}}
                                <label class="protocolo-access-option">

                                    <input
                                        type="checkbox"
                                        name="prostata_acessos[]"
                                        value="pesquisa"
                                        {{ in_array('pesquisa', old('prostata_acessos', [])) ? 'checked' : '' }}
                                    >

                                    <span class="protocolo-option-content">

                                        <span class="protocolo-option-icon regulacao">
                                            <i class="fas fa-search-plus"></i>
                                        </span>

                                        <span class="protocolo-option-text">
                                            <strong>Pesquisa</strong>
                                            <small>
                                                Permite pesquisar pacientes do Protocolo de Próstata.
                                            </small>
                                        </span>

                                        <span class="protocolo-option-check">
                                            <i class="fas fa-check"></i>
                                        </span>

                                    </span>

                                </label>

                                {{-- RELATÓRIOS --}}

                                <label class="protocolo-access-option">



                                    <input

                                        type="checkbox"

                                        name="prostata_acessos[]"

                                        value="relatorios"

                                        {{ in_array('relatorios', old('prostata_acessos', [])) ? 'checked' : '' }}

                                    >



                                    <span class="protocolo-option-content">



                                        <span class="protocolo-option-icon relatorios">

                                            <i class="fas fa-chart-bar"></i>

                                        </span>



                                        <span class="protocolo-option-text">

                                            <strong>Relatórios</strong>

                                            <small>

                                                Acesso aos relatórios do protocolo.

                                            </small>

                                        </span>



                                        <span class="protocolo-option-check">

                                            <i class="fas fa-check"></i>

                                        </span>



                                    </span>



                                </label>



                            </div>

                        </div>



                        {{-- =================================================

                             MAMA

                        ================================================== --}}

                        <div class="protocolo-acesso-card mama">



                            <div class="protocolo-acesso-title">



                                <div class="protocolo-acesso-icon">

                                    <i class="fas fa-venus"></i>

                                </div>



                                <div>

                                    <strong>Mama</strong>

                                    <small>

                                        Selecione os acessos permitidos

                                    </small>

                                </div>



                            </div>



                            <div class="protocolo-acesso-options">



                                {{-- REGULAÇÃO --}}

                                <label class="protocolo-access-option">



                                    <input

                                        type="checkbox"

                                        name="mama_acessos[]"

                                        value="regulacao"

                                        {{ in_array('regulacao', old('mama_acessos', [])) ? 'checked' : '' }}

                                    >



                                    <span class="protocolo-option-content">



                                        <span class="protocolo-option-icon regulacao">

                                            <i class="fas fa-search"></i>

                                        </span>



                                        <span class="protocolo-option-text">

                                            <strong>Regulação</strong>

                                            <small>

                                                Acesso à fila e telas de regulação.

                                            </small>

                                        </span>



                                        <span class="protocolo-option-check">

                                            <i class="fas fa-check"></i>

                                        </span>



                                    </span>



                                </label>



                                {{-- ACOMPANHAMENTO --}}

                                <label class="protocolo-access-option">



                                    <input

                                        type="checkbox"

                                        name="mama_acessos[]"

                                        value="acompanhamento"

                                        {{ in_array('acompanhamento', old('mama_acessos', [])) ? 'checked' : '' }}

                                    >



                                    <span class="protocolo-option-content">



                                        <span class="protocolo-option-icon acompanhamento">

                                            <i class="fas fa-user-md"></i>

                                        </span>



                                        <span class="protocolo-option-text">

                                            <strong>Acompanhamento</strong>

                                            <small>

                                                Acesso ao acompanhamento dos pacientes.

                                            </small>

                                        </span>



                                        <span class="protocolo-option-check">

                                            <i class="fas fa-check"></i>

                                        </span>



                                    </span>



                                </label>



                                                        {{-- ASSISTENTE SOCIAL --}}
                        <label class="protocolo-access-option">

                            <input
                                type="checkbox"
                                name="mama_acessos[]"
                                value="assistente-social"
                                {{ in_array('assistente-social', old('mama_acessos', [])) ? 'checked' : '' }}
                            >

                            <span class="protocolo-option-content">

                                <span class="protocolo-option-icon assistente-social">
                                    <i class="fas fa-hands-helping"></i>
                                </span>

                                <span class="protocolo-option-text">
                                    <strong>Assistente Social</strong>
                                    <small>
                                        Acesso à fila e atendimento da Assistente Social.
                                    </small>
                                </span>

                                <span class="protocolo-option-check">
                                    <i class="fas fa-check"></i>
                                </span>

                            </span>

                        </label>


{{-- RELATÓRIOS --}}

                                <label class="protocolo-access-option">



                                    <input

                                        type="checkbox"

                                        name="mama_acessos[]"

                                        value="relatorios"

                                        {{ in_array('relatorios', old('mama_acessos', [])) ? 'checked' : '' }}

                                    >



                                    <span class="protocolo-option-content">



                                        <span class="protocolo-option-icon relatorios">

                                            <i class="fas fa-chart-bar"></i>

                                        </span>



                                        <span class="protocolo-option-text">

                                            <strong>Relatórios</strong>

                                            <small>

                                                Acesso aos relatórios do protocolo.

                                            </small>

                                        </span>



                                        <span class="protocolo-option-check">

                                            <i class="fas fa-check"></i>

                                        </span>



                                    </span>



                                </label>



                            </div>

                        </div>



                        {{-- =================================================
                             TIREOIDE
                        ================================================== --}}
                        <div class="protocolo-acesso-card tireoide">
                            <div class="protocolo-acesso-title">
                                <div class="protocolo-acesso-icon">
                                    <i class="fas fa-notes-medical"></i>
                                </div>
                                <div>
                                    <strong>Tireoide</strong>
                                    <small>Selecione os acessos permitidos</small>
                                </div>
                            </div>

                            <div class="protocolo-acesso-options">
                                @php
                                    $tireoideOpcoes = [
                                        'regulacao' => ['Regulação', 'fas fa-search', 'Acesso à fila e telas de regulação.'],
                                        'acompanhamento' => ['Acompanhamento', 'fas fa-user-md', 'Acesso ao acompanhamento dos pacientes.'],
                                        'pesquisa' => ['Pesquisa', 'fas fa-search-plus', 'Permite pesquisar pacientes do Protocolo de Tireoide.'],
                                        'relatorios' => ['Relatórios', 'fas fa-chart-bar', 'Acesso aos relatórios do protocolo.'],
                                    ];
                                @endphp
                                @foreach($tireoideOpcoes as $valor => $opcao)
                                    <label class="protocolo-access-option">
                                        <input
                                            type="checkbox"
                                            name="tireoide_acessos[]"
                                            value="{{ $valor }}"
                                            {{ in_array($valor, old('tireoide_acessos', []), true) ? 'checked' : '' }}
                                        >
                                        <span class="protocolo-option-content">
                                            <span class="protocolo-option-icon acompanhamento">
                                                <i class="{{ $opcao[1] }}"></i>
                                            </span>
                                            <span class="protocolo-option-text">
                                                <strong>{{ $opcao[0] }}</strong>
                                                <small>{{ $opcao[2] }}</small>
                                            </span>
                                            <span class="protocolo-option-check"><i class="fas fa-check"></i></span>
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="protocolos-acesso-help">

                            <i class="fas fa-info-circle"></i>



                            <span>

                                Você pode selecionar mais de um acesso no mesmo protocolo.

                            </span>

                        </div>



                    </div>

                </div>



                <div class="card-footer">



                    <button

                        type="submit"

                        class="btn btn-success"

                    >

                        <i class="fas fa-save mr-1"></i>

                        Salvar

                    </button>



                    <a

                        href="{{ route('protocolos-usuarios.index') }}"

                        class="btn btn-secondary"

                    >

                        <i class="fas fa-arrow-left mr-1"></i>

                        Voltar

                    </a>



                </div>

            </form>

        </div>

    </div>



    {{-- =========================================================

         CONTROLE DE ACESSO

    ========================================================== --}}

    <div class="col-md-4 col-lg-5">



        <div class="card card-info card-outline sis20-form-card">



            <div class="card-header">



                <h3 class="card-title">

                    <i class="fas fa-info-circle mr-2"></i>

                    Controle de acesso

                </h3>



            </div>



            <div class="card-body">



                <p class="sis20-access-intro">

                    Esta tela permite definir quais usuários

                    possuem acesso à <strong>Central de Protocolos</strong>.

                </p>



                <div class="sis20-access-box">



                    <h5>

                        <i class="fas fa-user-check mr-1"></i>

                        Ativo

                    </h5>



                    <p class="mb-0">

                        O usuário terá acesso à

                        <strong>Central de Protocolos</strong>.

                    </p>



                </div>



                <div class="sis20-access-box inativo">



                    <h5>

                        <i class="fas fa-user-slash mr-1"></i>

                        Inativo

                    </h5>



                    <p class="mb-0">

                        O usuário continuará cadastrado,

                        mas não terá acesso à Central de Protocolos.

                    </p>



                </div>



                <hr>



                <div class="text-muted sis20-access-note">



                    <i class="fas fa-shield-alt mr-1"></i>



                    O controle de acesso é aplicado à tela

                    <strong>Central de Protocolos</strong>.



                </div>



            </div>

        </div>

    </div>

</div>

@stop



@section('css')

<style>



.sis20-page-header{

    display:flex;

    align-items:center;

    justify-content:space-between;

    margin-bottom:12px;

}



.sis20-page-title{

    display:flex;

    align-items:center;

    gap:9px;

}



.sis20-page-title h1{

    margin:0;

    font-size:22px;

    line-height:1.15;

    font-weight:700;

    color:#172033;

}



.sis20-page-title i{

    font-size:21px;

}



.sis20-page-subtitle{

    margin:2px 0 0 30px;

    font-size:10px;

    color:#718096;

}



.sis20-form-card{

    border:1px solid #dfe7f1;

    border-top:2px solid #007bff;

    border-radius:9px;

    box-shadow:0 2px 8px rgba(15,45,80,.06);

    overflow:hidden;

}



.sis20-form-card.card-info{

    border-top-color:#17a2b8;

}



.sis20-form-card .card-header{

    min-height:48px;

    padding:9px 12px;

    display:flex;

    align-items:center;

    background:#fff;

}



.sis20-form-card .card-title{

    margin:0;

    font-size:13px;

    font-weight:700;

    color:#172033;

}



.sis20-form-card .card-body{

    padding:14px 16px;

}



.sis20-form-card .card-footer{

    padding:9px 12px;

    background:#f8fafc;

    border-top:1px solid #e5eaf0;

    display:flex;

    align-items:center;

    justify-content:center;

    gap:4px;

}



.sis20-form-card label{

    margin-bottom:5px;

    font-size:11px;

    font-weight:700;

    color:#24324a;

}



.sis20-form-card .form-group{

    margin-bottom:14px;

}



.sis20-form-card .form-control{

    height:35px;

    min-height:35px;

    font-size:11px;

    border-radius:5px;

}



.sis20-form-card .select2-container--bootstrap4 .select2-selection{

    min-height:35px;

    height:35px;

    font-size:11px;

    border-radius:5px;

}



.sis20-form-card .select2-container--bootstrap4 .select2-selection--single .select2-selection__rendered{

    line-height:33px;

    font-size:11px;

}



.sis20-form-card .select2-container--bootstrap4 .select2-selection--single .select2-selection__arrow{

    height:33px;

}



.sis20-form-card .form-text{

    font-size:9.5px;

    margin-top:5px;

}



.sis20-form-card .card-footer .btn{

    height:34px;

    padding:0 12px;

    font-size:11px;

    border-radius:5px;

    display:inline-flex;

    align-items:center;

    justify-content:center;

}



.sis20-access-intro{

    margin-bottom:12px;

    font-size:11px;

    line-height:1.55;

}



.sis20-access-box{

    padding:11px 12px;

    margin-bottom:10px;

    background:#fff;

    border:1px solid #e1e7ee;

    border-left:4px solid #28a745;

    border-radius:6px;

    box-shadow:0 1px 3px rgba(15,45,80,.05);

}



.sis20-access-box.inativo{

    border-left-color:#adb5bd;

}



.sis20-access-box h5{

    margin:0 0 5px;

    font-size:12px;

    font-weight:700;

}



.sis20-access-box p{

    margin:0;

    font-size:10.5px;

    line-height:1.45;

}



.sis20-access-note{

    padding-top:9px;

    border-top:1px solid #e5eaf0;

    font-size:10px;

    line-height:1.45;

}



.sis20-form-card hr{

    margin:12px 0;

}





/* =========================================================

   ACESSOS DOS PROTOCOLOS

========================================================= */



.protocolos-acesso-section{

    margin-top:18px;

    padding-top:14px;

    border-top:1px solid #e5eaf0;

}



.protocolos-acesso-header{

    margin-bottom:11px;

}



.protocolos-acesso-header h4{

    margin:0 0 3px;

    font-size:13px;

    font-weight:700;

    color:#24324a;

}



.protocolos-acesso-header h4 i{

    color:#007bff;

}



.protocolos-acesso-header p{

    margin:0;

    font-size:10px;

    color:#718096;

}



.protocolo-acesso-card{

    margin-bottom:10px;

    padding:11px 12px;

    border:1px solid #dfe5ec;

    border-radius:7px;

    background:#fbfcfe;

}



.protocolo-acesso-card.prostata{

    border-left:3px solid #007bff;

}



.protocolo-acesso-card.mama{

    border-left:3px solid #e83e8c;

}

.protocolo-acesso-card.tireoide{
    border-left:3px solid #20a486;
}

.protocolo-acesso-card.tireoide .protocolo-acesso-icon{
    background:#e8f7f3;
    color:#16866d;
}



.protocolo-acesso-title{

    display:flex;

    align-items:center;

    gap:9px;

    margin-bottom:10px;

}



.protocolo-acesso-icon{

    width:30px;

    height:30px;

    border-radius:6px;

    display:flex;

    align-items:center;

    justify-content:center;

    background:#eaf3ff;

    color:#007bff;

    flex-shrink:0;

}



.protocolo-acesso-card.mama .protocolo-acesso-icon{

    background:#fdebf4;

    color:#d63384;

}



.protocolo-acesso-title strong{

    display:block;

    font-size:12px;

    line-height:1.2;

    color:#24324a;

}



.protocolo-acesso-title small{

    display:block;

    margin-top:2px;

    font-size:9px;

    color:#718096;

}





/* =========================================================

   OPÇÕES DE ACESSO

========================================================= */



.protocolo-acesso-options{

    display:grid;

    grid-template-columns:repeat(3, 1fr);

    gap:7px;

}



.protocolo-access-option{

    position:relative;

    display:flex;

    align-items:center;

    min-height:58px;

    margin:0!important;

    padding:8px 9px;

    border:1px solid #d9e1ea;

    border-radius:7px;

    background:#fff;

    cursor:pointer;

    transition:

        border-color .15s ease,

        background-color .15s ease,

        box-shadow .15s ease,

        transform .15s ease;

}



.protocolo-access-option:hover{

    border-color:#9eb6cf;

    background:#f8fbff;

    transform:translateY(-1px);

    box-shadow:0 2px 5px rgba(15,45,80,.06);

}



.protocolo-access-option input{

    position:absolute;

    opacity:0;

    pointer-events:none;

}



.protocolo-option-content{

    position:relative;

    display:flex;

    align-items:center;

    width:100%;

    gap:8px;

    padding-right:20px;

}



.protocolo-option-icon{

    width:29px;

    height:29px;

    border-radius:6px;

    display:flex;

    align-items:center;

    justify-content:center;

    flex-shrink:0;

    background:#f1f3f5;

    color:#6c757d;

    transition:all .15s ease;

}



.protocolo-option-icon.regulacao{

    background:#eaf3ff;

    color:#007bff;

}



.protocolo-option-icon.acompanhamento{

    background:#eaf8ef;

    color:#28a745;

}



.protocolo-option-icon.relatorios{

    background:#fff4e5;

    color:#e67e22;

}

.protocolo-option-icon.assistente-social{

    background:#e8f7ef;

    color:#198754;

}



.protocolo-option-text{

    min-width:0;

}



.protocolo-option-content strong{

    display:block;

    font-size:10.5px;

    font-weight:700;

    color:#334155;

    line-height:1.2;

    transition:color .15s ease;

}



.protocolo-option-content small{

    display:block;

    margin-top:2px;

    font-size:8.5px;

    font-weight:400;

    color:#718096;

    line-height:1.25;

    transition:color .15s ease;

}





/* =========================================================

   MARCA DE SELEÇÃO

========================================================= */



.protocolo-option-check{

    position:absolute;

    right:0;

    top:50%;

    transform:translateY(-50%) scale(.65);

    width:20px;

    height:20px;

    border-radius:50%;

    display:flex;

    align-items:center;

    justify-content:center;

    background:#e9edf2;

    color:transparent;

    opacity:.35;

    transition:

        all .15s ease;

}



.protocolo-option-check i{

    font-size:10px;

}





/* =========================================================

   ACESSO SELECIONADO - PRÓSTATA

========================================================= */



.protocolo-acesso-card.prostata

.protocolo-access-option:has(input:checked){

    border:2px solid #007bff;

    background:#eaf4ff;

    box-shadow:

        0 2px 8px rgba(0,123,255,.15),

        0 0 0 1px rgba(0,123,255,.05);

}



.protocolo-acesso-card.prostata

.protocolo-access-option:has(input:checked)

.protocolo-option-check{

    background:#007bff;

    color:#fff;

    opacity:1;

    transform:translateY(-50%) scale(1);

}



.protocolo-acesso-card.prostata

.protocolo-access-option:has(input:checked)

.protocolo-option-content strong{

    color:#0056b3;

    font-weight:800;

}



.protocolo-acesso-card.prostata

.protocolo-access-option:has(input:checked)

.protocolo-option-content small{

    color:#426783;

}



.protocolo-acesso-card.prostata

.protocolo-access-option:has(input:checked)

.protocolo-option-icon{

    transform:scale(1.05);

}





/* =========================================================

   ACESSO SELECIONADO - MAMA

========================================================= */



.protocolo-acesso-card.mama

.protocolo-access-option:has(input:checked){

    border:2px solid #d63384;

    background:#fff0f7;

    box-shadow:

        0 2px 8px rgba(214,51,132,.15),

        0 0 0 1px rgba(214,51,132,.05);

}



.protocolo-acesso-card.mama

.protocolo-access-option:has(input:checked)

.protocolo-option-check{

    background:#d63384;

    color:#fff;

    opacity:1;

    transform:translateY(-50%) scale(1);

}



.protocolo-acesso-card.mama

.protocolo-access-option:has(input:checked)

.protocolo-option-content strong{

    color:#b02a6b;

    font-weight:800;

}



.protocolo-acesso-card.mama

.protocolo-access-option:has(input:checked)

.protocolo-option-content small{

    color:#7d4a64;

}



.protocolo-acesso-card.mama

.protocolo-access-option:has(input:checked)

.protocolo-option-icon{

    transform:scale(1.05);

}





/* =========================================================

   CORES ESPECÍFICAS DO ÍCONE QUANDO SELECIONADO

========================================================= */



.protocolo-access-option:has(input:checked)

.protocolo-option-icon.regulacao{

    background:#007bff;

    color:#fff;

}



.protocolo-access-option:has(input:checked)

.protocolo-option-icon.acompanhamento{

    background:#28a745;

    color:#fff;

}



.protocolo-access-option:has(input:checked)

.protocolo-option-icon.relatorios{

    background:#e67e22;

    color:#fff;

}





/* =========================================================

   AJUDA

========================================================= */



.protocolos-acesso-help{

    display:flex;

    align-items:center;

    gap:6px;

    margin-top:5px;

    padding:8px 10px;

    border-radius:5px;

    background:#f5f8fc;

    color:#718096;

    font-size:9.5px;

}



.protocolos-acesso-help i{

    color:#007bff;

}



.alert{

    font-size:11px;

    padding:9px 11px;

    margin-bottom:10px;

    border-radius:7px;

}





/* =========================================================

   AJUSTE VISUAL SIS20

========================================================= */



.sis20-form-card{

    border:1px solid #dfe5ec!important;

    border-top:2px solid #007bff!important;

    border-radius:9px!important;

    box-shadow:0 2px 9px rgba(15,45,80,.06)!important;

}



.sis20-page-title h1{

    font-size:24px!important;

    line-height:1.15!important;

    font-weight:600!important;

}



.sis20-page-title i{

    font-size:19px!important;

}



.sis20-page-subtitle{

    font-size:12px!important;

    margin-left:29px!important;

}



.sis20-form-card .card-header{

    min-height:46px!important;

    padding:9px 13px!important;

}



.sis20-form-card .card-title{

    font-size:15px!important;

}



.sis20-form-card .card-body{

    padding:15px 16px!important;

}



.sis20-form-card label{

    font-size:12px!important;

}



.sis20-form-card .form-group{

    margin-bottom:14px!important;

}



.sis20-form-card .form-control{

    height:36px!important;

    min-height:36px!important;

    font-size:12px!important;

    border-radius:6px!important;

}



.sis20-form-card .select2-container--bootstrap4 .select2-selection,

.sis20-form-card .select2-container--bootstrap4 .select2-selection--single{

    height:36px!important;

    min-height:36px!important;

    border-radius:6px!important;

}



.sis20-form-card .select2-container--bootstrap4 .select2-selection--single .select2-selection__rendered{

    line-height:34px!important;

    font-size:12px!important;

}



.sis20-form-card .select2-container--bootstrap4 .select2-selection--single .select2-selection__arrow{

    height:34px!important;

}



.sis20-form-card .form-text{

    font-size:11px!important;

}



.sis20-form-card .card-footer{

    padding:9px 13px!important;

    background:#f8fafc!important;

    border-top:1px solid #e6ebf0!important;

}



.sis20-form-card .card-footer .btn{

    height:35px!important;

    padding:0 12px!important;

    font-size:12px!important;

    border-radius:6px!important;

}



.sis20-access-box{

    padding:11px 12px!important;

    border-radius:7px!important;

}



.sis20-access-box h5{

    font-size:12px!important;

}



.sis20-access-box p{

    font-size:11px!important;

}



.sis20-access-note{

    font-size:11px!important;

}





/* =========================================================

   RESPONSIVO

========================================================= */



@media(max-width:768px){



    .sis20-page-title h1{

        font-size:19px;

    }



    .sis20-page-subtitle{

        margin-left:0;

        font-size:10px;

    }



    .sis20-page-header{

        align-items:flex-start;

    }



    .sis20-form-card .card-body{

        padding:12px;

    }



    .sis20-form-card .card-footer .btn{

        margin-right:4px;

    }



    .protocolo-acesso-options{

        grid-template-columns:1fr;

    }



    .protocolo-access-option{

        min-height:54px;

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