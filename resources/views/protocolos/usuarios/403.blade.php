@extends('adminlte::page')

@section('title', 'Acesso não autorizado')

@section('content_header')

    <h1 style="font-size:24px;font-weight:600;margin:0;">Acesso não autorizado</h1>

@stop


@section('content')

<div class="sis20-403">
<div class="card card-danger">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-lock mr-1"></i>

            Acesso restrito

        </h3>

    </div>


    <div class="card-body text-center">

        <div class="mb-4">

            <i
                class="fas fa-user-lock text-danger lock-icon"
            ></i>

        </div>


        <h4>
            Você não possui permissão para acessar a Central de Protocolos.
        </h4>


        <p class="text-muted">

            Solicite ao administrador do sistema a liberação do
            acesso aos Protocolos.

        </p>


        <a
            href="javascript:history.back();"
            class="btn btn-secondary"
        >
            <i class="fas fa-arrow-left mr-1"></i>
            Voltar
        </a>

    </div>

</div>
</div>

@stop

@section('css')
<style>
    .sis20-403 {
        max-width: 720px;
        margin: 20px auto 0;
    }

    .sis20-403 .card {
        border: 1px solid #e1e6ed;
        border-top: 2px solid #dc3545;
        border-radius: 9px;
        box-shadow: 0 3px 12px rgba(15,45,80,.07);
        overflow: hidden;
    }

    .sis20-403 .card-header {
        min-height: 48px;
        padding: 10px 14px;
        display: flex;
        align-items: center;
        background: #fff;
        border-bottom: 1px solid #edf0f4;
    }

    .sis20-403 .card-title {
        margin: 0;
        font-size: 15px;
        font-weight: 700;
        color: #172033;
    }

    .sis20-403 .card-body {
        padding: 24px 20px 20px;
    }

    .sis20-403 .lock-icon {
        width: 58px;
        height: 58px;
        margin: 0 auto 14px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(220,53,69,.09);
        color: #dc3545;
        font-size: 25px;
    }

    .sis20-403 h4 {
        margin: 0 0 8px;
        font-size: 16px;
        line-height: 1.4;
        font-weight: 600;
        color: #263449;
    }

    .sis20-403 p {
        margin: 0 auto 16px;
        max-width: 570px;
        font-size: 12px;
        line-height: 1.55;
        color: #6c757d;
    }

    .sis20-403 .btn {
        font-size: 12px;
        padding: 7px 12px;
        border-radius: 6px;
    }

    .sis20-403 .btn i {
        font-size: 12px;
    }

    @media (max-width: 767.98px) {

        .sis20-403 {
            margin-top: 10px;
        }

        .sis20-403 .card-body {
            padding: 20px 14px 16px;
        }

        .sis20-403 h4 {
            font-size: 14px;
        }

    }
</style>
@stop