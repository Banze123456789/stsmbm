@extends('adminlte::page')

@section('title', 'Atualizar Paciente')



@section('content_header')

    <div class="paciente-page-header">

        <div>

            <h1 class="paciente-page-title">

                <i class="fas fa-user-edit mr-2 text-primary"></i>

                Atualizar Paciente

            </h1>

            <p class="paciente-page-subtitle mb-0">

                Atualize os dados cadastrais do paciente.

            </p>

        </div>

    </div>

@stop



@section('content')

    <div class="card paciente-form-card">

        <div class="card-header paciente-form-header">

            <div class="paciente-form-header-title">

                <span class="paciente-form-header-icon">

                    <i class="fas fa-user-edit"></i>

                </span>

                <div>

                    <h3 class="card-title mb-0">

                        Dados do paciente

                    </h3>

                    <span class="paciente-form-header-description">

                        Confira as informações antes de atualizar.

                    </span>

                </div>

            </div>

        </div>



        <div class="card-body paciente-form-body">

            <form

                action="{{ route('pacientes.update', $paciente->idpaciente) }}"

                method="POST"

                id="form_update"

            >

                @csrf

                @method('PUT')



                <input

                    type="hidden"

                    name="return"

                    value="{{ $return ?? '' }}"

                >



                @include('paciente._form')



                <hr class="paciente-form-divider">



                <div

                    class="d-flex justify-content-end align-items-center mt-3 paciente-form-actions"

                >

                    <button

                        type="button"

                        id="atualizar"

                        class="btn btn-success mr-2"

                    >

                        <i class="fas fa-save mr-1"></i>

                        Atualizar

                    </button>



                    @if(!empty($return))

                        <a

                            href="{{ route($return) }}"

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

        /* ============================================================

           PADRÃO VISUAL SIS20 — ATUALIZAR PACIENTE

           ============================================================ */

        .paciente-page-header {

            margin-bottom: 14px;

            padding: 0 2px;

        }

        .paciente-page-title {

            margin: 0;

            color: #172554;

            font-size: 24px;

            font-weight: 700;

            line-height: 1.2;

            letter-spacing: -0.2px;

        }

        .paciente-page-title i {

            font-size: 22px;

        }

        .paciente-page-subtitle {

            margin-top: 5px;

            color: #64748b;

            font-size: 12px;

            line-height: 1.4;

        }

        /* ============================================================

           CARD PRINCIPAL

           ============================================================ */

        .paciente-form-card {

            margin-bottom: 0;

            border: 1px solid #dbe4ee !important;

            border-radius: 10px !important;

            overflow: hidden;

            background: #fff;

            box-shadow: 0 3px 12px rgba(15, 23, 42, 0.055);

        }

        /* ============================================================

           CABEÇALHO — CORRIGE O FLOAT PADRÃO DO ADMINLTE

           ============================================================ */

        .paciente-form-header {

            min-height: 58px;

            padding: 10px 15px !important;

            display: flex !important;

            align-items: center !important;

            justify-content: flex-start !important;

            background: linear-gradient(135deg, #f8fbff 0%, #edf5fd 100%);

            border-bottom: 1px solid #dbe4ee !important;

        }

        .paciente-form-header-title {

            display: flex;

            align-items: center;

            gap: 10px;

            min-width: 0;

        }

        .paciente-form-header-icon {

            width: 36px;

            height: 36px;

            flex: 0 0 36px;

            display: inline-flex;

            align-items: center;

            justify-content: center;

            border-radius: 8px;

            background: #e3efff;

            color: #0d6efd;

            font-size: 14px;

            box-shadow: inset 0 0 0 1px rgba(13, 110, 253, 0.06);

        }

        .paciente-form-header .card-title {

            float: none !important;

            margin: 0 !important;

            color: #172554;

            font-size: 15px;

            font-weight: 700;

            line-height: 1.25;

        }

        .paciente-form-header-description {

            display: block !important;

            margin-top: 3px;

            color: #64748b;

            font-size: 11px;

            line-height: 1.3;

        }

        /* ============================================================

           CORPO

           ============================================================ */

        .paciente-form-body {

            padding: 16px !important;

            color: #334155;

            font-size: 12.5px;

        }

        /* ============================================================

           CAMPOS

           ============================================================ */

        .paciente-form-fields {

            margin-left: -5px !important;

            margin-right: -5px !important;

        }

        .paciente-form-fields > [class*="col-"] {

            padding-left: 5px !important;

            padding-right: 5px !important;

        }

        .paciente-form-fields .form-group {

            position: relative;

            margin-bottom: 11px;

        }

        .paciente-form-fields label,

        .paciente-form-card label {

            display: block;

            margin-bottom: 5px;

            color: #334155;

            font-size: 12px;

            font-weight: 700;

            line-height: 1.3;

        }

        .paciente-form-fields .form-control,

        .paciente-form-fields select,

        .paciente-form-card .form-control,

        .paciente-form-card .custom-select {

            width: 100%;

            min-height: 39px;

            padding: 8px 11px;

            border: 1px solid #cbd7e3;

            border-radius: 7px;

            background: #fff;

            color: #1e293b;

            font-size: 12px;

            line-height: 1.4;

            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.025);

            transition: border-color .18s ease, box-shadow .18s ease, *background* .18s ease, transform .18s ease;

        }

        .paciente-form-fields .form-control:hover,

        .paciente-form-fields select:hover {

            border-color: #b5c6d8;

            background: #fcfdff;

        }

        .paciente-form-fields .form-control:focus,

        .paciente-form-fields select:focus,

        .paciente-form-card .form-control:focus,

        .paciente-form-card .custom-select:focus {

            border-color: #7fb0ee;

            background: #fff;

            box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.08);

            outline: none;

        }

        .paciente-form-fields .form-control[readonly] {

            background: #f1f5f9;

            color: #64748b;

            border-color: #d3dde7;

            cursor: not-allowed;

        }

        /* ============================================================

           DIVISOR / AÇÕES

           ============================================================ */

        .paciente-form-divider {

            margin: 7px 0 13px;

            border: 0;

            border-top: 1px solid #e2e8f0;

        }

        .paciente-form-actions {

            gap: 8px;

            padding-top: 1px;

        }

        .paciente-form-actions .btn {

            min-width: 110px;

            min-height: 36px;

            padding: 7px 14px;

            border-radius: 7px;

            font-size: 12px;

            font-weight: 700;

            line-height: 1.4;

            display: inline-flex;

            align-items: center;

            justify-content: center;

            transition: transform .18s ease, box-shadow .18s ease, *background* .18s ease;

        }

        #atualizar {

            min-width: 120px;

            margin-right: 0 !important;

            background: #16a34a;

            border-color: #16a34a;

        }

        #atualizar:hover {

            background: #15803d;

            border-color: #15803d;

            transform: translateY(-1px);

            box-shadow: 0 5px 12px rgba(22, 163, 74, 0.20);

        }

        #atualizar:focus {

            box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.12);

        }

        .paciente-form-actions .btn-secondary {

            min-width: 100px;

            background: #64748b;

            border-color: #64748b;

        }

        .paciente-form-actions .btn-secondary:hover {

            background: #475569;

            border-color: #475569;

            color: #fff;

            transform: translateY(-1px);

            box-shadow: 0 5px 12px rgba(71, 85, 105, 0.18);

        }

        .paciente-form-actions .btn i {

            font-size: 13px;

        }

        .paciente-form-card .invalid-feedback {

            margin-top: 4px;

            font-size: 11px;

        }

        /* ============================================================

           RESPONSIVO

           ============================================================ */

        @media (max-width: 767.98px) {

            .paciente-page-title {

                font-size: 21px;

            }

            .paciente-form-body {

                padding: 12px !important;

            }

            .paciente-form-header {

                min-height: 54px;

                padding: 9px 11px !important;

            }

            .paciente-form-header-icon {

                width: 33px;

                height: 33px;

                flex-basis: 33px;

            }

            .paciente-form-actions {

                flex-direction: column;

                align-items: stretch !important;

            }

            .paciente-form-actions .btn,

            #atualizar {

                width: 100%;

                margin-right: 0 !important;

                margin-bottom: 0;

            }

        }

        @media (max-width: 480px) {

            .paciente-page-header {

                margin-bottom: 10px;

            }

            .paciente-page-title {

                font-size: 20px;

            }

            .paciente-page-subtitle {

                font-size: 11.5px;

            }

            .paciente-form-header .card-title {

                font-size: 14px;

            }

            .paciente-form-header-description {

                font-size: 10.5px;

            }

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



    <script>

        $(document).ready(function () {

            $("#unidade").autocomplete({

                source: "{{ url('/buscarunidade') }}",

                minLength: 2,

                select: function (event, ui) {

                    $("#unidade").val(ui.item.label);

                    $("#idunidade").val(ui.item.id);

                    return false;

                },

                change: function (event, ui) {

                    if (!ui.item) {

                        $("#idunidade").val('');

                        $("#unidade").val('');

                    }

                }

            });

        });

    </script>



    <script

        src="{{ asset('js/paciente/form.js') }}"

    ></script>

    {{-- ============================================================
         VALIDAÇÃO DE CPF EM TEMPO REAL
         ============================================================ --}}
    <script>
        $(document).ready(function () {

            const campoCpf = $('#cpf');

            if (!campoCpf.length) {
                return;
            }

            let ultimoCpfConsultado = '';
            let timerCpf = null;
            let consultaCpf = null;

            const idPaciente = @json($paciente->idpaciente ?? null);

            function somenteNumeros(valor) {
                return String(valor || '').replace(/\D/g, '');
            }

            function verificarCpf() {
                const cpf = somenteNumeros(campoCpf.val());

                if (cpf.length !== 11) {
                    return;
                }

                if (cpf === ultimoCpfConsultado) {
                    return;
                }

                ultimoCpfConsultado = cpf;

                if (consultaCpf) {
                    consultaCpf.abort();
                }

                consultaCpf = $.ajax({
                    url: "{{ route('pacientes.verificarCpf') }}",
                    type: "GET",
                    dataType: "json",
                    data: {
                        cpf: cpf,
                        idpaciente: idPaciente
                    }
                })
                .done(function (resposta) {

                    if (resposta.existe) {

                        campoCpf.removeClass('is-valid')
                            .addClass('is-invalid');

                        Swal.fire({
                            icon: 'warning',
                            title: 'CPF já cadastrado',
                            html: resposta.nome
                                ? 'Este CPF já está cadastrado para:<br><strong>' + resposta.nome + '</strong>.'
                                : 'Este CPF já está cadastrado no sistema.',
                            confirmButtonText: 'OK'
                        }).then(function () {
                            campoCpf.val('');
                            campoCpf.removeClass('is-valid is-invalid');
                            ultimoCpfConsultado = '';
                            campoCpf.focus();
                        });

                    } else {

                        campoCpf.removeClass('is-invalid')
                            .addClass('is-valid');

                        Swal.fire({
                            icon: 'success',
                            title: 'CPF disponível',
                            text: 'Este CPF não está cadastrado no sistema.',
                            confirmButtonText: 'OK'
                        });
                    }
                })
                .fail(function (xhr, status) {

                    if (status !== 'abort') {
                        ultimoCpfConsultado = '';
                    }
                });
            }

            campoCpf.on('keydown', function (event) {

                const teclasPermitidas = [
                    'Backspace',
                    'Delete',
                    'Tab',
                    'Escape',
                    'Enter',
                    'ArrowLeft',
                    'ArrowRight',
                    'ArrowUp',
                    'ArrowDown',
                    'Home',
                    'End'
                ];

                if (
                    teclasPermitidas.includes(event.key) ||
                    event.ctrlKey ||
                    event.metaKey
                ) {
                    return;
                }

                if (!/^[0-9]$/.test(event.key)) {
                    event.preventDefault();
                }
            });

            campoCpf.on('paste', function (event) {

                event.preventDefault();

                const texto = (
                    event.originalEvent.clipboardData ||
                    window.clipboardData
                ).getData('text');

                const somenteNumerosColados = somenteNumeros(texto);

                $(this).val(somenteNumerosColados).trigger('input');
            });

            campoCpf.on('input', function () {

                const valorNumerico = somenteNumeros($(this).val());

                $(this).val(valorNumerico);

                const cpf = valorNumerico;

                clearTimeout(timerCpf);

                $(this).removeClass('is-valid is-invalid');

                if (cpf.length < 11) {
                    ultimoCpfConsultado = '';
                    return;
                }

                timerCpf = setTimeout(function () {
                    verificarCpf();
                }, 300);
            });
        });
    </script>


@stop