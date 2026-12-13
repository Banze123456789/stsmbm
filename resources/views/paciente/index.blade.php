@extends('adminlte::page')

@section('title', 'Listar Pacientes')

@section('content_header')
    <div class="pacientes-page-header">
        <div>
            <h1 class="pacientes-page-title">
                <i class="fas fa-users mr-2"></i>
                Listar Pacientes
            </h1>
            <p class="pacientes-page-subtitle mb-0">
                Pesquise pacientes pelo nome, CNS ou CPF.
            </p>
        </div>
    </div>
@stop

@section('content')
    <div class="card pacientes-card">
        {{-- =========================================================
             CABEÇALHO
        ========================================================== --}}
        <div class="card-header pacientes-card-header">
            <div class="pacientes-card-header-content">
                <span class="pacientes-card-icon">
                    <i class="fas fa-search"></i>
                </span>
                <div>
                    <h3 class="card-title">
                        Pesquisar Paciente
                    </h3>
                    <span class="pacientes-card-description">
                        Informe o nome, Cartão SUS ou CPF para localizar
                        o paciente.
                    </span>
                </div>
            </div>
        </div>

        {{-- =========================================================
             CORPO
        ========================================================== --}}
        <div class="card-body pacientes-card-body">
            <form
                method="POST"
                id="form"
                action="{{ route('retornobuscapaciente') }}"
            >
                @csrf
                <div class="pacientes-search-box">
                    <div class="row align-items-end">
                        {{-- =================================================
                             CAMPO DE PESQUISA
                        ================================================== --}}
                        <div class="col-lg-8 col-md-8 col-12">
                            <div class="form-group mb-lg-0">
                                <label
                                    for="valor"
                                    class="pacientes-label"
                                >
                                    Nome do Paciente / CNS / CPF
                                </label>
                                <div class="pacientes-search-input">
                                    <i class="fas fa-search"></i>
                                    <input
                                        type="text"
                                        name="valor"
                                        id="valor"
                                        class="form-control"
                                        placeholder="Digite o nome, CNS ou CPF"
                                        value=""
                                        autocomplete="off"
                                    >
                                </div>
                            </div>
                        </div>

                        {{-- =================================================
                             BOTÃO
                        ================================================== --}}
                        <div class="col-lg-4 col-md-4 col-12">
                            <div class="form-group mb-0 pacientes-search-button-wrapper">
                                <button
                                    type="button"
                                    class="btn btn-primary pacientes-btn-pesquisar"
                                    id="consultar"
                                    name="consultar"
                                >
                                    <i class="fas fa-search mr-1"></i>
                                    Pesquisar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            {{-- =========================================================
                 AVISO PARA NOVO CADASTRO
            ========================================================== --}}
            <div class="pacientes-novo-aviso">
                <i class="fas fa-info-circle"></i>
                <span>
                    Para cadastrar um novo paciente, primeiro realize uma pesquisa.
                    O botão <strong>Novo Paciente</strong> será disponibilizado após a consulta.
                </span>
            </div>

            @isset($pacientes)
                <div class="pacientes-resultados">
                    <div class="pacientes-resultados-header">
                        <div>
                            <h4>
                                <i class="fas fa-list mr-2"></i>
                                Resultado da pesquisa
                            </h4>
                            <span>
                                Pacientes encontrados na pesquisa.
                            </span>
                        </div>
                        <span class="pacientes-resultados-badge">
                            <i class="fas fa-users mr-1"></i>
                            {{ count($pacientes) }}
                        </span>
                    </div>

                    <div class="table-responsive pacientes-table-wrapper">
                        <table
                            id="table-roles"
                            class="table table-hover pacientes-table"
                        >
                            <thead>
                                <tr>
                                    <th>
                                        CNS
                                    </th>
                                    <th>
                                        CPF
                                    </th>
                                    <th>
                                        Paciente
                                    </th>
                                    <th>
                                        Nascimento
                                    </th>
                                    <th>
                                        Mãe
                                    </th>
                                    <th class="text-center">
                                        Ação
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pacientes as $paciente)
                                    <tr
                                        data-widget="expandable-table"
                                        aria-expanded="false"
                                    >
                                        <td>
                                            <span class="pacientes-dado">
                                                <i class="fas fa-id-card mr-1"></i>
                                                {{ $paciente->cartaosus }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="pacientes-dado">
                                                <i class="fas fa-address-card mr-1"></i>
                                                {{ $paciente->cpf }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="paciente-nome">
                                                <span class="paciente-avatar">
                                                    <i class="fas fa-user"></i>
                                                </span>
                                                <span>
                                                    {{ $paciente->paciente }}
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="pacientes-dado">
                                                <i class="far fa-calendar-alt mr-1"></i>
                                                {{
                                                    \Carbon\Carbon::parse(
                                                        $paciente->datanascimento
                                                    )->format('d/m/Y')
                                                }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="pacientes-dado">
                                                <i class="fas fa-user-friends mr-1"></i>
                                                {{ $paciente->mae }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <a
                                                href="{{ route('pacientes.edit', $paciente->idpaciente) }}"
                                                class="btn btn-warning pacientes-btn-editar"
                                                title="Editar paciente"
                                            >
                                                <i class="fas fa-edit mr-1"></i>
                                                Editar
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="pacientes-acoes-resultados">
                        <a href="{{ route('pacientes.create') }}"
                           class="btn btn-success pacientes-btn-novo">
                            <i class="fas fa-user-plus mr-1"></i>
                            Novo Paciente
                        </a>
                    </div>
                </div>
            @endisset
        </div>
    </div>
@stop

@section('css')
    <style>
        /*
        |--------------------------------------------------------------------------
        | PADRÃO VISUAL SIS20
        | LISTAR PACIENTES
        |--------------------------------------------------------------------------
        */

        .pacientes-page-header {
            margin-bottom: 12px;
        }
        .pacientes-page-title {
            margin: 0;
            color: #172554;
            font-size: 24px;
            font-weight: 700;
            line-height: 1.2;
            text-transform: none;
        }
        .pacientes-page-title i {
            color: #0d6efd;
        }
        .pacientes-page-subtitle {
            margin-top: 4px;
            color: #64748b;
            font-size: 12px;
            line-height: 1.4;
        }

        .pacientes-card {
            margin-bottom: 0;
            border: 1px solid #dbe4ee !important;
            border-radius: 10px !important;
            overflow: hidden;
            background: #ffffff;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.06);
        }

        .pacientes-card-header {
            min-height: 58px;
            padding: 10px 14px !important;
            display: flex;
            align-items: center;
            background: linear-gradient(135deg, #f8fbff 0%, #eef5fc 100%);
            border-bottom: 1px solid #dbe4ee !important;
        }
        .pacientes-card-header-content {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .pacientes-card-icon {
            width: 36px;
            height: 36px;
            flex: 0 0 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            background: #e4efff;
            color: #0d6efd;
            font-size: 14px;
        }
        .pacientes-card-header .card-title {
            float: none !important;
            margin: 0 !important;
            color: #172554;
            font-size: 15px;
            font-weight: 700;
            line-height: 1.25;
        }
        .pacientes-card-description {
            display: block;
            margin-top: 2px;
            color: #64748b;
            font-size: 11px;
            line-height: 1.3;
        }

        .pacientes-card-body {
            padding: 14px 16px 16px !important;
        }

        .pacientes-search-box {
            padding: 14px;
            border: 1px solid #e0e7ef;
            border-radius: 8px;
            background: linear-gradient(135deg, #fbfdff, #f8fafc);
        }

        .pacientes-label {
            display: block;
            margin-bottom: 5px;
            color: #334155;
            font-size: 12px;
            font-weight: 700;
            line-height: 1.3;
        }

        .pacientes-search-input {
            position: relative;
            height: 39px;
        }
        .pacientes-search-input > i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            font-size: 12px;
            line-height: 1;
            pointer-events: none;
            transition: color 0.18s ease;
        }
        .pacientes-search-input .form-control {
            height: 39px;
            padding-left: 34px;
            padding-right: 10px;
            border: 1px solid #cbd7e3;
            border-radius: 7px;
            background: #ffffff;
            color: #1e293b;
            font-size: 12px;
            line-height: 1.4;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.025);
            transition: border-color 0.18s ease, box-shadow 0.18s ease;
        }
        .pacientes-search-input .form-control::placeholder {
            color: #94a3b8;
        }
        .pacientes-search-input .form-control:focus {
            border-color: #7fb0ee;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.08);
            outline: none;
        }
        .pacientes-search-input:focus-within > i {
            color: #0d6efd;
        }

        .pacientes-btn-pesquisar {
            min-width: 120px;
            min-height: 39px;
            padding: 7px 16px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }
        .pacientes-btn-pesquisar:hover {
            background-color: #0b5ed7;
            border-color: #0a58ca;
            transform: translateY(-1px);
            box-shadow: 0 5px 10px rgba(13, 110, 253, 0.20);
        }

        .pacientes-novo-aviso {
            margin-top: 10px;
            padding: 9px 12px;
            display: flex;
            align-items: center;
            gap: 8px;
            border: 1px solid #cfe2ff;
            border-radius: 7px;
            background: #f0f7ff;
            color: #475569;
            font-size: 11.5px;
            line-height: 1.4;
        }
        .pacientes-novo-aviso i {
            flex: 0 0 auto;
            color: #0d6efd;
            font-size: 13px;
        }
        .pacientes-novo-aviso strong {
            color: #172554;
            font-weight: 700;
        }

        .pacientes-resultados {
            margin-top: 14px;
            border: 1px solid #dbe4ee;
            border-radius: 8px;
            overflow: hidden;
            background: #ffffff;
        }

        .pacientes-resultados-header {
            min-height: 52px;
            padding: 9px 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }
        .pacientes-resultados-header h4 {
            margin: 0;
            color: #172554;
            font-size: 14px;
            font-weight: 700;
            line-height: 1.25;
        }
        .pacientes-resultados-header h4 i {
            color: #0d6efd;
        }
        .pacientes-resultados-header span {
            color: #64748b;
            font-size: 11px;
        }
        .pacientes-resultados-badge {
            min-width: 32px;
            height: 26px;
            padding: 4px 9px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            background: #e4efff;
            color: #0d6efd !important;
            font-size: 11px !important;
            font-weight: 700;
        }

        .pacientes-table-wrapper {
            width: 100%;
        }
        .pacientes-table {
            width: 100%;
            margin: 0;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 12.5px;
        }
        .pacientes-table thead th {
            padding: 8px 9px;
            color: #334155;
            background: #eef4f9;
            border: 0;
            border-bottom: 1px solid #dbe4ee;
            font-size: 11.5px;
            font-weight: 700;
            line-height: 1.3;
            white-space: nowrap;
        }
        .pacientes-table tbody td {
            padding: 8px 9px;
            vertical-align: middle;
            color: #334155;
            border-top: 1px solid #edf2f7;
        }
        .pacientes-table tbody tr:hover {
            background: #f5f9ff;
            box-shadow: inset 3px 0 0 #0d6efd;
        }
        .pacientes-table tbody tr:hover td {
            color: #1e293b;
        }

        .pacientes-dado {
            display: inline-flex;
            align-items: center;
            color: #475569;
        }
        .pacientes-dado i {
            color: #64748b;
            font-size: 11px;
        }
        .pacientes-table tbody tr:hover .pacientes-dado i {
            color: #0d6efd;
            transform: scale(1.08);
        }

        .paciente-nome {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #1e293b;
            font-weight: 600;
        }
        .paciente-avatar {
            width: 28px;
            height: 28px;
            flex: 0 0 28px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 7px;
            background: #e4efff;
            color: #0d6efd;
            font-size: 11px;
        }

        .pacientes-btn-editar {
            min-width: 78px;
            min-height: 32px;
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .pacientes-acoes-resultados {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            padding: 10px 12px;
            border-top: 1px solid #edf2f7;
            background: #ffffff;
        }
        .pacientes-btn-novo {
            min-width: 135px;
            min-height: 34px;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 11.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        @media (max-width: 767.98px) {
            .pacientes-page-title {
                font-size: 21px;
            }
            .pacientes-card-body {
                padding: 10px !important;
            }
            .pacientes-search-box {
                padding: 11px;
            }
            .pacientes-search-button-wrapper {
                margin-top: 10px;
            }
            .pacientes-btn-pesquisar {
                width: 100%;
            }
            .pacientes-acoes-resultados {
                padding: 10px;
            }
            .pacientes-btn-novo {
                width: 100%;
            }
        }
    </style>
@stop

@section('js')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            $('#consultar').click(function(e) {
                e.preventDefault();
                var erro = '';
                if ($("#valor").val() == '') {
                    erro += '- Preencha o campo para pesquisa <br>';
                }
                if (erro) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Erro',
                        text: 'Preencha os campo de pesquisa.',
                        html: erro
                    });
                }
                if (erro == '') {
                    $('#form').submit();
                }
            });
        });
    </script>
@stop