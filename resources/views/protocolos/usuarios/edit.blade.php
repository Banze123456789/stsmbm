@extends('adminlte::page')



@section('title', 'Editar Permissão - Protocolos')



@section('content_header')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

        <div>

            <h1 class="mb-1">

                <i class="fas fa-user-edit text-primary mr-2"></i>

                Editar Permissão

            </h1>



            <p class="text-muted mb-0">

                Gerencie os acessos do usuário aos Protocolos.

            </p>

        </div>



        <div class="mt-3 mt-md-0">

            <a href="{{ route('protocolos-usuarios.index') }}"

               class="btn btn-secondary shadow-sm">

                <i class="fas fa-arrow-left mr-1"></i>

                Voltar

            </a>

        </div>

    </div>

@stop



@section('content')



    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show shadow-sm">

            <i class="fas fa-check-circle mr-2"></i>

            {{ session('success') }}



            <button type="button"

                    class="close"

                    data-dismiss="alert"

                    aria-label="Fechar">

                <span aria-hidden="true">&times;</span>

            </button>

        </div>

    @endif



    @if(session('error'))

        <div class="alert alert-danger alert-dismissible fade show shadow-sm">

            <i class="fas fa-exclamation-circle mr-2"></i>

            {{ session('error') }}



            <button type="button"

                    class="close"

                    data-dismiss="alert"

                    aria-label="Fechar">

                <span aria-hidden="true">&times;</span>

            </button>

        </div>

    @endif



    @if($errors->any())

        <div class="alert alert-danger alert-dismissible fade show shadow-sm">

            <div class="font-weight-bold mb-1">

                <i class="fas fa-exclamation-triangle mr-1"></i>

                Verifique os dados informados.

            </div>



            <ul class="mb-0 pl-4">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>



            <button type="button"

                    class="close"

                    data-dismiss="alert"

                    aria-label="Fechar">

                <span aria-hidden="true">&times;</span>

            </button>

        </div>

    @endif



    <form action="{{ route('protocolos-usuarios.update', $protocolosUsuario->id) }}"

          method="POST"

          id="form-editar-protocolo">



        @csrf

        @method('PUT')



        <div class="row">



            {{-- =========================================================

                 DADOS DO USUÁRIO

            ========================================================== --}}

            <div class="col-12">

                <div class="card card-outline card-primary shadow-sm">



                    <div class="card-header">

                        <h3 class="card-title">

                            <i class="fas fa-user mr-2"></i>

                            Usuário

                        </h3>

                    </div>



                    <div class="card-body">



                        <div class="row">



                            <div class="col-md-8">

                                <div class="form-group mb-md-0">

                                    <label>

                                        <i class="fas fa-user text-primary mr-1"></i>

                                        Usuário

                                    </label>



                                    <input type="text"

                                           class="form-control"

                                           value="{{ $usuario->nome }}"

                                           readonly>



                                    <small class="form-text text-muted">

                                        O usuário não pode ser alterado nesta tela.

                                    </small>

                                </div>

                            </div>



                            <div class="col-md-4">

                                <div class="form-group mb-0">

                                    <label for="ativo">

                                        <i class="fas fa-toggle-on text-success mr-1"></i>

                                        Status

                                    </label>



                                    <select name="ativo"

                                            id="ativo"

                                            class="form-control @error('ativo') is-invalid @enderror"

                                            required>



                                        <option value="1"

                                            {{ old('ativo', $protocolosUsuario->ativo) ? 'selected' : '' }}>

                                            Ativo

                                        </option>



                                        <option value="0"

                                            {{ !old('ativo', $protocolosUsuario->ativo) ? 'selected' : '' }}>

                                            Inativo

                                        </option>



                                    </select>



                                    @error('ativo')

                                        <span class="invalid-feedback">

                                            {{ $message }}

                                        </span>

                                    @enderror

                                </div>

                            </div>



                        </div>



                    </div>

                </div>

            </div>





            {{-- =========================================================

                 ACESSOS DOS PROTOCOLOS

            ========================================================== --}}

            <div class="col-12">

                <div class="card card-outline card-primary shadow-sm">



                    <div class="card-header">

                        <h3 class="card-title">

                            <i class="fas fa-shield-alt mr-2"></i>

                            Acessos aos Protocolos

                        </h3>

                    </div>



                    <div class="card-body">



                        <div class="row">



                            {{-- =================================================

                                 PRÓSTATA

                            ================================================== --}}

                            <div class="col-lg-6 mb-4 mb-lg-0">



                                <div class="protocol-card protocol-prostata">



                                    <div class="protocol-header">

                                        <div>

                                            <div class="protocol-icon">

                                                <i class="fas fa-male"></i>

                                            </div>

                                        </div>



                                        <div class="protocol-title">

                                            <h4>

                                                Protocolo de Próstata

                                            </h4>



                                            <p>

                                                Selecione os acessos permitidos.

                                            </p>

                                        </div>

                                    </div>





                                    <div class="access-options">



                                        {{-- REGULAÇÃO --}}

                                        <label class="access-option">



                                            <input type="checkbox"

                                                   name="prostata_acessos[]"

                                                   value="regulacao"

                                                   {{ in_array('regulacao', old('prostata_acessos', $prostataAcessos ?? []), true) ? 'checked' : '' }}>



                                            <span class="access-check">

                                                <i class="fas fa-search"></i>

                                            </span>



                                            <span class="access-content">

                                                <strong>Regulação</strong>

                                                <small>

                                                    Acesso à fila e processos de regulação.

                                                </small>

                                            </span>



                                        </label>





                                        {{-- ACOMPANHAMENTO --}}

                                        <label class="access-option">



                                            <input type="checkbox"

                                                   name="prostata_acessos[]"

                                                   value="acompanhamento"

                                                   {{ in_array('acompanhamento', old('prostata_acessos', $prostataAcessos ?? []), true) ? 'checked' : '' }}>



                                            <span class="access-check">

                                                <i class="fas fa-user-md"></i>

                                            </span>



                                            <span class="access-content">

                                                <strong>Acompanhamento</strong>

                                                <small>

                                                    Acesso ao acompanhamento dos pacientes.

                                                </small>

                                            </span>



                                        </label>





                                        {{-- PESQUISA DE PACIENTES --}}
                                        <label class="access-option">

                                            <input type="checkbox"
                                                   name="prostata_acessos[]"
                                                   value="pesquisa"
                                                   {{ in_array('pesquisa', old('prostata_acessos', $prostataAcessos ?? []), true) ? 'checked' : '' }}>

                                            <span class="access-check">
                                                <i class="fas fa-search-plus"></i>
                                            </span>

                                            <span class="access-content">
                                                <strong>Pesquisa</strong>
                                                <small>
                                                    Permite pesquisar pacientes do Protocolo de Próstata.
                                                </small>
                                            </span>

                                        </label>

                                        {{-- RELATÓRIOS --}}

                                        <label class="access-option">



                                            <input type="checkbox"

                                                   name="prostata_acessos[]"

                                                   value="relatorios"

                                                   {{ in_array('relatorios', old('prostata_acessos', $prostataAcessos ?? []), true) ? 'checked' : '' }}>



                                            <span class="access-check">

                                                <i class="fas fa-chart-bar"></i>

                                            </span>



                                            <span class="access-content">

                                                <strong>Relatórios</strong>

                                                <small>

                                                    Acesso aos relatórios do protocolo.

                                                </small>

                                            </span>



                                        </label>



                                    </div>



                                </div>



                            </div>





                            {{-- =================================================

                                 MAMA

                            ================================================== --}}

                            <div class="col-lg-6">



                                <div class="protocol-card protocol-mama">



                                    <div class="protocol-header">

                                        <div>

                                            <div class="protocol-icon">

                                                <i class="fas fa-ribbon"></i>

                                            </div>

                                        </div>



                                        <div class="protocol-title">

                                            <h4>

                                                Protocolo de Mama

                                            </h4>



                                            <p>

                                                Selecione os acessos permitidos.

                                            </p>

                                        </div>

                                    </div>





                                    <div class="access-options">



                                        {{-- REGULAÇÃO --}}

                                        <label class="access-option">



                                            <input type="checkbox"

                                                   name="mama_acessos[]"

                                                   value="regulacao"

                                                   {{ in_array('regulacao', old('mama_acessos', $mamaAcessos ?? []), true) ? 'checked' : '' }}>



                                            <span class="access-check">

                                                <i class="fas fa-search"></i>

                                            </span>



                                            <span class="access-content">

                                                <strong>Regulação</strong>

                                                <small>

                                                    Acesso à fila e processos de regulação.

                                                </small>

                                            </span>



                                        </label>





                                        {{-- ACOMPANHAMENTO --}}

                                        <label class="access-option">



                                            <input type="checkbox"

                                                   name="mama_acessos[]"

                                                   value="acompanhamento"

                                                   {{ in_array('acompanhamento', old('mama_acessos', $mamaAcessos ?? []), true) ? 'checked' : '' }}>



                                            <span class="access-check">

                                                <i class="fas fa-user-md"></i>

                                            </span>



                                            <span class="access-content">

                                                <strong>Acompanhamento</strong>

                                                <small>

                                                    Acesso ao acompanhamento dos pacientes.

                                                </small>

                                            </span>



                                        </label>





                                                                {{-- ASSISTENTE SOCIAL --}}
                        <label class="access-option">

                            <input type="checkbox"
                                   name="mama_acessos[]"
                                   value="assistente-social"
                                   {{ in_array('assistente-social', old('mama_acessos', $mamaAcessos ?? []), true) ? 'checked' : '' }}>

                            <span class="access-check assistente-social">
                                <i class="fas fa-hands-helping"></i>
                            </span>

                            <span class="access-content">
                                <strong>Assistente Social</strong>
                                <small>
                                    Acesso à fila e atendimento da Assistente Social.
                                </small>
                            </span>

                        </label>


{{-- RELATÓRIOS --}}

                                        <label class="access-option">



                                            <input type="checkbox"

                                                   name="mama_acessos[]"

                                                   value="relatorios"

                                                   {{ in_array('relatorios', old('mama_acessos', $mamaAcessos ?? []), true) ? 'checked' : '' }}>



                                            <span class="access-check">

                                                <i class="fas fa-chart-bar"></i>

                                            </span>



                                            <span class="access-content">

                                                <strong>Relatórios</strong>

                                                <small>

                                                    Acesso aos relatórios do protocolo.

                                                </small>

                                            </span>



                                        </label>



                                    </div>



                                </div>



                            </div>



                        </div>



                    </div>

                </div>

            </div>





            {{-- =========================================================
                 TIREOIDE
            ========================================================== --}}
            <div class="col-lg-6 mt-4">
                <div class="protocol-card protocol-tireoide">
                    <div class="protocol-header">
                        <div><div class="protocol-icon"><i class="fas fa-notes-medical"></i></div></div>
                        <div class="protocol-title">
                            <h4>Protocolo de Tireoide</h4>
                            <p>Selecione os acessos permitidos.</p>
                        </div>
                    </div>
                    <div class="access-options">
                        @php
                            $tireoideOpcoes = [
                                'regulacao' => ['Regulação', 'fas fa-search', 'Acesso à fila e processos de regulação.'],
                                'acompanhamento' => ['Acompanhamento', 'fas fa-user-md', 'Acesso ao acompanhamento dos pacientes.'],
                                'pesquisa' => ['Pesquisa', 'fas fa-search-plus', 'Permite pesquisar pacientes do Protocolo de Tireoide.'],
                                'relatorios' => ['Relatórios', 'fas fa-chart-bar', 'Acesso aos relatórios do protocolo.'],
                            ];
                        @endphp
                        @foreach($tireoideOpcoes as $valor => $opcao)
                            <label class="access-option">
                                <input type="checkbox" name="tireoide_acessos[]" value="{{ $valor }}"
                                       {{ in_array($valor, old('tireoide_acessos', $tireoideAcessos ?? []), true) ? 'checked' : '' }}>
                                <span class="access-check"><i class="{{ $opcao[1] }}"></i></span>
                                <span class="access-content">
                                    <strong>{{ $opcao[0] }}</strong>
                                    <small>{{ $opcao[2] }}</small>
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- =========================================================

                 INFORMAÇÃO

            ========================================================== --}}

            <div class="col-12">

                <div class="info-box shadow-sm">



                    <span class="info-box-icon">

                        <i class="fas fa-info"></i>

                    </span>



                    <div class="info-box-content">

                        <span class="info-box-text">

                            Como funciona o acesso

                        </span>



                        <span class="info-box-number">

                            Os acessos são independentes por protocolo.

                        </span>



                        <span class="info-description">

                            O usuário pode possuir Regulação, Acompanhamento,

                            Relatórios ou qualquer combinação dessas opções

                            em cada protocolo.

                        </span>

                    </div>



                </div>

            </div>





            {{-- =========================================================

                 BOTÕES

            ========================================================== --}}

            <div class="col-12">



                <div class="card shadow-sm">

                    <div class="card-body">



                        <div class="d-flex flex-column flex-md-row justify-content-end">



                            <a href="{{ route('protocolos-usuarios.index') }}"

                               class="btn btn-secondary mr-md-2 mb-2 mb-md-0">

                                <i class="fas fa-times mr-1"></i>

                                Cancelar

                            </a>



                            <button type="submit"

                                    class="btn btn-primary"

                                    id="btn-salvar">

                                <i class="fas fa-save mr-1"></i>

                                Salvar alterações

                            </button>



                        </div>



                    </div>

                </div>



            </div>



        </div>



    </form>



@stop





@section('css')



<style>



    /* ================================================================

       CARD DE PROTOCOLO

    ================================================================ */



    .protocol-card {

        height: 100%;

        border-radius: 12px;

        padding: 20px;

        border: 1px solid #dee2e6;

        background: #fff;

        transition: all .2s ease;

    }



    .protocol-card:hover {

        box-shadow: 0 6px 18px rgba(0, 0, 0, .08);

        transform: translateY(-1px);

    }



    .protocol-prostata {

        border-top: 4px solid #007bff;

        background: linear-gradient(

            180deg,

            rgba(0, 123, 255, .04),

            #fff 35%

        );

    }



    .protocol-tireoide {
        border-top: 4px solid #20a486;
        background: linear-gradient(180deg, rgba(32,164,134,.05), #fff 35%);
    }

    .protocol-mama {

        border-top: 4px solid #e83e8c;

        background: linear-gradient(

            180deg,

            rgba(232, 62, 140, .05),

            #fff 35%

        );

    }





    /* ================================================================

       CABEÇALHO DO PROTOCOLO

    ================================================================ */



    .protocol-header {

        display: flex;

        align-items: center;

        gap: 14px;

        margin-bottom: 18px;

    }



    .protocol-icon {

        width: 52px;

        height: 52px;

        min-width: 52px;

        border-radius: 14px;

        display: flex;

        align-items: center;

        justify-content: center;

        font-size: 23px;

    }



    .protocol-prostata .protocol-icon {

        background: rgba(0, 123, 255, .12);

        color: #007bff;

    }



    .protocol-tireoide .protocol-icon {
        background: rgba(32,164,134,.12);
        color: #16866d;
    }

    .protocol-mama .protocol-icon {

        background: rgba(232, 62, 140, .12);

        color: #e83e8c;

    }



    .protocol-title h4 {

        margin: 0;

        font-size: 17px;

        font-weight: 700;

    }



    .protocol-title p {

        margin: 3px 0 0;

        color: #6c757d;

        font-size: 12px;

    }





    /* ================================================================

       OPÇÕES DE ACESSO

    ================================================================ */



    .access-options {

        display: flex;

        flex-direction: column;

        gap: 9px;

    }



    .access-option {

        position: relative;

        display: flex;

        align-items: center;

        gap: 12px;

        margin: 0;

        padding: 12px 14px;

        border: 1px solid #dee2e6;

        border-radius: 10px;

        background: #fff;

        cursor: pointer;

        transition: all .18s ease;

    }



    .access-option:hover {

        border-color: #adb5bd;

        background: #f8f9fa;

    }



    .access-option input {

        position: absolute;

        opacity: 0;

        pointer-events: none;

    }



    .access-check {

        width: 38px;

        height: 38px;

        min-width: 38px;

        border-radius: 10px;

        display: flex;

        align-items: center;

        justify-content: center;

        background: #f1f3f5;

        color: #6c757d;

        font-size: 16px;

        transition: all .18s ease;

    }

    .access-check.assistente-social {
        background: rgba(25, 135, 84, .12);
        color: #198754;
    }

    .access-content {

        display: flex;

        flex-direction: column;

        min-width: 0;

    }



    .access-content strong {

        color: #343a40;

        font-size: 14px;

        line-height: 1.2;

    }



    .access-content small {

        color: #6c757d;

        font-size: 11px;

        margin-top: 3px;

    }





    /* ================================================================

       OPÇÃO SELECIONADA - PRÓSTATA

    ================================================================ */



    .protocol-prostata .access-option:has(input:checked) {

        border-color: #007bff;

        background: rgba(0, 123, 255, .08);

        box-shadow: 0 2px 8px rgba(0, 123, 255, .10);

    }



    .protocol-prostata .access-option:has(input:checked) .access-check {

        background: #007bff;

        color: #fff;

    }



    .protocol-prostata .access-option:has(input:checked) .access-content strong {

        color: #0069d9;

    }





    /* ================================================================

       OPÇÃO SELECIONADA - MAMA

    ================================================================ */



    .protocol-tireoide .access-option:has(input:checked) {
        border-color: #20a486;
        background: rgba(32,164,134,.08);
        box-shadow: 0 2px 8px rgba(32,164,134,.10);
    }

    .protocol-tireoide .access-option:has(input:checked) .access-check {
        background: #20a486;
        color: #fff;
    }

    .protocol-tireoide .access-option:has(input:checked) .access-content strong {
        color: #16866d;
    }

    .protocol-mama .access-option:has(input:checked) {

        border-color: #e83e8c;

        background: rgba(232, 62, 140, .08);

        box-shadow: 0 2px 8px rgba(232, 62, 140, .10);

    }



    .protocol-mama .access-option:has(input:checked) .access-check {

        background: #e83e8c;

        color: #fff;

    }



    .protocol-mama .access-option:has(input:checked) .access-content strong {

        color: #d63384;

    }





    /* ================================================================

       INDICADOR DE CHECK

    ================================================================ */



    .access-option:has(input:checked) .access-check::after {

        content: "\f00c";

        font-family: "Font Awesome 5 Free";

        font-weight: 900;

        position: absolute;

        right: 13px;

        top: 13px;

        font-size: 11px;

    }





    /* ================================================================

       INFO BOX

    ================================================================ */



    .info-box {

        border-radius: 10px;

        overflow: hidden;

    }



    .info-box .info-box-icon {

        background: #17a2b8;

        color: #fff;

    }



    .info-box .info-box-content {

        padding: 10px 14px;

    }



    .info-box-text {

        font-size: 12px;

        color: #6c757d;

    }



    .info-box-number {

        font-size: 14px;

        font-weight: 600;

        color: #343a40;

    }



    .info-description {

        display: block;

        margin-top: 2px;

        color: #6c757d;

        font-size: 12px;

        font-weight: 400;

    }





    /* ================================================================

       RESPONSIVO

    ================================================================ */



    @media (max-width: 767.98px) {



        .protocol-card {

            padding: 15px;

        }



        .protocol-header {

            align-items: flex-start;

        }



        .protocol-icon {

            width: 45px;

            height: 45px;

            min-width: 45px;

            font-size: 19px;

        }



        .protocol-title h4 {

            font-size: 15px;

        }



        .access-option {

            padding: 11px;

        }



        .access-content small {

            font-size: 10px;

        }



    }



</style>



@stop





@section('js')



<script>

$(document).ready(function () {



    $('#form-editar-protocolo').on('submit', function () {



        const btn = $('#btn-salvar');



        btn.prop('disabled', true);



        btn.html(

            '<i class="fas fa-spinner fa-spin mr-1"></i> Salvando...'

        );



    });



});

</script>



@stop