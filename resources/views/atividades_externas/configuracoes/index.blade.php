
@extends('adminlte::page')

@section('title', 'Configurações de Prazos')

@section('content_header')
    <div class="sis20-page-header">
        <div class="d-flex align-items-center">
            <div class="sis20-header-icon">
                <i class="fas fa-calendar-alt"></i>
            </div>

            <div>
                <h1>Configurações de Prazos</h1>
                <p>Gerencie os limites de cadastro, edição e exclusão das atividades externas.</p>
            </div>
        </div>

        <a href="{{ route('atividades_externas.permissao.index') }}"
           class="btn sis20-btn-back">
            <i class="fas fa-arrow-left mr-2"></i>
            Voltar
        </a>
    </div>
@stop

@section('content')

    <div class="sis20-config-container">

        <div class="row">

            <div class="col-lg-8">

                <div class="card sis20-card">

                    <div class="sis20-card-header">
                        <div class="d-flex align-items-center">
                            <div class="sis20-card-icon">
                                <i class="fas fa-sliders-h"></i>
                            </div>

                            <div>
                                <h3>Parâmetros dos prazos</h3>
                                <span>Personalize as regras de funcionamento</span>
                            </div>
                        </div>

                        <span class="sis20-status">
                            <i class="fas fa-circle"></i>
                            Configuração
                        </span>
                    </div>

                    <form method="POST"
                          action="{{ route('atividades_externas.configuracoes.update') }}">

                        @csrf
                        @method('PUT')

                        <div class="card-body sis20-card-body">

                            @if(session('success'))
                                <div class="alert alert-success sis20-alert">
                                    <i class="fas fa-check-circle mr-2"></i>
                                    {{ session('success') }}
                                </div>
                            @endif

                            @if($errors->any())
                                <div class="alert alert-danger sis20-alert">
                                    <i class="fas fa-exclamation-circle mr-2"></i>
                                    <strong>Verifique os campos informados:</strong>

                                    <ul class="mb-0 mt-2">
                                        @foreach($errors->all() as $erro)
                                            <li>{{ $erro }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            {{-- CADASTRO RETROATIVO --}}
                            <div class="sis20-setting">

                                <div class="sis20-setting-heading">
                                    <div class="sis20-setting-icon icon-blue">
                                        <i class="fas fa-history"></i>
                                    </div>

                                    <div>
                                        <label for="dias_cadastro_retroativo">
                                            Prazo para cadastro retroativo
                                        </label>
                                        <small>
                                            Define o limite de dias anteriores para registrar uma atividade.
                                        </small>
                                    </div>
                                </div>

                                <div class="input-group sis20-input-group">
                                    <input
                                        type="number"
                                        name="dias_cadastro_retroativo"
                                        id="dias_cadastro_retroativo"
                                        class="form-control"
                                        min="0"
                                        max="365"
                                        step="1"
                                        value="{{ old('dias_cadastro_retroativo', $configuracao->dias_cadastro_retroativo) }}"
                                        required
                                    >

                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                            <i class="far fa-calendar-alt mr-2"></i>
                                            Dias corridos
                                        </span>
                                    </div>
                                </div>

                                <div class="sis20-field-hint">
                                    <i class="fas fa-info-circle"></i>
                                    A contagem considera todos os dias, inclusive sábados e domingos.
                                </div>

                            </div>

                            <div class="sis20-divider"></div>

                            {{-- EDIÇÃO --}}
                            <div class="sis20-setting">

                                <div class="sis20-setting-heading">
                                    <div class="sis20-setting-icon icon-purple">
                                        <i class="fas fa-edit"></i>
                                    </div>

                                    <div>
                                        <label for="dias_edicao">
                                            Prazo para edição
                                        </label>
                                        <small>
                                            Define até quando uma atividade poderá ser alterada.
                                        </small>
                                    </div>
                                </div>

                                <div class="input-group sis20-input-group">
                                    <input
                                        type="number"
                                        name="dias_edicao"
                                        id="dias_edicao"
                                        class="form-control"
                                        min="0"
                                        max="365"
                                        step="1"
                                        value="{{ old('dias_edicao', $configuracao->dias_edicao) }}"
                                        required
                                    >

                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                            <i class="far fa-calendar-check mr-2"></i>
                                            Dias úteis
                                        </span>
                                    </div>
                                </div>

                                <div class="sis20-field-hint">
                                    <i class="fas fa-info-circle"></i>
                                    Sábados, domingos e feriados cadastrados não são contabilizados.
                                </div>

                            </div>

                            <div class="sis20-divider"></div>

                            {{-- EXCLUSÃO --}}
                            <div class="sis20-setting">

                                <div class="sis20-setting-heading">
                                    <div class="sis20-setting-icon icon-red">
                                        <i class="fas fa-trash-alt"></i>
                                    </div>

                                    <div>
                                        <label for="dias_exclusao">
                                            Prazo para exclusão
                                        </label>
                                        <small>
                                            Define o limite de tempo para excluir uma atividade.
                                        </small>
                                    </div>
                                </div>

                                <div class="input-group sis20-input-group">
                                    <input
                                        type="number"
                                        name="dias_exclusao"
                                        id="dias_exclusao"
                                        class="form-control"
                                        min="0"
                                        max="365"
                                        step="1"
                                        value="{{ old('dias_exclusao', $configuracao->dias_exclusao) }}"
                                        required
                                    >

                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                            <i class="far fa-calendar-check mr-2"></i>
                                            Dias úteis
                                        </span>
                                    </div>
                                </div>

                                <div class="sis20-field-hint">
                                    <i class="fas fa-info-circle"></i>
                                    A exclusão continua sendo lógica (soft delete).
                                </div>

                            </div>

                        </div>

                        <div class="sis20-card-footer">
                            <span class="sis20-footer-info">
                                <i class="fas fa-shield-alt mr-1"></i>
                                As alterações serão aplicadas após salvar.
                            </span>

                            <button type="submit" class="btn sis20-btn-save">
                                <i class="fas fa-save mr-2"></i>
                                Salvar configurações
                            </button>
                        </div>

                    </form>
                </div>

            </div>

            {{-- PAINEL INFORMATIVO --}}
            <div class="col-lg-4">

                <div class="sis20-info-card">

                    <div class="sis20-info-header">
                        <div class="sis20-info-icon">
                            <i class="fas fa-lightbulb"></i>
                        </div>

                        <div>
                            <h4>Como funciona</h4>
                            <span>Entenda as regras dos prazos</span>
                        </div>
                    </div>

                    <div class="sis20-info-content">

                        <div class="sis20-info-item">
                            <div class="sis20-info-item-icon">
                                <i class="fas fa-history"></i>
                            </div>

                            <div>
                                <strong>Cadastro retroativo</strong>
                                <p>Considera dias corridos para permitir registros de atividades anteriores.</p>
                                <span class="sis20-info-tag tag-blue">Dias corridos</span>
                            </div>
                        </div>

                        <div class="sis20-info-item">
                            <div class="sis20-info-item-icon">
                                <i class="fas fa-edit"></i>
                            </div>

                            <div>
                                <strong>Edição e exclusão</strong>
                                <p>Consideram dias úteis. Finais de semana e feriados cadastrados ficam fora da contagem.</p>
                                <span class="sis20-info-tag tag-purple">Dias úteis</span>
                            </div>
                        </div>

                        <div class="sis20-info-item">
                            <div class="sis20-info-item-icon">
                                <i class="fas fa-calendar-day"></i>
                            </div>

                            <div>
                                <strong>Valor zero</strong>
                                <p>Informe 0 para permitir somente a data da atividade, sem dias adicionais após ela.</p>
                                <span class="sis20-info-tag tag-green">Regra especial</span>
                            </div>
                        </div>

                    </div>

                    <div class="sis20-info-footer">
                        <i class="fas fa-shield-alt"></i>
                        <span>As regras respeitam os parâmetros definidos pelo sistema.</span>
                    </div>

                </div>

                <div class="sis20-tip-card">
                    <div class="sis20-tip-icon">
                        <i class="fas fa-lightbulb"></i>
                    </div>

                    <div>
                        <strong>Dica de configuração</strong>
                        <p>
                            Revise os prazos periodicamente para manter as regras alinhadas às necessidades da unidade.
                        </p>
                    </div>
                </div>

            </div>

        </div>
    </div>

@stop

@section('css')
<style>
    .sis20-page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 22px;
    }

    .sis20-page-header h1 {
        font-size: 24px;
        font-weight: 700;
        color: #263445;
        margin: 0 0 5px;
    }

    .sis20-page-header p {
        font-size: 12px;
        color: #64748b;
        margin: 0;
    }

    .sis20-header-icon {
        width: 48px;
        height: 48px;
        border-radius: 13px;
        background: linear-gradient(135deg, #0ea5b7, #2563eb);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
        margin-right: 14px;
        box-shadow: 0 5px 14px rgba(14, 165, 183, .22);
    }

    .sis20-btn-back {
        background: #64748b;
        color: #fff;
        border: 0;
        border-radius: 8px;
        padding: 9px 17px;
        font-size: 13px;
        font-weight: 600;
        transition: all .2s ease;
    }

    .sis20-btn-back:hover {
        background: #475569;
        color: #fff;
        transform: translateY(-1px);
    }

    .sis20-config-container {
        padding-bottom: 20px;
    }

    .sis20-card {
        border: 1px solid #e5edf3;
        border-radius: 13px;
        box-shadow: 0 4px 18px rgba(31, 55, 78, .055);
        overflow: hidden;
        background: #fff;
    }

    .sis20-card-header {
        padding: 18px 21px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        border-bottom: 1px solid #edf1f5;
        border-top: 3px solid #12a6b8;
        background: linear-gradient(110deg, #fff, #f8fcfd);
    }

    .sis20-card-icon {
        width: 39px;
        height: 39px;
        border-radius: 10px;
        background: #e5f7fa;
        color: #0891a5;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        margin-right: 12px;
    }

    .sis20-card-header h3 {
        font-size: 15px;
        font-weight: 700;
        color: #263445;
        margin: 0 0 3px;
    }

    .sis20-card-header span {
        font-size: 11px;
        color: #94a3b8;
    }

    .sis20-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        background: #ecfdf5;
        color: #059669;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
    }

    .sis20-status i {
        font-size: 7px;
    }

    .sis20-card-body {
        padding: 23px;
    }

    .sis20-setting-heading {
        display: flex;
        align-items: center;
        margin-bottom: 16px;
    }

    .sis20-setting-icon {
        width: 39px;
        height: 39px;
        min-width: 39px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        margin-right: 12px;
    }

    .icon-blue {
        color: #2563eb;
        background: #eff6ff;
    }

    .icon-purple {
        color: #7c3aed;
        background: #f5f3ff;
    }

    .icon-red {
        color: #dc2626;
        background: #fef2f2;
    }

    .sis20-setting-heading label {
        display: block;
        color: #334155;
        font-size: 13px;
        font-weight: 700;
        margin: 0 0 3px;
    }

    .sis20-setting-heading small {
        display: block;
        color: #94a3b8;
        font-size: 11px;
    }

    .sis20-input-group .form-control {
        height: 43px;
        border: 1px solid #dce5ed;
        border-radius: 8px 0 0 8px;
        color: #263445;
        font-size: 15px;
        font-weight: 600;
        padding-left: 13px;
        box-shadow: none;
    }

    .sis20-input-group .form-control:focus {
        border-color: #0ea5b7;
        box-shadow: 0 0 0 3px rgba(14, 165, 183, .10);
        z-index: 2;
    }

    .sis20-input-group .input-group-text {
        min-width: 125px;
        justify-content: center;
        background: #f1f5f9;
        color: #64748b;
        border: 1px solid #dce5ed;
        border-radius: 0 8px 8px 0;
        font-size: 11px;
        font-weight: 600;
    }

    .sis20-field-hint {
        margin-top: 9px;
        color: #94a3b8;
        font-size: 10px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .sis20-field-hint i {
        color: #0ea5b7;
    }

    .sis20-divider {
        border-top: 1px solid #edf1f5;
        margin: 22px 0;
    }

    .sis20-card-footer {
        padding: 16px 23px;
        background: #f8fafc;
        border-top: 1px solid #edf1f5;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }

    .sis20-footer-info {
        color: #94a3b8;
        font-size: 10px;
    }

    .sis20-footer-info i {
        color: #0ea5b7;
    }

    .sis20-btn-save {
        background: linear-gradient(135deg, #0d9488, #16a34a);
        border: 0;
        color: #fff;
        padding: 11px 20px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        box-shadow: 0 4px 10px rgba(22, 163, 74, .16);
        transition: all .2s ease;
    }

    .sis20-btn-save:hover {
        background: linear-gradient(135deg, #0f766e, #15803d);
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 6px 14px rgba(22, 163, 74, .23);
    }

    .sis20-alert {
        border-radius: 8px;
        font-size: 12px;
    }

    .sis20-info-card {
        background: #fff;
        border: 1px solid #e5edf3;
        border-radius: 13px;
        box-shadow: 0 4px 18px rgba(31, 55, 78, .055);
        overflow: hidden;
    }

    .sis20-info-header {
        padding: 19px;
        display: flex;
        align-items: center;
        background: linear-gradient(120deg, #f0fbfd, #f8fafc);
        border-bottom: 1px solid #edf1f5;
    }

    .sis20-info-icon {
        width: 39px;
        height: 39px;
        border-radius: 10px;
        background: #dff7fa;
        color: #0891a5;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        margin-right: 11px;
    }

    .sis20-info-header h4 {
        color: #263445;
        font-size: 14px;
        font-weight: 700;
        margin: 0 0 3px;
    }

    .sis20-info-header span {
        color: #94a3b8;
        font-size: 10px;
    }

    .sis20-info-content {
        padding: 19px;
    }

    .sis20-info-item {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        margin-bottom: 21px;
    }

    .sis20-info-item:last-child {
        margin-bottom: 0;
    }

    .sis20-info-item-icon {
        width: 32px;
        height: 32px;
        min-width: 32px;
        border-radius: 9px;
        background: #f1f5f9;
        color: #64748b;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
    }

    .sis20-info-item strong {
        display: block;
        color: #334155;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .sis20-info-item p {
        color: #64748b;
        font-size: 11px;
        line-height: 1.6;
        margin: 0 0 8px;
    }

    .sis20-info-tag {
        display: inline-block;
        padding: 4px 9px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 700;
    }

    .tag-blue {
        background: #eff6ff;
        color: #2563eb;
    }

    .tag-purple {
        background: #f5f3ff;
        color: #7c3aed;
    }

    .tag-green {
        background: #ecfdf5;
        color: #059669;
    }

    .sis20-info-footer {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 13px 18px;
        background: #f8fafc;
        border-top: 1px solid #edf1f5;
        color: #64748b;
        font-size: 10px;
        line-height: 1.5;
    }

    .sis20-info-footer i {
        color: #0ea5b7;
        font-size: 14px;
    }

    .sis20-tip-card {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 16px;
        margin-top: 16px;
        border: 1px solid #dbeafe;
        border-radius: 11px;
        background: linear-gradient(120deg, #eff6ff, #f8fafc);
    }

    .sis20-tip-icon {
        width: 32px;
        height: 32px;
        min-width: 32px;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #2563eb;
        background: #dbeafe;
    }

    .sis20-tip-card strong {
        display: block;
        color: #334155;
        font-size: 11px;
        margin-bottom: 5px;
    }

    .sis20-tip-card p {
        color: #64748b;
        font-size: 10px;
        line-height: 1.6;
        margin: 0;
    }

    @media (max-width: 767.98px) {
        .sis20-page-header {
            align-items: flex-start;
        }

        .sis20-page-header h1 {
            font-size: 20px;
        }

        .sis20-btn-back {
            margin-left: 60px;
        }

        .sis20-card-body {
            padding: 17px;
        }

        .sis20-card-header {
            padding: 15px;
        }

        .sis20-status {
            display: none;
        }

        .sis20-card-footer {
            padding: 15px;
        }

        .sis20-footer-info {
            width: 100%;
        }

        .sis20-btn-save {
            width: 100%;
        }

        .sis20-info-card {
            margin-top: 8px;
        }
    }
</style>
@stop
