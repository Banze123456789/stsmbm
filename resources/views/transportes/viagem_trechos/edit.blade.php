@extends('adminlte::page')

@section('title', 'Editar Trecho da Viagem')


@section('content_header')

<div class="d-flex justify-content-between align-items-center flex-wrap">

    <div>

        <h1 class="mb-0">

            <i class="fas fa-route"></i>

            Editar Trecho

        </h1>

        <small class="text-muted">

            Altere os dados, horários e recursos do trecho.

        </small>

    </div>


    <div class="mt-2 mt-md-0">

        <a
            href="{{ route('transportes.viagens.show', $trecho->viagem_id) }}"
            class="btn btn-secondary"
        >

            <i class="fas fa-arrow-left"></i>

            Voltar

        </a>

    </div>

</div>

@stop


@section('content')


@if(session('error'))

<div class="alert alert-danger">

    <i class="fas fa-exclamation-triangle"></i>

    {{ session('error') }}

</div>

@endif


@if(session('success'))

<div class="alert alert-success">

    <i class="fas fa-check-circle"></i>

    {{ session('success') }}

</div>

@endif


@if($errors->any())

<div class="alert alert-danger">

    <ul class="mb-0">

        @foreach($errors->all() as $erro)

            <li>{{ $erro }}</li>

        @endforeach

    </ul>

</div>

@endif


<form
    method="POST"
    action="{{ route('transportes.viagem_trechos.atualizar.recursos', $trecho->id) }}"
>

    @csrf

    @method('PUT')


    {{-- ===================================================== --}}
    {{-- DADOS DO TRECHO --}}
    {{-- ===================================================== --}}

    <div class="card card-primary">

        <div class="card-header">

            <h3 class="card-title">

                <i class="fas fa-route"></i>

                Dados do Trecho

            </h3>

        </div>


        <div class="card-body">

            <div class="row">


                {{-- VIAGEM --}}

                <div class="col-md-3">

                    <div class="form-group">

                        <label>

                            Viagem

                        </label>

                        <input
                            type="text"
                            class="form-control"
                            value="#{{ $trecho->viagem_id }}"
                            readonly
                        >

                    </div>

                </div>


                {{-- TIPO --}}

                <div class="col-md-3">

                    <div class="form-group">

                        <label>

                            Tipo

                        </label>

                        <input
                            type="text"
                            class="form-control"
                            value="{{ $trecho->tipo }}"
                            readonly
                        >

                    </div>

                </div>


                {{-- ORIGEM --}}

                <div class="col-md-3">

                    <div class="form-group">

                        <label>

                            Origem

                            <span class="text-danger">*</span>

                        </label>

                        <input
                            type="text"
                            name="origem"
                            class="form-control @error('origem') is-invalid @enderror"
                            value="{{ old('origem', $trecho->origem) }}"
                            maxlength="255"
                            required
                        >

                        @error('origem')

                            <div class="invalid-feedback">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>

                </div>


                {{-- DESTINO --}}

                <div class="col-md-3">

                    <div class="form-group">

                        <label>

                            Destino

                            <span class="text-danger">*</span>

                        </label>

                        <input
                            type="text"
                            name="destino"
                            class="form-control @error('destino') is-invalid @enderror"
                            value="{{ old('destino', $trecho->destino) }}"
                            maxlength="255"
                            required
                        >

                        @error('destino')

                            <div class="invalid-feedback">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>

                </div>


            </div>


            {{-- HORÁRIOS --}}

            <div class="row mt-2">


                <div class="col-md-6">

                    <div class="form-group">

                        <label>

                            <i class="fas fa-clock"></i>

                            Horário inicial

                            <span class="text-danger">*</span>

                        </label>

                        <input
                            type="time"
                            name="hora_saida"
                            id="hora_saida"
                            class="form-control @error('hora_saida') is-invalid @enderror"
                            value="{{ old('hora_saida', $horaInicio) }}"
                            required
                        >

                        @error('hora_saida')

                            <div class="invalid-feedback">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>

                </div>


                <div class="col-md-6">

                    <div class="form-group">

                        <label>

                            <i class="fas fa-clock"></i>

                            Horário final

                            <span class="text-danger">*</span>

                        </label>

                        <input
                            type="time"
                            name="hora_fim"
                            id="hora_fim"
                            class="form-control @error('hora_fim') is-invalid @enderror"
                            value="{{ old('hora_fim', $horaFim) }}"
                            required
                        >

                        @error('hora_fim')

                            <div class="invalid-feedback">

                                {{ $message }}

                            </div>

                        @enderror

                        <small class="text-muted">

                            O horário final pode ser após a meia-noite.

                        </small>

                    </div>

                </div>


            </div>

        </div>

    </div>


    {{-- ===================================================== --}}
    {{-- RECURSOS --}}
    {{-- ===================================================== --}}

    <div class="card card-success">

        <div class="card-header">

            <h3 class="card-title">

                <i class="fas fa-exchange-alt"></i>

                Recursos do Trecho

            </h3>

        </div>


        <div class="card-body">


            @if($isMotoboy)

                {{-- MOTOBOY --}}

                <div class="row">

                    <div class="col-md-12">

                        <div class="form-group">

                            <label>

                                <i class="fas fa-motorcycle"></i>

                                Motoboy

                                <span class="text-danger">*</span>

                            </label>

                            <select
                                name="motoboy_id"
                                class="form-control select2 @error('motoboy_id') is-invalid @enderror"
                                required
                            >

                                <option value="">

                                    Selecione o motoboy

                                </option>


                                @foreach($motoristas as $motorista)

                                    <option
                                        value="{{ $motorista->id }}"
                                        {{ old('motoboy_id', $trecho->motoboy_id) == $motorista->id ? 'selected' : '' }}
                                    >

                                        {{ $motorista->nome }}

                                    </option>

                                @endforeach

                            </select>

                            @error('motoboy_id')

                                <div class="invalid-feedback">

                                    {{ $message }}

                                </div>

                            @enderror

                        </div>

                    </div>

                </div>

            @else

                {{-- MOTORISTA / VEÍCULO --}}

                @php
                    $modoRecursoAtual = old(
                        'modo_recurso',
                        $vinculoAtual ? 'vinculo' : 'excepcional'
                    );
                @endphp

                <div class="recurso-box">

                    <div class="recurso-titulo">
                        <div>
                            <span class="recurso-titulo-icone">
                                <i class="fas fa-car-side"></i>
                            </span>
                            <div>
                                <strong>Tipo de recurso</strong>
                                <small>Escolha como o motorista e o veículo serão utilizados neste trecho.</small>
                            </div>
                        </div>
                    </div>

                    <div class="row no-gutters recurso-opcoes">
                        <div class="col-md-6 pr-md-2 mb-2 mb-md-0">
                            <label class="recurso-opcao {{ $modoRecursoAtual === 'vinculo' ? 'ativo' : '' }}" for="modo_recurso_vinculo">
                                <input type="radio" name="modo_recurso" id="modo_recurso_vinculo" value="vinculo"
                                    {{ $modoRecursoAtual === 'vinculo' ? 'checked' : '' }}>
                                <span class="recurso-radio"></span>
                                <span>
                                    <strong>Vínculo padrão</strong>
                                    <small>Motorista e veículo cadastrados juntos.</small>
                                </span>
                            </label>
                        </div>

                        <div class="col-md-6 pl-md-2">
                            <label class="recurso-opcao {{ $modoRecursoAtual === 'excepcional' ? 'ativo excepcional' : '' }}" for="modo_recurso_excepcional">
                                <input type="radio" name="modo_recurso" id="modo_recurso_excepcional" value="excepcional"
                                    {{ $modoRecursoAtual === 'excepcional' ? 'checked' : '' }}>
                                <span class="recurso-radio"></span>
                                <span>
                                    <strong>Substituição / uso excepcional</strong>
                                    <small>Outro motorista ou veículo somente neste trecho.</small>
                                </span>
                            </label>
                        </div>
                    </div>

                    <div id="bloco-vinculo-padrao" class="recurso-conteudo" style="{{ $modoRecursoAtual === 'vinculo' ? '' : 'display:none;' }}">
                        <label for="motorista_veiculo_id" class="campo-label">
                            <i class="fas fa-car-side mr-1"></i>
                            Motorista / Veículo <span class="text-danger">*</span>
                        </label>

                        <select name="motorista_veiculo_id" id="motorista_veiculo_id"
                            class="form-control select2 @error('motorista_veiculo_id') is-invalid @enderror">
                            <option value="">Selecione o vínculo Motorista / Veículo</option>

                            @foreach($vinculosMotoristaVeiculo as $vinculo)
                                <option
                                    value="{{ $vinculo->id }}"
                                    data-motorista="{{ $vinculo->motorista_id }}"
                                    data-veiculo="{{ $vinculo->veiculo_id }}"
                                    {{ old('motorista_veiculo_id', optional($vinculoAtual)->id) == $vinculo->id ? 'selected' : '' }}
                                >
                                    {{ $vinculo->motorista->nome }} — {{ $vinculo->veiculo->descricao }}
                                    @if($vinculo->veiculo->placa)
                                        - {{ $vinculo->veiculo->placa }}
                                    @endif
                                    — {{ $vinculo->veiculo->capacidade }} lugares
                                </option>
                            @endforeach
                        </select>

                        @error('motorista_veiculo_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="form-text text-muted mt-2">
                            <i class="fas fa-info-circle mr-1"></i>
                            Utilize o vínculo cadastrado normalmente.
                        </small>
                    </div>

                    <div id="bloco-recurso-excepcional" class="recurso-conteudo" style="{{ $modoRecursoAtual === 'excepcional' ? '' : 'display:none;' }}">
                        <div class="row">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label for="excecao_motorista_id" class="campo-label">
                                    <i class="fas fa-user mr-1"></i>
                                    Motorista <span class="text-danger">*</span>
                                </label>

                                <select name="excecao_motorista_id" id="excecao_motorista_id" class="form-control select2">
                                    <option value="">Selecione o motorista</option>

                                    @foreach($motoristas as $motorista)
                                        <option value="{{ $motorista->id }}"
                                            {{ old('excecao_motorista_id', $trecho->motorista_id) == $motorista->id ? 'selected' : '' }}>
                                            {{ $motorista->nome }}
                                            @if(!$motorista->ativo) - INATIVO @endif
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="excecao_veiculo_id" class="campo-label">
                                    <i class="fas fa-car mr-1"></i>
                                    Veículo <span class="text-danger">*</span>
                                </label>

                                <select name="excecao_veiculo_id" id="excecao_veiculo_id" class="form-control select2">
                                    <option value="">Selecione o veículo</option>

                                    @foreach($veiculos as $veiculo)
                                        <option value="{{ $veiculo->id }}"
                                            {{ old('excecao_veiculo_id', $trecho->veiculo_id) == $veiculo->id ? 'selected' : '' }}>
                                            {{ $veiculo->descricao }} - {{ $veiculo->placa }} - {{ $veiculo->capacidade }} lugares
                                            @if(!$veiculo->ativo) - INATIVO @endif
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="recurso-aviso">
                            <i class="fas fa-info-circle mr-1"></i>
                            <strong>Uso temporário:</strong>
                            a substituição será utilizada somente neste trecho. O vínculo padrão não será alterado.
                        </div>
                    </div>

                    <input type="hidden" name="veiculo_id" id="veiculo_id" value="{{ old('veiculo_id', $trecho->veiculo_id) }}">
                    <input type="hidden" name="motorista_id" id="motorista_id" value="{{ old('motorista_id', $trecho->motorista_id) }}">

                </div>

            @endif

            {{-- OBSERVAÇÃO --}}

            <div class="row mt-2">

                <div class="col-md-12">

                    <div class="form-group">

                        <label>

                            Observação

                        </label>

                        <textarea
                            name="observacao"
                            class="form-control @error('observacao') is-invalid @enderror"
                            rows="3"
                        >{{ old('observacao', $trecho->observacao) }}</textarea>

                        @error('observacao')

                            <div class="invalid-feedback">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>

                </div>

            </div>


        </div>

    </div>


    {{-- ===================================================== --}}
    {{-- BOTÕES --}}
    {{-- ===================================================== --}}

    <div class="d-flex justify-content-between mb-3">


        <a
            href="{{ route('transportes.viagens.show', $trecho->viagem_id) }}"
            class="btn btn-secondary"
        >

            <i class="fas fa-arrow-left"></i>

            Voltar

        </a>


        <button
            type="submit"
            class="btn btn-success"
        >

            <i class="fas fa-save"></i>

            Salvar Alterações

        </button>


    </div>


</form>


@stop


@section('css')
<style>
.recurso-box{border:1px solid #d9dee3;border-radius:6px;padding:16px;background:#fff}
.recurso-titulo{margin-bottom:14px}
.recurso-titulo>div{display:flex;align-items:center;gap:10px}
.recurso-titulo-icone{width:34px;height:34px;border-radius:5px;display:inline-flex;align-items:center;justify-content:center;background:#e9f2ff;color:#007bff}
.recurso-titulo strong{display:block;font-size:15px}
.recurso-titulo small{display:block;color:#6c757d;margin-top:2px}
.recurso-opcao{display:flex;align-items:center;min-height:64px;margin:0;padding:10px 13px;border:1px solid #d9dee3;border-radius:6px;background:#f8f9fa;cursor:pointer}
.recurso-opcao.ativo{border:2px solid #007bff;padding:9px 12px;background:#f4f9ff}
.recurso-opcao.ativo.excepcional{border-color:#f0ad00;background:#fffaf0}
.recurso-opcao input{position:absolute;opacity:0}
.recurso-radio{width:18px;height:18px;min-width:18px;border:2px solid #adb5bd;border-radius:50%;margin-right:10px;position:relative}
.recurso-opcao.ativo .recurso-radio{border-color:#007bff}
.recurso-opcao.ativo.excepcional .recurso-radio{border-color:#f0ad00}
.recurso-opcao.ativo .recurso-radio:after{content:"";position:absolute;width:8px;height:8px;border-radius:50%;top:3px;left:3px;background:#007bff}
.recurso-opcao.ativo.excepcional .recurso-radio:after{background:#f0ad00}
.recurso-opcao strong,.recurso-opcao small{display:block}
.recurso-opcao strong{font-size:14px}
.recurso-opcao small{color:#6c757d;margin-top:2px;font-weight:400}
.recurso-conteudo{margin-top:14px;padding:15px;border:1px solid #dee2e6;border-radius:6px;background:#fff}
.campo-label{font-weight:600;margin-bottom:7px}
.select2-container{width:100%!important}
.select2-container--bootstrap4 .select2-selection--single{height:44px!important;border:1px solid #adb5bd!important;display:flex!important;align-items:center!important}
.select2-container--bootstrap4 .select2-selection--single .select2-selection__rendered{line-height:42px!important}
.select2-container--bootstrap4 .select2-selection--single .select2-selection__arrow{height:42px!important}
.recurso-aviso{margin-top:14px;padding:10px 12px;border-left:4px solid #f0ad00;background:#fff8df;color:#6c5200;border-radius:3px}
@media(max-width:768px){.recurso-opcao{min-height:58px}.recurso-conteudo{padding:12px}.btn{width:100%;margin-bottom:10px}}

    /* =========================================================
       PADRÃO VISUAL SIS20 — TIPOGRAFIA
       Ajustes somente de apresentação.
       ========================================================= */

    /* Título da página */
    .content-header h1 {
        font-size: 24px !important;
        line-height: 1.2 !important;
    }

    .content-header small {
        font-size: 12px !important;
        line-height: 1.4 !important;
    }

    /* Botão superior */
    .content-header .btn {
        font-size: 12px !important;
    }

    /* Cards */
    .content > .card .card-title {
        font-size: 15px !important;
        line-height: 1.3 !important;
    }

    /* Labels */
    .content form label,
    .campo-label {
        font-size: 12px !important;
        line-height: 1.35 !important;
    }

    /* Campos */
    .content form .form-control,
    .content form select,
    .content form textarea {
        font-size: 12.5px !important;
    }

    /* Select2 */
    .select2-container--bootstrap4 .select2-selection--single .select2-selection__rendered {
        font-size: 12.5px !important;
    }

    .select2-results__option {
        font-size: 12px !important;
    }

    /* Textos auxiliares */
    .content form small,
    .recurso-titulo small,
    .recurso-opcao small,
    .recurso-aviso {
        font-size: 11.5px !important;
        line-height: 1.4 !important;
    }

    /* Opções de recurso */
    .recurso-titulo strong {
        font-size: 15px !important;
    }

    .recurso-opcao strong {
        font-size: 13px !important;
        line-height: 1.3 !important;
    }

    /* Botões */
    .content .btn {
        font-size: 12px !important;
    }

    .content .btn i {
        font-size: 12px;
    }

    /* Mensagens de validação */
    .content form .invalid-feedback {
        font-size: 11px !important;
    }

    /* Responsivo */
    @media (max-width: 767.98px) {
        .content-header h1 {
            font-size: 20px !important;
        }

        .content-header small {
            font-size: 12px !important;
        }

        .content > .card .card-title {
            font-size: 15px !important;
        }

        .content form label,
        .campo-label {
            font-size: 12px !important;
        }

        .content form .form-control,
        .content form select,
        .content form textarea,
        .select2-container--bootstrap4 .select2-selection--single .select2-selection__rendered {
            font-size: 12.5px !important;
        }

        .content .btn {
            font-size: 12px !important;
        }
    }

</style>
@stop


@section('js')

<script>

$(function () {

    $('.select2').select2({

        theme: 'bootstrap4',

        width: '100%'

    });

    function atualizarModoRecurso() {
        const modo = $('input[name="modo_recurso"]:checked').val() || 'vinculo';
        const isVinculo = modo === 'vinculo';

        $('#bloco-vinculo-padrao').toggle(isVinculo);
        $('#bloco-recurso-excepcional').toggle(!isVinculo);

        $('.recurso-opcao').removeClass('ativo excepcional');

        if (isVinculo) {
            $('#modo_recurso_vinculo').closest('.recurso-opcao').addClass('ativo');
        } else {
            $('#modo_recurso_excepcional').closest('.recurso-opcao').addClass('ativo excepcional');
        }

        $('#motorista_veiculo_id').prop('required', isVinculo);
        $('#excecao_motorista_id').prop('required', !isVinculo);
        $('#excecao_veiculo_id').prop('required', !isVinculo);

        if (isVinculo) {
            const option = $('#motorista_veiculo_id option:selected');
            $('#motorista_id').val(option.data('motorista') || '');
            $('#veiculo_id').val(option.data('veiculo') || '');
        } else {
            $('#motorista_id').val($('#excecao_motorista_id').val() || '');
            $('#veiculo_id').val($('#excecao_veiculo_id').val() || '');
        }
    }

    $('#motorista_veiculo_id').on('change', atualizarModoRecurso);
    $('#excecao_motorista_id, #excecao_veiculo_id').on('change', atualizarModoRecurso);
    $('input[name="modo_recurso"]').on('change', atualizarModoRecurso);

    atualizarModoRecurso();

});

</script>

@stop