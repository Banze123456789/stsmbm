
@extends('adminlte::auth.auth-page', ['authType' => 'login'])

@section('adminlte_css_pre')
<style>
html, body.login-page {
    background: #f4f8f6 !important;
    height: 100vh;
    font-family: Arial, sans-serif;
}

/* CENTRALIZAÇÃO */
.login-box {
    width: 420px !important;
    margin: 6% auto !important;
    animation: fadeIn 0.4s ease;
}

/* CARD CLEAN HOSPITALAR */
.login-box .card {
    border-radius: 16px !important;
    border: 1px solid #dbe7e1 !important;
    box-shadow: 0 10px 25px rgba(0,0,0,0.06) !important;
    overflow: hidden;
    border-top: 5px solid #009688 !important;
}

/* BODY */
.login-card-body {
    padding: 40px !important;
}

/* TITULO */
.login-box-msg {
    font-size: 18px;
    font-weight: 600;
    text-align: center;
    color: #1f2d2a;
    margin-bottom: 20px;
}

/* INPUTS */
.form-control {
    height: 46px;
    border-radius: 10px !important;
    border: 1px solid #dbe7e1 !important;
    transition: 0.2s;
}

.form-control:focus {
    border-color: #009688 !important;
    box-shadow: 0 0 0 3px rgba(0,150,136,.15) !important;
}

/* ICONE INPUT */
.input-group-text {
    background: #f1f7f5 !important;
    border: 1px solid #dbe7e1 !important;
    border-radius: 0 10px 10px 0 !important;
}

/* BOTÃO */
.btn-primary {
    background: #009688 !important;
    border: none !important;
    border-radius: 10px !important;
    height: 46px;
    font-weight: 600;
    transition: 0.2s;
}

.btn-primary:hover {
    background: #00796b !important;
    transform: translateY(-1px);
}

/* LINKS */
a {
    color: #009688 !important;
}

/* ANIMAÇÃO */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: scale(0.98);
    }

    to {
        opacity: 1;
        transform: scale(1);
    }
}
</style>
@stop

@php
    $registerUrl = View::getSection('register_url') ?? config('adminlte.register_url', 'register');
    $passResetUrl = View::getSection('password_reset_url') ?? config('adminlte.password_reset_url', 'password/reset');

    if (config('adminlte.use_route_url', false)) {
        $registerUrl = $registerUrl ? route($registerUrl) : '';
        $passResetUrl = $passResetUrl ? route($passResetUrl) : '';
    } else {
        $registerUrl = $registerUrl ? url($registerUrl) : '';
        $passResetUrl = $passResetUrl ? url($passResetUrl) : '';
    }
@endphp

@section('auth_header')
<div style="text-align:center; margin-bottom: 10px;">
    <div style="font-size: 26px; font-weight: 700; color: #009688;">
        SIS20
    </div>

    <div style="font-size: 13px; color: #607d75;">
        Sistema Integrado de Gestão em Saúde
    </div>
</div>
@stop

@section('auth_body')

@if ($errors->any())
<div class="alert alert-danger">
    {{ $errors->first() }}
</div>
@endif

<form action="{{ route('login') }}" method="POST">
    @csrf

    {{-- CPF --}}
    <div class="input-group mb-3">

        <input
            type="text"
            id="login"
            name="login"
            class="form-control @error('login') is-invalid @enderror"
            value="{{ old('login') }}"
            placeholder="CPF"
            maxlength="11"
            inputmode="numeric"
            autocomplete="username"
            autofocus>

        <div class="input-group-append">
            <div class="input-group-text">
                <span class="fas fa-user"></span>
            </div>
        </div>

        @error('login')
            <span class="invalid-feedback d-block">
                <strong>{{ $message }}</strong>
            </span>
        @enderror

    </div>

    {{-- SENHA --}}
    <div class="input-group mb-3">

        <input
            type="password"
            name="password"
            class="form-control @error('password') is-invalid @enderror"
            placeholder="Senha">

        <div class="input-group-append">
            <div class="input-group-text">
                <span class="fas fa-lock"></span>
            </div>
        </div>

        @error('password')
            <span class="invalid-feedback d-block">
                <strong>{{ $message }}</strong>
            </span>
        @enderror

    </div>

    {{-- LEMBRAR --}}
    <div class="row mb-3">

        <div class="col-6">

            <input
                type="checkbox"
                id="remember"
                name="remember"
                {{ old('remember') ? 'checked' : '' }}>

            <label for="remember">
                Lembrar
            </label>

        </div>

    </div>

    {{-- BOTÃO --}}
    <button type="submit" class="btn btn-primary btn-block">
        Entrar
    </button>

</form>

@stop

@section('auth_footer')

@if($passResetUrl)
<p class="text-center my-1">
    {{-- <a href="{{ $passResetUrl }}">Esqueci minha senha sss</a> --}}
</p>
@endif

@stop

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const campoCpf = document.getElementById('login');

    campoCpf.addEventListener('input', function () {

        // Permite somente números
        this.value = this.value.replace(/\D/g, '');

        // Limita a 11 dígitos
        if (this.value.length > 11) {
            this.value = this.value.substring(0, 11);
        }

    });

    // Bloqueia colar texto com letras
    campoCpf.addEventListener('paste', function (e) {

        e.preventDefault();

        let texto = (e.clipboardData || window.clipboardData)
            .getData('text')
            .replace(/\D/g, '')
            .substring(0,11);

        document.execCommand('insertText', false, texto);

    });

});
</script>
@stop

