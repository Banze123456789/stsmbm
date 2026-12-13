@extends('adminlte::page')

@section('title', 'Editar Cargo')

@section('content_header')
    <div class="page-header-compact">
        <div>
            <h1>
                <i class="fas fa-user-edit text-primary mr-2"></i>
                Editar Cargo: {{ $role->name }}
            </h1>
            <div class="page-subtitle">Atualize o nome do cargo e suas permissões associadas.</div>
        </div>
    </div>
@stop

@section('content')
    <div class="card role-card shadow-sm">
        <div class="card-header role-card-header">
            <div class="role-header-icon">
                <i class="fas fa-user-shield"></i>
            </div>
            <div class="role-header-content">
                <h3 class="card-title mb-0">Dados do Cargo</h3>
                <div class="role-header-description">Atualize os dados e as permissões associadas ao cargo.</div>
            </div>
        </div>

        <form id="form_gravar" method="POST" action="{{ route('roles.update', $role->id) }}">
            @csrf
            @method('PUT')

            <div class="card-body">
                <div class="form-group mb-3">
                    <label for="name">Nome do Cargo:</label>
                    <div class="input-icon-wrap">
                        <i class="fas fa-id-badge"></i>
                        <input type="text"
                               name="name"
                               id="name"
                               class="form-control"
                               placeholder="Ex: Editor"
                               value="{{ $role->name }}">
                    </div>
                </div>

                <div class="permission-section">
                    <div class="permission-section-title">
                        <div>
                            <i class="fas fa-key text-primary mr-2"></i>
                            <span>Permissões Associadas</span>
                        </div>
                        <span class="permission-hint">Permissões atualmente atribuídas ao cargo</span>
                    </div>

                    <div class="row">
                        @foreach($permissions as $permission)
                            <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-2">
                                <div class="permission-item">
                                    <span class="permission-dot"></span>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input"
                                               type="checkbox"
                                               name="permissions[]"
                                               id="perm_{{ $permission->id }}"
                                               value="{{ $permission->id }}"
                                               {{ in_array($permission->id, $rolePermissions) ? 'checked' : '' }}>
                                        <label for="perm_{{ $permission->id }}" class="custom-control-label">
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

                <button type="button" id="salvar_cargo" class="btn btn-success btn-role">
                    <i class="fas fa-save mr-1"></i> Salvar Alterações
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

    .role-card {
        border: 1px solid #e3e7eb;
        border-radius: 9px;
        overflow: hidden;
        background: #fff;
    }

    .role-card-header {
        position: relative;
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 12px 16px;
        background: linear-gradient(135deg, #f8fbff 0%, #ffffff 75%);
        border-top: 3px solid #007bff;
        border-bottom: 1px solid #e6e9ed;
    }

    .role-header-icon {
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

    .role-header-content {
        min-width: 0;
    }

    .role-card-header .card-title {
        font-size: 15px;
        font-weight: 600;
        color: #343a40;
    }

    .role-header-description {
        margin-top: 2px;
        font-size: 11px;
        color: #6c757d;
    }

    .role-card .card-body {
        padding: 16px;
    }

    .role-card label {
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 5px;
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

    .role-card .form-control {
        height: 38px;
        padding: 7px 10px 7px 32px;
        font-size: 12px;
        border-radius: 6px;
        border-color: #d8dde3;
        box-shadow: none;
    }

    .role-card .form-control:focus {
        border-color: #80bdff;
        box-shadow: 0 0 0 .12rem rgba(0,123,255,.10);
    }

    .permission-section {
        margin-top: 14px;
        padding: 13px 0 0;
        border-top: 1px solid #e9ecef;
    }

    .permission-section-title {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 11px;
        font-size: 15px;
        font-weight: 600;
        color: #343a40;
    }

    .permission-hint {
        font-size: 11px;
        font-weight: 400;
        color: #6c757d;
    }

    .permission-item {
        position: relative;
        min-height: 34px;
        padding: 7px 9px 7px 11px;
        border: 1px solid #e4e8ec;
        border-radius: 6px;
        background: #fbfcfd;
        transition: all .15s ease;
    }

    .permission-item:hover {
        background: #fff;
        border-color: #b8c9dc;
        box-shadow: 0 2px 7px rgba(0,0,0,.05);
        transform: translateY(-1px);
    }

    .permission-dot {
        display: inline-block;
        width: 5px;
        height: 5px;
        margin: 0 5px 2px 0;
        border-radius: 50%;
        background: #007bff;
        opacity: .75;
    }

    .permission-item .custom-control-label {
        font-size: 12px;
        font-weight: 400;
        line-height: 18px;
        color: #495057;
        cursor: pointer;
    }

    .permission-item .custom-control-input:checked ~ .custom-control-label {
        color: #212529;
        font-weight: 500;
    }

    .role-card-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 15px;
        background: #f8f9fa;
        border-top: 1px solid #e5e8eb;
    }

    .btn-role {
        font-size: 12px;
        padding: 6px 12px;
        min-height: 34px;
        border-radius: 6px;
        font-weight: 500;
    }

    .btn-role i {
        font-size: 11px;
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

        .permission-section-title {
            align-items: flex-start;
            flex-direction: column;
            gap: 2px;
        }
    }
</style>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function(){
        $('#salvar_cargo').click(function(){
            var erro = '';

            if($('#name').val().trim() == ''){
                erro += '- Campo nome do cargo não pode ser vazio<br>';
            }

            if (erro) {
                Swal.fire({
                    icon: 'error',
                    title: 'Atenção',
                    html: erro
                });
            } else {
                Swal.fire({
                    title: 'Confirmar alteração?',
                    text: "O cargo será atualizado no sistema.",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#28a745',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Sim, salvar!',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#form_gravar').submit();
                    }
                });
            }
        });
    });
</script>
@stop
