@extends('adminlte::page')

@section('title', 'Cadastrar Novo Cargo')

@section('content_header')
    <div class="page-header-compact">
        <div>
            <h1>
                <i class="fas fa-user-tag text-primary mr-2"></i>
                Cadastrar Novo Cargo
            </h1>
            <div class="page-subtitle">Cadastre um cargo e associe as permissões disponíveis.</div>
        </div>
    </div>
@stop

@section('content')
    <div class="card role-card shadow-sm">
        <div class="card-header role-card-header">
            <h3 class="card-title mb-0">
                <i class="fas fa-user-shield mr-2 text-primary"></i>
                Dados do Cargo
            </h3>
        </div>

        <form action="{{ route('roles.store') }}" method="POST">
            @csrf

            <div class="card-body">
                <div class="form-group mb-4">
                    <label for="name">Nome do Cargo:</label>
                    <input type="text" name="name" id="name" class="form-control" placeholder="Ex: Editor">
                </div>

                <div class="permission-section">
                    <div class="permission-section-title">
                        <i class="fas fa-key text-primary mr-2"></i>
                        <span>Permissões Associadas</span>
                    </div>

                    <div class="row">
                        @foreach($permissions as $permission)
                            <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-2">
                                <div class="permission-item">
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input"
                                               type="checkbox"
                                               name="permissions[]"
                                               id="p{{$permission->id}}"
                                               value="{{$permission->id}}">
                                        <label for="p{{$permission->id}}" class="custom-control-label">
                                            {{ $permission->name }}
                                        </label>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="card-footer role-card-footer">
                <a href="{{ route('roles.index') }}" class="btn btn-secondary btn-role">
                    <i class="fas fa-times mr-1"></i> Cancelar
                </a>

                <button type="submit" class="btn btn-primary btn-role">
                    <i class="fas fa-plus mr-1"></i> Novo Registro
                </button>
            </div>
        </form>
    </div>
@stop

@section('css')
<style>
    .page-header-compact {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 14px;
    }

    .page-header-compact h1 {
        margin: 0;
        font-size: 24px;
        font-weight: 500;
        line-height: 1.2;
    }

    .page-subtitle {
        margin-top: 3px;
        font-size: 12px;
        color: #6c757d;
    }

    .role-card {
        border-radius: 7px;
        border: 0;
        overflow: hidden;
    }

    .role-card-header {
        padding: 11px 15px;
        background: #fff;
        border-top: 3px solid #007bff;
        border-bottom: 1px solid #e9ecef;
    }

    .role-card-header .card-title {
        font-size: 15px;
        font-weight: 600;
    }

    .role-card .card-body {
        padding: 16px;
    }

    .role-card label {
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .role-card .form-control {
        height: 38px;
        padding: 7px 10px;
        font-size: 12px;
        border-radius: 5px;
    }

    .permission-section {
        padding-top: 14px;
        border-top: 1px solid #e9ecef;
    }

    .permission-section-title {
        margin-bottom: 12px;
        font-size: 15px;
        font-weight: 600;
        color: #343a40;
    }

    .permission-item {
        min-height: 34px;
        padding: 7px 9px;
        border: 1px solid #e9ecef;
        border-radius: 5px;
        background: #f8f9fa;
        transition: background .15s ease, border-color .15s ease;
    }

    .permission-item:hover {
        background: #fff;
        border-color: #ced4da;
    }

    .permission-item .custom-control-label {
        font-size: 12px;
        font-weight: 400;
        line-height: 18px;
        cursor: pointer;
    }

    .role-card-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 15px;
        background: #f8f9fa;
        border-top: 1px solid #e9ecef;
    }

    .btn-role {
        font-size: 12px;
        padding: 6px 12px;
        min-height: 34px;
        border-radius: 5px;
    }

    @media (max-width: 576px) {
        .page-header-compact h1 {
            font-size: 22px;
        }

        .role-card .card-body {
            padding: 13px;
        }

        .role-card-footer {
            gap: 8px;
        }

        .btn-role {
            flex: 1;
        }
    }
</style>
@stop
