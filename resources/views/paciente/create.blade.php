@extends('adminlte::page')

@section('title', 'Novo Paciente')


@section('content_header')

    <div class="paciente-page-header">

        <div>

            <h1 class="paciente-page-title">

                <i class="fas fa-user-plus mr-2"></i>

                Novo Paciente

            </h1>

            <p class="paciente-page-subtitle mb-0">

                Cadastre os dados do novo paciente.

            </p>

        </div>

    </div>

@stop


@section('content')

    <div class="card paciente-form-card">


        {{-- =========================================================
             CABEÇALHO DO FORMULÁRIO
        ========================================================== --}}

        <div class="card-header paciente-form-header">

            <div class="paciente-form-header-title">

                <span class="paciente-form-header-icon">

                    <i class="fas fa-user-plus"></i>

                </span>


                <div class="paciente-form-header-text">

                    <h3 class="card-title">

                        Dados do paciente

                    </h3>

                    <span class="paciente-form-header-description">

                        Preencha as informações para realizar o cadastro.

                    </span>

                </div>

            </div>

        </div>


        {{-- =========================================================
             CORPO
        ========================================================== --}}

        <div class="card-body paciente-form-body">

            <form
                action="{{ route('pacientes.store') }}"
                method="POST"
                id="form_create"
            >

                @csrf


                <input
                    type="hidden"
                    name="return"
                    value="{{ $return ?? '' }}"
                >


                @include('paciente._form')


                <hr class="paciente-form-divider">


                {{-- =================================================
                     AÇÕES
                ================================================== --}}

                <div class="paciente-form-actions">


                    <button
                        type="button"
                        id="salvar"
                        class="btn btn-success"
                    >

                        <i class="fas fa-save mr-1"></i>

                        Salvar

                    </button>


                    @if(!empty($return))

                        <a
                            href="{{ $return }}"
                            class="btn btn-secondary"
                        >

                            <i class="fas fa-arrow-left mr-1"></i>

                            Voltar

                        </a>

                    @else

                        <a
                            href="{{ route('buscapaciente') }}"
                            class="btn btn-secondary"
                        >

                            <i class="fas fa-arrow-left mr-1"></i>

                            Voltar

                        </a>

                    @endif


                </div>


            </form>

        </div>

    </div>

@stop


@section('css')

    <link
        rel="stylesheet"
        href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css"
    >


    <style>

        /*
        |--------------------------------------------------------------------------
        | PADRÃO VISUAL SIS20
        | NOVO PACIENTE
        |--------------------------------------------------------------------------
        */


        /*
        |--------------------------------------------------------------------------
        | Cabeçalho da página
        |--------------------------------------------------------------------------
        */

        .paciente-page-header {

            display: flex;

            align-items: center;

            justify-content: space-between;

            margin-bottom: 12px;

        }


        .paciente-page-title {

            margin: 0;

            color: #172554;

            font-size: 24px;

            font-weight: 700;

            line-height: 1.2;

            text-transform: none;

        }


        .paciente-page-title i {

            color: #0d6efd;

        }


        .paciente-page-subtitle {

            margin-top: 4px;

            color: #64748b;

            font-size: 12px;

            line-height: 1.4;

        }


        /*
        |--------------------------------------------------------------------------
        | Card principal
        |--------------------------------------------------------------------------
        */

        .paciente-form-card {

            margin-bottom: 0;

            border:
                1px solid #dbe4ee !important;

            border-radius:
                10px !important;

            overflow:
                hidden;

            background:
                #ffffff;

            box-shadow:
                0 2px 8px rgba(15, 23, 42, 0.06);

            transition:
                box-shadow 0.2s ease,
                border-color 0.2s ease;

        }


        .paciente-form-card:hover {

            border-color:
                #c8d6e5 !important;

            box-shadow:
                0 5px 14px rgba(15, 23, 42, 0.08);

        }


        /*
        |--------------------------------------------------------------------------
        | Cabeçalho do card
        |--------------------------------------------------------------------------
        */

        .paciente-form-header {

            min-height:
                58px;

            padding:
                10px 14px !important;

            display:
                flex;

            align-items:
                center;

            background:
                linear-gradient(
                    135deg,
                    #f8fbff 0%,
                    #eef5fc 100%
                );

            border-bottom:
                1px solid #dbe4ee !important;

        }


        .paciente-form-header-title {

            display:
                flex;

            align-items:
                center;

            gap:
                10px;

        }


        /*
        |--------------------------------------------------------------------------
        | Ícone do cabeçalho
        |--------------------------------------------------------------------------
        */

        .paciente-form-header-icon {

            width:
                36px;

            height:
                36px;

            flex:
                0 0 36px;

            display:
                inline-flex;

            align-items:
                center;

            justify-content:
                center;

            border-radius:
                8px;

            background:
                #e4efff;

            color:
                #0d6efd;

            font-size:
                14px;

            transition:
                transform 0.2s ease,
                background 0.2s ease;

        }


        .paciente-form-card:hover
            .paciente-form-header-icon {

            transform:
                scale(1.06);

            background:
                #dcecff;

        }


        /*
        |--------------------------------------------------------------------------
        | Título do card
        |--------------------------------------------------------------------------
        */

        .paciente-form-header-text {

            min-width:
                0;

        }


        .paciente-form-header
            .card-title {

            float:
                none !important;

            margin:
                0 !important;

            color:
                #172554;

            font-size:
                15px;

            font-weight:
                700;

            line-height:
                1.25;

        }


        .paciente-form-header-description {

            display:
                block;

            margin-top:
                2px;

            color:
                #64748b;

            font-size:
                11px;

            line-height:
                1.3;

        }


        /*
        |--------------------------------------------------------------------------
        | Corpo
        |--------------------------------------------------------------------------
        */

        .paciente-form-body {

            padding:
                14px 16px 16px !important;

            color:
                #334155;

            font-size:
                12.5px;

        }


        /*
        |--------------------------------------------------------------------------
        | Campos vindos do _form
        |--------------------------------------------------------------------------
        */

        .paciente-form-body
            .form-group {

            margin-bottom:
                10px;

        }


        .paciente-form-body
            label {

            display:
                block;

            margin-bottom:
                4px;

            color:
                #334155;

            font-size:
                12px;

            font-weight:
                700;

            line-height:
                1.3;

        }


        .paciente-form-body
            .form-control,
        .paciente-form-body
            select {

            min-height:
                39px;

            padding:
                7px 10px;

            border:
                1px solid #cbd7e3;

            border-radius:
                7px;

            background:
                #ffffff;

            color:
                #1e293b;

            font-size:
                12px;

            line-height:
                1.4;

            box-shadow:
                0 1px 2px rgba(15, 23, 42, 0.025);

            transition:
                border-color 0.18s ease,
                box-shadow 0.18s ease,
                background 0.18s ease;

        }


        .paciente-form-body
            .form-control:hover,
        .paciente-form-body
            select:hover {

            border-color:
                #b7c7d8;

        }


        .paciente-form-body
            .form-control:focus,
        .paciente-form-body
            select:focus {

            border-color:
                #7fb0ee;

            background:
                #ffffff;

            box-shadow:
                0 0 0 3px
                rgba(13, 110, 253, 0.08);

            outline:
                none;

        }


        /*
        |--------------------------------------------------------------------------
        | CPF somente leitura
        |--------------------------------------------------------------------------
        */

        .paciente-form-body
            .form-control[readonly] {

            background:
                #f8fafc;

            color:
                #64748b;

            cursor:
                not-allowed;

        }


        /*
        |--------------------------------------------------------------------------
        | Textarea
        |--------------------------------------------------------------------------
        */

        .paciente-form-body
            textarea.form-control {

            min-height:
                82px;

            resize:
                vertical;

        }


        /*
        |--------------------------------------------------------------------------
        | Divisor
        |--------------------------------------------------------------------------
        */

        .paciente-form-divider {

            margin-top:
                16px;

            margin-bottom:
                12px;

            border:
                0;

            border-top:
                1px solid #e2e8f0;

        }


        /*
        |--------------------------------------------------------------------------
        | Ações
        |--------------------------------------------------------------------------
        */

        .paciente-form-actions {

            display:
                flex;

            align-items:
                center;

            justify-content:
                flex-end;

            gap:
                8px;

            margin-top:
                4px;

        }


        /*
        |--------------------------------------------------------------------------
        | Botões
        |--------------------------------------------------------------------------
        */

        .paciente-form-actions
            .btn {

            min-width:
                110px;

            min-height:
                36px;

            padding:
                7px 14px;

            border-radius:
                6px;

            font-size:
                12px;

            font-weight:
                700;

            line-height:
                1.4;

            display:
                inline-flex;

            align-items:
                center;

            justify-content:
                center;

            transition:
                transform 0.18s ease,
                box-shadow 0.18s ease,
                background 0.18s ease;

        }


        /*
        |--------------------------------------------------------------------------
        | Salvar
        |--------------------------------------------------------------------------
        */

        #salvar {

            min-width:
                110px;

            background-color:
                #16a34a;

            border-color:
                #16a34a;

        }


        #salvar:hover {

            background-color:
                #15803d;

            border-color:
                #15803d;

            transform:
                translateY(-1px);

            box-shadow:
                0 4px 9px
                rgba(22, 163, 74, 0.20);

        }


        #salvar:focus {

            box-shadow:
                0 0 0 0.15rem
                rgba(22, 163, 74, 0.20);

        }


        /*
        |--------------------------------------------------------------------------
        | Voltar
        |--------------------------------------------------------------------------
        */

        .paciente-form-actions
            .btn-secondary {

            min-width:
                100px;

            background-color:
                #64748b;

            border-color:
                #64748b;

        }


        .paciente-form-actions
            .btn-secondary:hover {

            background-color:
                #475569;

            border-color:
                #475569;

            color:
                #ffffff;

            transform:
                translateY(-1px);

            box-shadow:
                0 4px 9px
                rgba(71, 85, 105, 0.18);

        }


        /*
        |--------------------------------------------------------------------------
        | Ícones dos botões
        |--------------------------------------------------------------------------
        */

        .paciente-form-actions
            .btn i {

            font-size:
                13px;

        }


        /*
        |--------------------------------------------------------------------------
        | Responsividade
        |--------------------------------------------------------------------------
        */

        @media (max-width: 767.98px) {

            .paciente-page-title {

                font-size:
                    21px;

            }


            .paciente-page-subtitle {

                font-size:
                    11.5px;

            }


            .paciente-form-body {

                padding:
                    12px !important;

            }


            .paciente-form-header {

                padding:
                    9px 11px !important;

            }


            .paciente-form-actions {

                flex-direction:
                    column;

                align-items:
                    stretch;

            }


            .paciente-form-actions
                .btn {

                width:
                    100%;

                margin:
                    0 !important;

            }


            .paciente-form-actions
                .btn + .btn {

                margin-top:
                    8px !important;

            }

        }


        @media (max-width: 480px) {

            .paciente-page-title {

                font-size:
                    20px;

            }


            .paciente-form-header-icon {

                width:
                    32px;

                height:
                    32px;

                flex-basis:
                    32px;

                font-size:
                    13px;

            }


            .paciente-form-header
                .card-title {

                font-size:
                    14px;

            }

        }


        /*
        |--------------------------------------------------------------------------
        | Acessibilidade
        |--------------------------------------------------------------------------
        */

        @media (prefers-reduced-motion: reduce) {

            .paciente-form-card,
            .paciente-form-card *,
            .paciente-form-card:hover {

                transition:
                    none !important;

                transform:
                    none !important;

            }

        }


        /* CPF — consulta de duplicidade */
        #cpf-status {
            display: block;
            margin-top: 5px;
            font-size: 11px;
            font-weight: 700;
            line-height: 1.35;
        }

        #cpf-status.cpf-disponivel {
            color: #15803d;
        }

        #cpf-status.cpf-existente {
            color: #dc2626;
        }

        #cpf-status.cpf-consultando {
            color: #64748b;
        }

        #salvar:disabled {
            opacity: .60;
            cursor: not-allowed;
        }

    </style>

@stop


@section('js')

    <script
        src="https://cdn.jsdelivr.net/npm/sweetalert2@11"
    ></script>


    <script
        src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"
    ></script>


    <script
        src="{{ asset('js/paciente/form.js') }}"
    ></script>

    <script>

        $(document).ready(function () {

            var cpfRequest = 0;

            var $cpf = $('#cpf');
            var $salvar = $('#salvar');

            if (!$cpf.length || !$salvar.length) {
                return;
            }

            if (!$('#cpf-status').length) {
                $cpf.after('<span id="cpf-status" aria-live="polite"></span>');
            }

            var $status = $('#cpf-status');

            function limparStatus() {
                $status
                    .removeClass('cpf-disponivel cpf-existente cpf-consultando')
                    .text('');
            }

            function verificarCpf() {
                var cpf = ($cpf.val() || '').replace(/\D/g, '');
                $cpf.val(cpf);

                cpfRequest++;
                var requestAtual = cpfRequest;

                if (cpf.length === 0) {
                    limparStatus();
                    $salvar.prop('disabled', false);
                    return;
                }

                if (cpf.length < 11) {
                    limparStatus();
                    $salvar.prop('disabled', false);
                    return;
                }

                $status
                    .removeClass('cpf-disponivel cpf-existente')
                    .addClass('cpf-consultando')
                    .text('Consultando CPF...');

                $salvar.prop('disabled', true);

                $.ajax({
                    url: "{{ route('pacientes.verificarCpf') }}",
                    type: 'GET',
                    data: { cpf: cpf },
                    dataType: 'json'
                })
                .done(function (response) {

                    if (requestAtual !== cpfRequest) {
                        return;
                    }

                    if (response.existe) {
                        $status
                            .removeClass('cpf-consultando cpf-disponivel')
                            .addClass('cpf-existente')
                            .html('<i class="fas fa-exclamation-circle mr-1"></i>CPF já cadastrado. Paciente: <strong>' +
                                $('<div>').text(response.nome || '').html() +
                                '</strong>');

                        $salvar.prop('disabled', true);
                        return;
                    }

                    $status
                        .removeClass('cpf-consultando cpf-existente')
                        .addClass('cpf-disponivel')
                        .html('<i class="fas fa-check-circle mr-1"></i>CPF disponível para cadastro.');

                    $salvar.prop('disabled', false);
                })
                .fail(function () {

                    if (requestAtual !== cpfRequest) {
                        return;
                    }

                    $status
                        .removeClass('cpf-disponivel cpf-existente')
                        .addClass('cpf-consultando')
                        .text('Não foi possível verificar o CPF agora. Tente novamente.');

                    $salvar.prop('disabled', true);
                });
            }

            $cpf.on('input', verificarCpf);

        });

    </script>

@stop