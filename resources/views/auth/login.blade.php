<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#082f5b">
    <title>SIGES | Sistema Integrado de Gestão e Supervisão</title>
    <style>
        :root {
            color-scheme: light;
            --navy: #082f5b;
            --navy-dark: #062447;
            --blue: #087fc1;
            --cyan: #12d6d2;
            --text: #102d50;
            --muted: #607795;
            --line: #d4e1f1;
        }
        *, *::before, *::after { box-sizing: border-box; }
        html, body { margin: 0; min-height: 100%; }
        body {
            min-height: 100svh;
            padding: 30px;
            display: grid;
            place-items: center;
            overflow-x: hidden;
            color: var(--text);
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            background: #eaf4fc;
        }
        button, input { font: inherit; }
        .sr-only {
            position: absolute !important; width: 1px; height: 1px; padding: 0;
            margin: -1px; overflow: hidden; clip: rect(0,0,0,0);
            white-space: nowrap; border: 0;
        }
        .siges-login {
            position: relative;
            isolation: isolate;
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(460px, .92fr);
            width: min(1480px, 100%);
            min-height: min(850px, calc(100svh - 60px));
            overflow: hidden;
            border-radius: 30px;
            background: linear-gradient(125deg, #06284e 0%, #0a477d 58%, #0789c5 100%);
            box-shadow: 0 30px 90px rgba(9, 48, 87, .22);
        }
        .siges-login::before, .siges-login::after {
            position: absolute; z-index: -1; content: ""; pointer-events: none;
            border-radius: 50%;
        }
        .siges-login::before {
            width: 700px; height: 700px; left: -390px; top: -490px;
            border: 90px solid rgba(16, 216, 214, .13);
            box-shadow: 0 0 0 45px rgba(16, 216, 214, .05);
        }
        .siges-login::after {
            width: 620px; height: 620px; right: -400px; bottom: -490px;
            border: 65px solid rgba(17, 214, 210, .16);
            box-shadow: 0 0 0 38px rgba(17, 214, 210, .06);
        }
        .siges-showcase {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: clamp(48px, 6vw, 100px);
            color: #fff;
            min-width: 0;
        }
        .siges-showcase::before {
            content: ""; position: absolute; inset: 0; z-index: -1;
            background: radial-gradient(ellipse at 82% 45%, rgba(36, 137, 206, .42), transparent 48%),
                        linear-gradient(145deg, rgba(4, 31, 61, .18), rgba(4, 31, 61, .08));
        }
        .siges-brand {
            display: flex; align-items: center; gap: 22px;
            margin-bottom: 55px;
        }
        .siges-brand-symbol {
            width: 82px; height: 82px; flex: 0 0 82px;
            display: grid; place-items: center;
            color: var(--cyan);
        }
        .siges-brand-symbol svg { width: 100%; height: 100%; }
        .siges-brand-name {
            margin: 0; color: #fff; font-size: clamp(48px, 5vw, 76px);
            line-height: .95; letter-spacing: -.065em; font-weight: 850;
        }
        .siges-brand-divider { width: 2px; height: 82px; background: rgba(255,255,255,.72); }
        .siges-brand-description {
            max-width: 245px; margin: 0; font-size: clamp(18px, 1.6vw, 25px);
            line-height: 1.28; font-weight: 500; letter-spacing: -.025em;
        }
        .siges-supervision {
            display: inline-flex; align-items: center; gap: 13px;
            width: fit-content; margin: 0 0 34px; padding: 13px 23px;
            border: 1px solid rgba(255,255,255,.12); border-radius: 999px;
            color: #fff; background: linear-gradient(100deg, rgba(0, 148, 190, .85), rgba(0, 177, 165, .82));
            box-shadow: 0 12px 28px rgba(0, 20, 50, .12);
            font-size: 18px; font-weight: 550;
        }
        .siges-supervision svg { width: 25px; height: 25px; flex: 0 0 auto; }
        .siges-supervision strong { font-weight: 800; }
        .siges-headline {
            max-width: 610px; margin: 0; color: #fff;
            font-size: clamp(36px, 3.25vw, 54px); line-height: 1.12;
            letter-spacing: -.045em; font-weight: 780;
        }
        .siges-headline-accent {
            display: block; width: 105px; height: 8px; margin-top: 24px;
            border-radius: 20px; background: var(--cyan);
            box-shadow: 0 0 25px rgba(18, 214, 210, .28);
        }
        .siges-benefits {
            display: grid; grid-template-columns: repeat(3, 1fr);
            max-width: 650px; margin-top: 48px;
        }
        .siges-benefit {
            display: flex; flex-direction: column; align-items: center; gap: 12px;
            padding: 0 18px; text-align: center; color: rgba(255,255,255,.96);
            font-size: 16px; line-height: 1.25; font-weight: 650;
        }
        .siges-benefit + .siges-benefit { border-left: 1px solid rgba(255,255,255,.19); }
        .siges-benefit svg { width: 46px; height: 46px; stroke: currentColor; }
        .siges-form-side {
            display: flex; align-items: center; justify-content: center;
            padding: clamp(26px, 4vw, 64px); min-width: 0;
        }
        .siges-form-card {
            position: relative; width: min(100%, 620px);
            padding: clamp(34px, 4vw, 58px);
            border: 1px solid rgba(255,255,255,.85); border-radius: 29px;
            background: rgba(255,255,255,.97);
            box-shadow: 0 25px 65px rgba(1, 27, 58, .2);
        }
        .siges-form-card::before {
            content: ""; position: absolute; top: -1px; left: 50%; transform: translateX(-50%);
            width: 45%; height: 7px; border-radius: 0 0 10px 10px;
            background: linear-gradient(90deg, #08a8d5, #12d6c4);
        }
        .siges-form-header { text-align: center; margin-bottom: 28px; }
        .siges-login-icon {
            width: 88px; height: 88px; display: grid; place-items: center;
            margin: 0 auto 17px; border-radius: 25px;
            color: #07518a; background: linear-gradient(145deg, #e4f2fc, #d8eafa);
        }
        .siges-login-icon svg { width: 57px; height: 57px; }
        .siges-form-title {
            margin: 0; color: #102d50; font-size: clamp(31px, 2.7vw, 43px);
            line-height: 1.1; letter-spacing: -.045em; font-weight: 820;
        }
        .siges-form-title span { color: #0b4f8d; }
        .siges-form-subtitle {
            margin: 10px 0 0; color: #385778;
            font-size: clamp(15px, 1.35vw, 19px); line-height: 1.4;
        }
        .siges-input {
            display: flex; align-items: center; min-height: 62px;
            margin-bottom: 14px; border: 1.5px solid #c9d9ed;
            border-radius: 15px; background: #fff;
            transition: border-color .18s, box-shadow .18s;
        }
        .siges-input:focus-within { border-color: #0b9fc5; box-shadow: 0 0 0 4px rgba(8, 169, 202, .11); }
        .siges-input.is-error { border-color: #d34755; }
        .siges-input-icon {
            display: inline-flex; align-items: center; justify-content: center;
            flex: 0 0 68px; color: #315579;
        }
        .siges-input-icon svg { width: 27px; height: 27px; stroke: currentColor; }
        .siges-field {
            width: 100%; min-width: 0; height: 59px; padding: 0 13px 0 0;
            border: 0; outline: 0; background: transparent;
            color: #173858; font-size: 17px;
        }
        .siges-field::placeholder { color: #7186a1; opacity: 1; }
        .siges-password-toggle {
            display: inline-flex; align-items: center; justify-content: center;
            width: 56px; height: 55px; flex: 0 0 56px; padding: 0;
            border: 0; border-radius: 12px; color: #55708e; background: none; cursor: pointer;
        }
        .siges-password-toggle:hover { color: #087eae; }
        .siges-password-toggle svg { width: 25px; height: 25px; }
        .siges-password-toggle:focus-visible, .siges-submit:focus-visible,
        .siges-checkbox:focus-visible { outline: 3px solid var(--cyan); outline-offset: 3px; }
        .siges-field-error { margin: -7px 0 12px 4px; color: #bd2d42; font-size: 13px; line-height: 1.35; }
        .siges-status {
            margin: 0 0 15px; padding: 12px 14px; border-radius: 11px;
            color: #135f3c; background: #e8f8ef; font-size: 14px;
        }
        .siges-error-box {
            margin: 0 0 15px; padding: 12px 14px; border: 1px solid #f3b6be;
            border-radius: 11px; color: #a32938; background: #fff2f2; font-size: 14px;
        }
        .siges-form-extras { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin: 18px 0 22px; }
        .siges-remember { display: inline-flex; align-items: center; gap: 11px; color: #294767; font-size: 16px; cursor: pointer; user-select: none; }
        .siges-checkbox { width: 23px; height: 23px; margin: 0; accent-color: #087fc1; cursor: pointer; }
        .siges-submit {
            display: flex; align-items: center; justify-content: center; gap: 15px;
            width: 100%; min-height: 66px; border: 0; border-radius: 16px;
            color: #fff; background: linear-gradient(105deg, #079ed0 0%, #07509a 58%, #082f69 100%);
            box-shadow: 0 12px 22px rgba(4, 89, 151, .18);
            font-size: 21px; font-weight: 780; cursor: pointer;
            transition: transform .18s, filter .18s, box-shadow .18s;
        }
        .siges-submit svg { width: 25px; height: 25px; }
        .siges-submit:hover { filter: brightness(1.08); transform: translateY(-1px); box-shadow: 0 16px 26px rgba(4, 89, 151, .24); }
        .siges-secure-note {
            display: flex; align-items: center; justify-content: center; gap: 10px;
            margin-top: 25px; padding-top: 20px; border-top: 1px solid #d7e3f1;
            color: #294767; font-size: 14px; text-align: center;
        }
        .siges-secure-note svg { width: 23px; height: 23px; color: #07518a; flex: 0 0 auto; }
        @media (max-width: 1050px) {
            body { padding: 18px; }
            .siges-login { grid-template-columns: minmax(0, .9fr) minmax(420px, 1fr); min-height: calc(100svh - 36px); }
            .siges-showcase { padding: 42px; }
            .siges-brand { gap: 14px; margin-bottom: 42px; }
            .siges-brand-symbol { width: 64px; height: 64px; flex-basis: 64px; }
            .siges-brand-name { font-size: 52px; }
            .siges-brand-divider { height: 65px; }
            .siges-brand-description { font-size: 17px; }
            .siges-headline { font-size: 39px; }
            .siges-benefit { padding: 0 9px; font-size: 14px; }
            .siges-form-side { padding: 25px; }
        }
        @media (max-width: 760px) {
            body { display: block; padding: 12px; }
            .siges-login { display: flex; flex-direction: column; min-height: calc(100svh - 24px); border-radius: 23px; }
            .siges-showcase { padding: 30px 25px 26px; }
            .siges-brand { gap: 12px; margin-bottom: 23px; }
            .siges-brand-symbol { width: 52px; height: 52px; flex-basis: 52px; }
            .siges-brand-name { font-size: 43px; }
            .siges-brand-divider { height: 51px; }
            .siges-brand-description { max-width: 155px; font-size: 13px; }
            .siges-supervision { margin-bottom: 17px; padding: 9px 15px; font-size: 14px; }
            .siges-supervision svg { width: 20px; height: 20px; }
            .siges-headline { max-width: 490px; font-size: clamp(26px, 6vw, 35px); }
            .siges-headline-accent { width: 72px; height: 6px; margin-top: 14px; }
            .siges-benefits { margin-top: 23px; }
            .siges-benefit { gap: 6px; padding: 0 7px; font-size: 11px; }
            .siges-benefit svg { width: 30px; height: 30px; }
            .siges-form-side { flex: 1; padding: 25px 16px 28px; }
            .siges-form-card { padding: 30px 22px 25px; border-radius: 22px; }
            .siges-login-icon { width: 66px; height: 66px; border-radius: 19px; margin-bottom: 13px; }
            .siges-login-icon svg { width: 43px; height: 43px; }
            .siges-form-title { font-size: 31px; }
            .siges-form-subtitle { font-size: 14px; }
            .siges-form-header { margin-bottom: 23px; }
            .siges-input { min-height: 56px; }
            .siges-field { height: 53px; font-size: 16px; }
            .siges-submit { min-height: 58px; font-size: 18px; }
            .siges-secure-note { margin-top: 20px; padding-top: 16px; font-size: 12px; }
        }
        @media (max-width: 380px) {
            .siges-showcase { padding-left: 18px; padding-right: 18px; }
            .siges-brand-name { font-size: 37px; }
            .siges-brand-description { font-size: 12px; }
            .siges-benefit { font-size: 10px; }
            .siges-form-card { padding-left: 17px; padding-right: 17px; }
            .siges-input-icon { flex-basis: 54px; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; animation-duration: .01ms !important; }
        }
    </style>
</head>
<body>
<main class="siges-login" aria-label="Acesso ao SIGES">
    <section class="siges-showcase" aria-label="Apresentação do SIGES">
        <header class="siges-brand">
            <div class="siges-brand-symbol" aria-hidden="true">
                <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M42 8H58C68 8 74 14 74 24V37H61V25C61 22 59 20 56 20H44C41 20 39 22 39 25V75C39 78 41 80 44 80H56C59 80 61 78 61 75V63H74V76C74 86 68 92 58 92H42C32 92 26 86 26 76V24C26 14 32 8 42 8Z" stroke="currentColor" stroke-width="8" stroke-linejoin="round"/>
                    <path d="M8 42C8 32 14 26 24 26H37V39H25C22 39 20 41 20 44V56C20 59 22 61 25 61H75C78 61 80 59 80 56V44C80 41 78 39 75 39H63V26H76C86 26 92 32 92 42V58C92 68 86 74 76 74H24C14 74 8 68 8 58V42Z" stroke="currentColor" stroke-width="8" stroke-linejoin="round"/>
                </svg>
            </div>
            <h1 class="siges-brand-name">SIGES</h1>
            <span class="siges-brand-divider" aria-hidden="true"></span>
            <p class="siges-brand-description">Sistema Integrado<br>de Gestão e<br>Supervisão</p>
        </header>

        <div class="siges-supervision">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="9" y="3" width="6" height="5" rx="1"/><rect x="2" y="16" width="6" height="5" rx="1"/><rect x="16" y="16" width="6" height="5" rx="1"/><path d="M12 8v4M5 16v-4h14v4"/>
            </svg>
            <span>Supervisão: <strong>STSMBM</strong></span>
        </div>

        <h2 class="siges-headline">Gestão, controle e acompanhamento de forma integrada.</h2>
        <span class="siges-headline-accent" aria-hidden="true"></span>

        <div class="siges-benefits" aria-label="Benefícios do sistema">
            <div class="siges-benefit">
                <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M7 39V26h9v13M20 39V17h9v22M33 39V8h9v31M5 43h39"/>
                </svg>
                <span>Gestão<br>Estratégica</span>
            </div>
            <div class="siges-benefit">
                <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="24" cy="13" r="7"/><path d="M10 39v-4c0-6 5-10 14-10s14 4 14 10v4H10Z"/><path d="M8 14a5 5 0 0 0 0 10M4 35c0-4 2-7 6-8M40 14a5 5 0 0 1 0 10M44 35c0-4-2-7-6-8"/>
                </svg>
                <span>Equipes<br>e Processos</span>
            </div>
            <div class="siges-benefit">
                <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M24 4 41 11v12c0 11-7 17-17 21C14 40 7 34 7 23V11L24 4Z"/><path d="m16 24 6 6 11-12"/>
                </svg>
                <span>Segurança<br>e Confiabilidade</span>
            </div>
        </div>
    </section>

    <section class="siges-form-side" aria-labelledby="siges-form-title">
        <div class="siges-form-card">
            <header class="siges-form-header">
                <div class="siges-login-icon" aria-hidden="true">
                    <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="25" cy="17" r="11" stroke="currentColor" stroke-width="4"/>
                        <path d="M6 53V49C6 39 14 32 25 32C32 32 38 35 41 40" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
                        <rect x="39" y="35" width="20" height="21" rx="4" fill="#087fc1" stroke="#087fc1" stroke-width="2"/>
                        <path d="M44 35V30C44 26 47 23 49 23C53 23 55 26 55 30V35" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
                        <circle cx="49" cy="44" r="2.5" fill="white"/><path d="M49 46V50" stroke="white" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </div>
                <h2 id="siges-form-title" class="siges-form-title">Acesse o <span>SIGES</span></h2>
                <p class="siges-form-subtitle">Informe suas credenciais para continuar</p>
            </header>

            @if (session('status'))
                <p class="siges-status" role="status">{{ session('status') }}</p>
            @endif
            @if ($errors->has('throttle') || $errors->has('auth'))
                <div class="siges-error-box" role="alert">{{ $errors->first('throttle') ?: $errors->first('auth') }}</div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <label for="login" class="sr-only">CPF (11 números)</label>
                <div class="siges-input @error('login') is-error @enderror">
                    <span class="siges-input-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="7.7" r="3.5"></circle>
                            <path d="M4.5 21v-3.1c0-3.1 2.3-5.5 5.3-5.5h4.4c3 0 5.3 2.4 5.3 5.5V21H4.5Z"></path>
                        </svg>
                    </span>
                    <input id="login" class="siges-field" type="text" name="login"
                           autocomplete="username" inputmode="numeric" maxlength="11"
                           pattern="[0-9]{11}" title="Digite seu CPF com 11 números, sem pontuação"
                           value="{{ old('login') }}" placeholder="CPF" required autofocus
                           @error('login') aria-invalid="true" aria-describedby="login-error" @enderror>
                </div>
                @error('login')
                    <p id="login-error" class="siges-field-error" role="alert">{{ $message }}</p>
                @enderror

                <label for="password" class="sr-only">Senha</label>
                <div class="siges-input @error('password') is-error @enderror">
                    <span class="siges-input-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="currentColor">
                            <path d="M17.5 9.8h-1V7a4.5 4.5 0 0 0-9 0v2.8h-1A1.5 1.5 0 0 0 5 11.3v9.2A1.5 1.5 0 0 0 6.5 22h11a1.5 1.5 0 0 0 1.5-1.5v-9.2a1.5 1.5 0 0 0-1.5-1.5ZM9.5 7a2.5 2.5 0 0 1 5 0v2.8h-5V7Z"></path>
                        </svg>
                    </span>
                    <input id="password" class="siges-field" type="password" name="password"
                           autocomplete="current-password" placeholder="Senha" required
                           @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                    <button id="siges-show-password" class="siges-password-toggle" type="button"
                            aria-label="Mostrar senha" aria-controls="password" aria-pressed="false">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 3l18 18"></path>
                            <path d="M10.6 5.3A10.6 10.6 0 0 1 12 5.2c5.3 0 9 6.8 9 6.8a14.6 14.6 0 0 1-3.2 3.8"></path>
                            <path d="M6.2 7.1A14 14 0 0 0 3 12s3.7 6.8 9 6.8c1.1 0 2.2-.3 3.3-.8"></path>
                            <path d="M10 10a2.8 2.8 0 0 0 4 4"></path>
                        </svg>
                    </button>
                </div>
                @error('password')
                    <p id="password-error" class="siges-field-error" role="alert">{{ $message }}</p>
                @enderror

                <div class="siges-form-extras">
                    <label class="siges-remember" for="remember">
                        <input id="remember" class="siges-checkbox" type="checkbox" name="remember"
                               value="1" {{ old('remember') ? 'checked' : '' }}>
                        <span>Lembrar meu acesso</span>
                    </label>
                    {{-- @if (Route::has('password.request'))
                        <a class="siges-reset" href="{{ route('password.request') }}">Esqueci minha senha</a>
                    @endif --}}
                </div>

                <button class="siges-submit" type="submit">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M14 8l4 4-4 4M18 12H4"/><path d="M13 4h5a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-5"/>
                    </svg>
                    <span>Entrar</span>
                </button>
            </form>

            <div class="siges-secure-note">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 3 20 6v6c0 5-3.5 8-8 10-4.5-2-8-5-8-10V6l8-3Z"/><path d="m8.5 12 2.3 2.3 4.7-5"/>
                </svg>
                <span>Ambiente seguro e monitorado</span>
            </div>
        </div>
    </section>
</main>
<script>
(function () {
    'use strict';
    var toggle = document.getElementById('siges-show-password');
    var password = document.getElementById('password');
    if (!toggle || !password) return;

    toggle.addEventListener('click', function () {
        var revealing = password.type === 'password';
        password.type = revealing ? 'text' : 'password';
        toggle.setAttribute('aria-pressed', revealing ? 'true' : 'false');
        toggle.setAttribute('aria-label', revealing ? 'Ocultar senha' : 'Mostrar senha');
    });
})();
</script>
</body>
</html>
