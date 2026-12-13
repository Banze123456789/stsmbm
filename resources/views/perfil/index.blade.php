@extends('adminlte::page')

@section('title', 'PERFIL')

@section('content_header')

@stop

@section('content')

<style>

    .perfil-page {

        margin-top: -4px;

    }

    .perfil-title {

        margin-bottom: 18px;

    }

    .perfil-title h1 {

        font-size: 24px;

        font-weight: 600;

        margin: 0;

        color: #1f2937;

    }

    .perfil-title p {

        margin: 4px 0 0;

        color: #6b7280;

        font-size: 12px;

    }

    .perfil-card {

        border: 0;

        border-radius: 10px;

        box-shadow: 0 3px 14px rgba(0, 0, 0, .08);

        overflow: hidden;

        margin-bottom: 0;

    }

    .perfil-card .card-header {

        border: 0;

        padding: 13px 18px;

        background: #007bff;

    }

    .perfil-card .card-header .card-title {

        font-size: 15px;

        font-weight: 600;

    }

    .perfil-card .card-body {

        padding: 20px;

    }

    .perfil-sidebar {

        height: 100%;

        background: #fff;

        border: 0;

        border-radius: 10px;

        box-shadow: 0 3px 14px rgba(0, 0, 0, .08);

        overflow: hidden;

    }

    .perfil-cover {

        height: 92px;

        background: linear-gradient(135deg, #007bff, #268cff);

    }

    .perfil-avatar-wrap {

        position: relative;

        width: 118px;

        height: 118px;

        margin: -59px auto 10px;

    }

    .perfil-avatar {

        width: 118px;

        height: 118px;

        border-radius: 50%;

        object-fit: cover;

        border: 5px solid #fff;

        box-shadow: 0 3px 12px rgba(0, 0, 0, .18);

        background: #f1f5f9;

    }

    .perfil-avatar-camera {

        position: absolute;

        right: 0;

        bottom: 2px;

        width: 34px;

        height: 34px;

        border-radius: 50%;

        background: #007bff;

        color: #fff;

        display: flex;

        align-items: center;

        justify-content: center;

        border: 3px solid #fff;

    }

    .perfil-name {

        text-align: center;

        font-size: 1.2rem;

        font-weight: 600;

        color: #1f2937;

        margin: 0;

    }

    .perfil-role {

        text-align: center;

        color: #64748b;

        font-size: 11px;

        margin-top: 3px;

    }

    .perfil-status {

        display: table;

        margin: 9px auto 18px;

        padding: 5px 11px;

        border-radius: 20px;

        background: #dcfce7;

        color: #15803d;

        font-size: 11px;

        font-weight: 600;

    }

    .perfil-info {

        border-top: 1px solid #e5e7eb;

        padding: 14px 18px 16px;

    }

    .perfil-info-item {

        display: flex;

        gap: 11px;

        margin-bottom: 15px;

    }

    .perfil-info-item:last-child {

        margin-bottom: 0;

    }

    .perfil-info-icon {

        width: 30px;

        height: 30px;

        flex: 0 0 30px;

        border-radius: 7px;

        background: #eff6ff;

        color: #007bff;

        display: flex;

        align-items: center;

        justify-content: center;

        font-size: .82rem;

    }

    .perfil-info-label {

        display: block;

        font-size: 11px;

        color: #64748b;

        margin-bottom: 2px;

    }

    .perfil-info-value {

        display: block;

        font-size: 12px;

        color: #1f2937;

        word-break: break-word;

    }

    .perfil-form-header {

        display: flex;

        align-items: center;

        justify-content: space-between;

        gap: 12px;

    }

    .perfil-form-header .hint {

        font-size: 11px;

        color: rgba(255,255,255,.9);

        font-weight: 400;

    }

    .perfil-photo-row {

        display: flex;

        align-items: center;

        gap: 16px;

        padding: 4px 0 17px;

        border-bottom: 1px solid #e5e7eb;

        margin-bottom: 17px;

    }

    .perfil-photo-mini {

        width: 74px;

        height: 74px;

        flex: 0 0 74px;

        border-radius: 50%;

        object-fit: cover;

        border: 3px solid #e5e7eb;

        background: #f8fafc;

    }

    .perfil-photo-content {

        flex: 1;

        min-width: 0;

    }

    .perfil-section-label {

        display: block;

        font-weight: 600;

        color: #1f2937;

        font-size: 12px;

        margin-bottom: 7px;

    }

    .perfil-form .form-group {

        margin-bottom: 14px;

    }

    .perfil-form label {

        font-size: 12px;

        font-weight: 600;

        color: #374151;

        margin-bottom: 5px;

    }

    .perfil-form .form-control {

        height: 38px;

        border-radius: 6px;

        border-color: #d7dde5;

        font-size: 12px;

        box-shadow: none;

    }

    .perfil-form .form-control:focus {

        border-color: #80bdff;

        box-shadow: 0 0 0 .12rem rgba(0,123,255,.12);

    }

    .perfil-form .form-control[readonly] {

        background: #f1f5f9;

        color: #64748b;

    }

    .perfil-form .form-text {

        font-size: 11px;

        line-height: 1.35;

        margin-top: 4px;

    }

    .perfil-password-title {

        display: flex;

        align-items: center;

        gap: 8px;

        margin: 4px 0 12px;

        padding-top: 15px;

        border-top: 1px solid #e5e7eb;

        font-size: 15px;

        font-weight: 600;

        color: #1f2937;

    }

    .perfil-password-title i {

        color: #007bff;

    }

    .perfil-footer {

        background: #f8fafc;

        border-top: 1px solid #e5e7eb;

        padding: 12px 20px;

        display: flex;

        justify-content: flex-end;

        gap: 8px;

    }

    .perfil-footer .btn {

        border-radius: 6px;

        font-size: 12px;

        padding: 7px 15px;

    }

    .perfil-dica {

        margin-top: 14px;

        border-radius: 8px;

        background: #eff6ff;

        border: 1px solid #dbeafe;

        color: #2563eb;

        padding: 9px 13px;

        font-size: 11px;

    }

    @media (max-width: 767.98px) {

        .perfil-title h1 {

            font-size: 22px;

        }

        .perfil-sidebar {

            margin-bottom: 15px;

        }

        .perfil-card .card-body {

            padding: 15px;

        }

        .perfil-photo-row {

            align-items: flex-start;

        }

        .perfil-form-header .hint {

            display: none;

        }

        .perfil-footer {

            padding: 12px 15px;

        }

    }

</style>

<div class="perfil-page">

    <div class="perfil-title">

        <h1>Perfil do Usuário</h1>

        <p>Visualize e gerencie suas informações</p>

    </div>

    <div class="row">

        {{-- RESUMO DO PERFIL --}}

        <div class="col-lg-3 col-md-4 mb-3">

            <div class="perfil-sidebar">

                <div class="perfil-cover"></div>

                <div class="perfil-avatar-wrap">

                    @if(!empty(auth()->user()->foto))

                        <img id="fotoPreview"

                             src="{{ asset('storage/'.auth()->user()->foto) }}"

                             class="perfil-avatar"

                             alt="Foto do perfil">

                    @else

                        <img id="fotoPreview"

                             src="{{ asset('img/avatar.png') }}"

                             class="perfil-avatar"

                             alt="Foto do perfil">

                    @endif

                    <span class="perfil-avatar-camera">

                        <i class="fas fa-camera"></i>

                    </span>

                </div>

                <h2 class="perfil-name">

                    {{ auth()->user()->nome }}

                </h2>

                <div class="perfil-role">

                    {{ $funcao->descricao ?? ($cargoCbo->descricao ?? 'Usuário do sistema') }}

                </div>

                <div class="perfil-status">

                    <i class="fas fa-circle mr-1" style="font-size:11px;"></i>

                    Usuário ativo

                </div>

                <div class="perfil-info">

                    <div class="perfil-info-item">

                        <div class="perfil-info-icon">

                            <i class="fas fa-envelope"></i>

                        </div>

                        <div>

                            <span class="perfil-info-label">E-mail</span>

                            <span class="perfil-info-value">

                                {{ auth()->user()->email ?: '-' }}

                            </span>

                        </div>

                    </div>

                    <div class="perfil-info-item">

                        <div class="perfil-info-icon">

                            <i class="fas fa-key"></i>

                        </div>

                        <div>

                            <span class="perfil-info-label">Login</span>

                            <span class="perfil-info-value">

                                {{ auth()->user()->login ?: '-' }}

                            </span>

                        </div>

                    </div>

                    <div class="perfil-info-item">

                        <div class="perfil-info-icon">

                            <i class="fas fa-briefcase"></i>

                        </div>

                        <div>

                            <span class="perfil-info-label">Cargo (CBO)</span>

                            <span class="perfil-info-value">

                                {{ $cargoCbo->descricao ?? '-' }}

                            </span>

                        </div>

                    </div>

                    <div class="perfil-info-item">

                        <div class="perfil-info-icon">

                            <i class="fas fa-users"></i>

                        </div>

                        <div>

                            <span class="perfil-info-label">Função</span>

                            <span class="perfil-info-value">

                                {{ $funcao->descricao ?? '-' }}

                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        {{-- FORMULÁRIO --}}

        <div class="col-lg-9 col-md-8 mb-3">

            <div class="perfil-card">

                <div class="card-header">

                    <div class="perfil-form-header">

                        <h3 class="card-title mb-0">

                            <i class="fas fa-user-edit mr-2"></i>

                            Editar Dados do Perfil

                        </h3>

                        <span class="hint">

                            <i class="fas fa-info-circle mr-1"></i>

                            Mantenha suas informações atualizadas

                        </span>

                    </div>

                </div>

                <form method="POST"

                      id="formPerfil"

                      action="{{ route('perfil_update',['user'=> auth()->user()->id ]) }}"

                      enctype="multipart/form-data">

                    @csrf

                    @method('PUT')

                    <div class="card-body perfil-form">

                        {{-- FOTO --}}

                        <div class="perfil-photo-row">

                            @if(!empty(auth()->user()->foto))

                                <img id="fotoPreviewForm"

                                     src="{{ asset('storage/'.auth()->user()->foto) }}"

                                     class="perfil-photo-mini"

                                     alt="Foto do perfil">

                            @else

                                <img id="fotoPreviewForm"

                                     src="{{ asset('img/avatar.png') }}"

                                     class="perfil-photo-mini"

                                     alt="Foto do perfil">

                            @endif

                            <div class="perfil-photo-content">

                                <span class="perfil-section-label">

                                    <i class="far fa-image mr-1 text-primary"></i>

                                    Foto do Perfil

                                </span>

                                <input type="file"

                                       name="foto"

                                       id="foto"

                                       class="form-control"

                                       accept="image/*">

                                <small class="form-text text-muted">

                                    JPG ou PNG. A imagem será exibida imediatamente após a seleção.

                                </small>

                            </div>

                        </div>

                        {{-- DADOS PRINCIPAIS --}}

                        <div class="row">

                            <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="nome">Nome</label>

                                    <input type="text"

                                           name="nome"

                                           id="nome"

                                           readonly

                                           class="form-control"

                                           value="{{ old('nome', auth()->user()->nome) }}">

                                </div>

                            </div>

                            <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="login">Login</label>

                                    <input type="text"

                                           name="login"

                                           id="login"

                                           readonly

                                           class="form-control"

                                           value="{{ old('login', auth()->user()->login) }}">

                                </div>

                            </div>

                            <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="email">E-mail</label>

                                    <input type="email"

                                           name="email"

                                           id="email"

                                           class="form-control"

                                           value="{{ old('email', auth()->user()->email) }}"

                                           placeholder="Digite seu e-mail"

                                           autocomplete="email">

                                    <small class="form-text text-muted">

                                        Informe um e-mail válido para receber comunicações do sistema.

                                    </small>

                                </div>

                            </div>

                            <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="email_copia">E-mail para cópia (CC)</label>

                                    <input type="email"

                                           name="email_copia"

                                           id="email_copia"

                                           class="form-control"

                                           value="{{ old('email_copia', auth()->user()->email_copia) }}"

                                           placeholder="Digite o e-mail para receber cópia"

                                           autocomplete="email">

                                    <small class="form-text text-muted">

                                        Opcional. Receberá uma cópia dos e-mails enviados pelo sistema.

                                    </small>

                                </div>

                            </div>

                            <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="cargo_cbo">Cargo (CBO)</label>

                                    <input type="text"

                                           id="cargo_cbo"

                                           class="form-control"

                                           value="{{ $cargoCbo->descricao ?? '-' }}"

                                           readonly>

                                </div>

                            </div>

                            <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="funcao">Função</label>

                                    <input type="text"

                                           id="funcao"

                                           class="form-control"

                                           value="{{ $funcao->descricao ?? '-' }}"

                                           readonly>

                                </div>

                            </div>

                        </div>

                                                    <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="nr_conselho">Conselho Profissional</label>

                                    <input type="text"

                                           name="nr_conselho"

                                           id="nr_conselho"

                                           class="form-control"

                                           value="{{ old('nr_conselho', $user->colaborador->nr_conselho ?? '') }}"

                                           placeholder="Digite somente o número"

                                           inputmode="numeric"

                                           autocomplete="off">

                                    <small class="form-text text-muted">

                                        Informe somente números, sem pontos, traços ou espaços.

                                    </small>

                                </div>

                            </div>

{{-- SENHA --}}

                        <div class="perfil-password-title">

                            <i class="fas fa-lock"></i>

                            Alteração de senha

                        </div>

                        <div class="row">

                            <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="password">Nova Senha</label>

                                    <input type="password"

                                           name="password"

                                           id="password"

                                           class="form-control"

                                           autocomplete="new-password">

                                    <small class="form-text text-muted">

                                        Preencha somente se desejar alterar a senha.

                                    </small>

                                </div>

                            </div>

                            <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="password_confirmation">Confirmar Senha</label>

                                    <input type="password"

                                           name="password_confirmation"

                                           id="password_confirmation"

                                           class="form-control"

                                           autocomplete="new-password">

                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="perfil-footer">

                        <button type="button"

                                id="atualizar"

                                class="btn btn-warning">

                            <i class="fas fa-save mr-1"></i>

                            Atualizar

                        </button>

                    </div>

                </form>

            </div>

            <div class="perfil-dica">

                <i class="fas fa-info-circle mr-1"></i>

                <strong>Dica:</strong>

                Mantenha seus dados atualizados para garantir o recebimento de comunicações importantes do sistema.

            </div>

        </div>

    </div>

</div>

@stop

@section('js')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

$(document).ready(function() {

    // Preview imediato da foto selecionada.

    $('#foto').on('change', function(event) {

        const arquivo = event.target.files[0];

        if (!arquivo) {

            return;

        }

        if (!arquivo.type.startsWith('image/')) {

            Swal.fire({

                icon: 'error',

                title: 'Arquivo inválido',

                text: 'Selecione uma imagem válida.'

            });

            $(this).val('');

            return;

        }

        const leitor = new FileReader();

        leitor.onload = function(e) {

            $('#fotoPreview').attr('src', e.target.result);

            $('#fotoPreviewForm').attr('src', e.target.result);

        };

        leitor.readAsDataURL(arquivo);

    });





        $('#nr_conselho').on('input', function() {

        this.value = this.value.replace(/\D/g, '');

    });



$('#atualizar').click(function() {

        let erro = '';





        if ($('#nome').val().trim() === '') {

            erro += 'O nome é obrigatório.<br>';

        }





        if ($('#email').val().trim() !== '') {

            const email = $('#email').val().trim();

            const regexEmail =

                /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (!regexEmail.test(email)) {

                erro += 'Informe um e-mail válido.<br>';

            }

        }





        if ($('#email_copia').val().trim() !== '') {

            const emailCopia = $('#email_copia').val().trim();

            const regexEmailCopia =

                /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (!regexEmailCopia.test(emailCopia)) {

                erro += 'Informe um e-mail válido para cópia (CC).<br>';

            }

        }





        if ($('#password').val() !== $('#password_confirmation').val()) {

            erro += 'As senhas não conferem.<br>';

        }





        if (erro) {

            Swal.fire({

                icon: 'error',

                title: 'Erro',

                html: erro

            });

        } else {

            Swal.fire({

                icon: 'success',

                title: 'Atualizando...',

                text: 'Salvando alterações do perfil'

            }).then(() => {

                $('#formPerfil').submit();

            });

        }

    });

});

</script>

@stop