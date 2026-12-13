
@extends('adminlte::page')

@section('title', 'Acesso não autorizado')

@section('content_header')
@stop

@section('content')
<style>
    .sis20-error-wrapper {
        min-height: 72vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 25px 15px;
    }

    .sis20-error-card {
        width: 100%;
        max-width: 760px;
        background: #fff;
        border: 1px solid #e5eaf1;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 8px 30px rgba(30, 55, 90, .07);
    }

    .sis20-error-top {
        height: 6px;
        background: linear-gradient(90deg, #0879cf, #36a3e8);
    }

    .sis20-error-content {
        padding: 55px 35px 45px;
        text-align: center;
    }

    .sis20-error-icon {
        width: 105px;
        height: 105px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 25px;
        border-radius: 50%;
        background: #edf5ff;
        color: #1683d8;
        font-size: 43px;
    }

    .sis20-error-code {
        display: inline-block;
        padding: 6px 15px;
        margin-bottom: 17px;
        border-radius: 30px;
        background: #fff3df;
        color: #b7791f;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1px;
    }

    .sis20-error-title {
        color: #24364b;
        font-size: 27px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .sis20-error-description {
        color: #64748b;
        font-size: 15px;
        line-height: 1.7;
        max-width: 550px;
        margin: 0 auto;
    }

    .sis20-error-footer {
        padding: 22px 25px;
        background: #f8fafc;
        border-top: 1px solid #edf0f4;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }

    .sis20-error-brand {
        color: #64748b;
        font-size: 12px;
        font-weight: 600;
    }

    .sis20-error-brand i {
        color: #1683d8;
        margin-right: 6px;
    }

    .sis20-error-actions {
        display: flex;
        justify-content: center;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 32px;
    }

    .sis20-error-actions .btn {
        border-radius: 7px;
        padding: 10px 22px;
        font-weight: 600;
        font-size: 13px;
    }

    .sis20-btn-home {
        background: #1683d8;
        border-color: #1683d8;
        color: #fff;
    }

    .sis20-btn-home:hover {
        background: #086db8;
        border-color: #086db8;
        color: #fff;
    }

    @media (max-width: 576px) {
        .sis20-error-content {
            padding: 40px 20px;
        }

        .sis20-error-title {
            font-size: 22px;
        }

        .sis20-error-footer {
            justify-content: center;
            text-align: center;
        }
    }
</style>

<div class="sis20-error-wrapper">
    <div class="sis20-error-card">

        <div class="sis20-error-top"></div>

        <div class="sis20-error-content">

            <div class="sis20-error-icon">
                <i class="fas fa-shield-alt"></i>
            </div>

            <div class="sis20-error-code">
                <i class="fas fa-lock mr-1"></i>
                ERRO 403
            </div>

            <h1 class="sis20-error-title">
                Acesso não autorizado
            </h1>

            <p class="sis20-error-description">
                Você não possui permissão para acessar esta página
                ou executar esta operação no módulo Kanban.
            </p>

            <p class="text-muted small mt-2 mb-0">
                Entre em contato com o responsável pela administração
                do sistema caso precise de orientação.
            </p>

            <div class="sis20-error-actions">

                <button type="button"
                        class="btn btn-outline-secondary"
                        onclick="voltarPagina()">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Voltar
                </button>

                <a href="{{ url('/') }}"
                   class="btn sis20-btn-home">
                    <i class="fas fa-home mr-2"></i>
                    Ir para o início
                </a>

            </div>

        </div>

        <div class="sis20-error-footer">
            <div class="sis20-error-brand">
                <i class="fas fa-layer-group"></i>
                SIS20 | Sistema Integrado de Saúde
            </div>

            <div class="text-muted small">
                <i class="fas fa-shield-alt mr-1"></i>
                Módulo Kanban
            </div>
        </div>

    </div>
</div>
@stop

@section('js')
<script>
    function voltarPagina() {
        if (window.history.length > 1) {
            window.history.back();
        } else {
            window.location.href = "{{ url('/kanban/quadros') }}";
        }
    }
</script>
@stop
