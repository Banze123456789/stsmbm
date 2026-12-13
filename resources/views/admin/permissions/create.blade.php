@extends('adminlte::page')

@section('title', 'Criar Permissão')

@section('content_header')
    <div class="page-header-compact">
        <div>
            <h1><i class="fas fa-key mr-2 text-primary"></i>Cadastrar Nova Permissão</h1>
            <div class="page-subtitle">Cadastre uma nova permissão para utilização no sistema.</div>
        </div>
    </div>
@stop

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card permission-card shadow-sm">
            <div class="card-header permission-card-header">
                <div class="permission-header-icon">
                    <i class="fas fa-key"></i>
                </div>
                <div>
                    <h3 class="card-title mb-0">Dados da Permissão</h3>
                    <div class="permission-header-description">Informe o nome que identificará esta permissão.</div>
                </div>
            </div>
            
            <form action="{{ route('admin.permissions.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="form-group mb-0">
                        <label for="name">Nome da Permissão</label>
                        <div class="input-icon-wrap">
                            <i class="fas fa-tag"></i>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" id="name" placeholder="Ex: editar-usuarios" value="{{ old('name') }}">
                        </div>
                        @error('name')
                            <span class="error invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="card-footer permission-card-footer">
                    <a href="{{ route('admin.permissions.index') }}" class="btn btn-secondary btn-permission">
                        <i class="fas fa-times mr-1"></i> Cancelar
                    </a>
                    <button type="submit" class="btn btn-primary btn-permission">
                        <i class="fas fa-save mr-1"></i> Salvar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@stop
@section('css')
<style>
    .page-header-compact {
        margin-bottom: 14px;
    }

    .page-header-compact h1 {
        margin: 0;
        font-size: 24px;
        font-weight: 500;
        line-height: 1.2;
        color: #212529;
    }

    .page-header-compact h1 i {
        font-size: 20px;
    }

    .page-subtitle {
        margin-top: 4px;
        font-size: 12px;
        color: #6c757d;
    }

    .permission-card {
        border: 1px solid #e3e7eb;
        border-radius: 9px;
        overflow: hidden;
        background: #fff;
    }

    .permission-card-header {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 12px 16px;
        background: linear-gradient(135deg, #f8fbff 0%, #fff 75%);
        border-top: 3px solid #007bff;
        border-bottom: 1px solid #e6e9ed;
    }

    .permission-header-icon {
        width: 34px;
        height: 34px;
        flex: 0 0 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        background: #eaf3ff;
        color: #007bff;
        font-size: 14px;
    }

    .permission-card-header .card-title {
        font-size: 15px;
        font-weight: 600;
        color: #343a40;
    }

    .permission-header-description {
        margin-top: 2px;
        font-size: 11px;
        color: #6c757d;
    }

    .permission-card .card-body {
        padding: 16px;
    }

    .permission-card label {
        margin-bottom: 5px;
        font-size: 12px;
        font-weight: 600;
        color: #343a40;
    }

    .input-icon-wrap {
        position: relative;
    }

    .input-icon-wrap > i {
        position: absolute;
        left: 11px;
        top: 50%;
        z-index: 2;
        transform: translateY(-50%);
        color: #8b96a3;
        font-size: 12px;
        pointer-events: none;
    }

    .permission-card .form-control {
        height: 38px;
        padding: 7px 10px 7px 32px;
        font-size: 12px;
        border-radius: 6px;
        border-color: #d8dde3;
        box-shadow: none;
    }

    .permission-card .form-control:focus {
        border-color: #80bdff;
        box-shadow: 0 0 0 .12rem rgba(0,123,255,.10);
    }

    .permission-card .invalid-feedback {
        font-size: 11px;
    }

    .permission-card-footer {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        padding: 10px 15px;
        background: #f8f9fa;
        border-top: 1px solid #e5e8eb;
    }

    .btn-permission {
        min-height: 34px;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
    }

    .btn-permission i {
        font-size: 11px;
    }

    @media (max-width: 576px) {
        .page-header-compact h1 {
            font-size: 22px;
        }

        .permission-card .card-body {
            padding: 13px;
        }

        .permission-card-footer {
            flex-direction: column-reverse;
        }

        .btn-permission {
            width: 100%;
        }
    }
</style>
@stop
