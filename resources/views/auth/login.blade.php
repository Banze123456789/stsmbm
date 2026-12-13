<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0e2b49">
    <title>SIS20 | Acesso</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('login-premium/favicon-cejam.ico') }}">
    <style>
        :root {
            color-scheme: light;
            --navy: #102d4c;
            --navy-deep: #0b2949;
            --navy-text: #142f4e;
            --teal: #17b9c9;
            --muted: #61758c;
            --border: #ccdbed;
        }
        *, *::before, *::after { box-sizing: border-box; }
        html, body { margin: 0; min-height: 100%; }
        body {
            font-family: "Segoe UI", Inter, Arial, sans-serif;
            background: #f0faff;
            color: var(--navy-text);
            min-height: 100svh;
            display: grid;
            place-items: center;
            padding: 15px clamp(14px, 7.9vw, 150px);
            overflow-x: hidden;
        }
        button, input { font: inherit; }
        .sr-only {
            position: absolute !important; width: 1px; height: 1px; padding: 0;
            margin: -1px; overflow: hidden; clip: rect(0,0,0,0);
            white-space: nowrap; border: 0;
        }
        .sis20-login {
            display: grid;
            grid-template-columns: 39% minmax(0, 61%);
            width: min(1600px, 100%);
            min-height: min(846px, calc(100svh - 30px));
            border-radius: 23px;
            background: #fff;
            overflow: hidden;
            box-shadow: 0 28px 62px rgba(9, 41, 73, .13);
        }
        .sis20-institution {
            position: relative;
            background: #0e2d4e;
            color: #fff;
            min-width: 0;
            overflow: hidden;
            isolation: isolate;
        }
        .sis20-institution::before {
            position: absolute;
            content: "";
            inset: 0;
            z-index: -1;
            background-image:
                linear-gradient(180deg, #0e2b49 0%, #0e2b49 28%,
                    rgba(14,43,73,.97) 34%, rgba(13,45,77,.66) 64%,
                    rgba(11,43,75,.69) 100%),
                url("{{ asset('login-premium/cejam-login-fachada.jpg') }}");
            background-position: center center, center 58%;
            background-size: cover;
            background-repeat: no-repeat;
        }
        .sis20-cejam {
            position: absolute;
            top: clamp(32px, 5.2vh, 48px);
            left: 50%;
            transform: translateX(-50%);
            width: 116px;
            height: auto;
            display: block;
        }
        .sis20-institution-copy {
            position: absolute;
            top: clamp(160px, 19.8%, 185px);
            left: clamp(28px, 7.8%, 52px);
            right: 20px;
        }
        .sis20-accent {
            width: 76px;
            height: 5px;
            border-radius: 9px;
            background: var(--teal);
            margin-bottom: 12px;
        }
        .sis20-motto {
            margin: 0;
            color: #fff;
            font-weight: 430;
            font-size: clamp(25px, 2.25vw, 33px);
            letter-spacing: -.045em;
            line-height: 1.07;
        }
        .sis20-motto strong {
            display: inline-block;
            color: #25bdcd;
            font-weight: 730;
        }
        .sis20-pillars {
            margin: 14px 0 0;
            font-size: 15px;
            font-weight: 650;
            letter-spacing: .14em;
            line-height: 1.44;
            color: rgba(238,246,255,.88);
        }
        .sis20-institution-footer {
            position: absolute;
            left: clamp(28px, 7.8%, 52px);
            bottom: 22px;
            font-size: 17px;
            line-height: 1.12;
            font-weight: 620;
            letter-spacing: -.025em;
        }
        .sis20-form-side {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            padding: 45px clamp(32px, 3.4vw, 53px);
            min-width: 0;
        }
        .sis20-form-wrap { width: min(100%, 730px); }
        .sis20-system {
            margin: 0;
            font-weight: 800;
            font-size: clamp(37px, 3.15vw, 48px);
            letter-spacing: -.055em;
            line-height: 1.03;
            color: var(--navy);
        }
        .sis20-system-description {
            font-size: 18px;
            letter-spacing: -.018em;
            margin: 10px 0 11px;
            line-height: 1.25;
        }
        .sis20-short-line {
            display: block; width: 80px; height: 5px;
            border-radius: 6px; background: #08afbe; margin-bottom: 20px;
        }
        .sis20-welcome {
            font-size: 25px; line-height: 1.2; font-weight: 800;
            margin: 0 0 5px; color: #142f4e;
        }
        .sis20-welcome-note {
            font-size: 18px; color: #516a87;
            margin: 0 0 14px; line-height: 1.4;
        }
        .sis20-input {
            position: relative;
            display: flex;
            align-items: center;
            min-height: 62px;
            border: 1px solid #c8d9ed;
            border-radius: 15px;
            background: #fff;
            transition: border-color .15s, box-shadow .15s;
            margin-bottom: 10px;
        }
        .sis20-input:focus-within {
            border-color: #128ca8;
            box-shadow: 0 0 0 3px rgba(23,185,201,.12);
        }
        .sis20-input.is-error { border-color: #d34755; }
        .sis20-input-icon {
            display: inline-flex; align-items: center; justify-content: center;
            flex: 0 0 72px;
            color: #173556;
        }
        .sis20-input-icon svg { width: 28px; height: 28px; stroke: currentColor; }
        .sis20-field {
            width: 100%; flex: 1 1 auto; min-width: 0;
            height: 58px; border: 0; outline: 0; background: transparent;
            font-size: 19px; color: var(--navy-text);
            padding: 0 16px 0 12px;
        }
        .sis20-field::placeholder { color: #8b9db2; opacity: 1; }
        .sis20-password-toggle {
            display: inline-flex; align-items: center; justify-content: center;
            width: 63px; height: 55px; padding: 0;
            background: none; border: none; color: #667d99; cursor: pointer;
            border-radius: 12px; flex: 0 0 63px;
        }
        .sis20-password-toggle:hover { color: #0d779a; }
        .sis20-password-toggle:focus-visible, .sis20-submit:focus-visible,
        .sis20-checkbox:focus-visible, .sis20-reset:focus-visible {
            outline: 3px solid var(--teal); outline-offset: 3px;
        }
        .sis20-password-toggle svg { width: 27px; height: 27px; }
        .sis20-field-error {
            color: #c63346; font-size: 13px; line-height: 1.3;
            margin: -4px 0 10px 4px;
        }
        .sis20-status {
            padding: 10px 12px; border-radius: 9px;
            color: #135f3c; background: #e8f8ef; font-size: 13px; margin: 0 0 14px;
        }
        .sis20-error-box {
            background: #fff2f2; border: 1px solid #f3b6be;
            color: #a32938; padding: 9px 12px; border-radius: 9px;
            margin: 0 0 14px; font-size: 13px;
        }
        .sis20-form-extras {
            display: flex; align-items: center; justify-content: space-between;
            flex-wrap: wrap; gap: 10px; margin: 13px 0 14px;
        }
        .sis20-remember {
            display: inline-flex; align-items: center; gap: 14px;
            font-size: 17px; color: #2b4562; cursor: pointer;
            user-select: none;
        }
        .sis20-checkbox {
            width: 28px; height: 28px; margin: 0;
            accent-color: #0d5993;
            cursor: pointer;
        }
        .sis20-reset {
            color: #5d7795; font-size: 13px; font-weight: 600;
            text-decoration: none;
        }
        .sis20-reset:hover { color: #146aa2; text-decoration: underline; }
        .sis20-submit {
            width: 100%; min-height: 68px; border: 0;
            border-radius: 15px;
            background: linear-gradient(104deg, #165782 0%, #102e4f 100%);
            color: white;
            font-size: 21px; font-weight: 760;
            cursor: pointer; box-shadow: 0 14px 30px rgba(9,47,84,.07);
            transition: filter .2s;
        }
        .sis20-submit:hover { filter: brightness(1.10); }
        .sis20-footnote {
            display: flex; align-items: center; gap: 32px;
            justify-content: center;
            margin-top: 22px; font-size: 15px;
            color: #566f8a; white-space: nowrap;
        }
        .sis20-footnote::before, .sis20-footnote::after {
            content: ""; height: 1px; flex: 1 1 0;
            background: #c1d1e4;
        }
        @media (max-width: 1100px) {
            body { padding: 12px 20px; }
            .sis20-login { width: 100%; grid-template-columns: 41% 59%; }
            .sis20-form-side { padding: 32px 30px; }
        }
        @media (max-width: 760px) {
            body { padding: 12px; display: block; }
            .sis20-login {
                min-height: calc(100svh - 24px);
                display: flex; flex-direction: column;
                border-radius: 19px;
            }
            .sis20-institution { min-height: 205px; }
            .sis20-institution::before {
                background-image: linear-gradient(93deg, #0e2b49 0%,rgba(14,43,73,.9) 48%,rgba(14,43,73,.58) 100%),
                    url("{{ asset('login-premium/cejam-login-fachada.jpg') }}");
                background-position: center, center 66%;
            }
            .sis20-cejam { top: 19px; left: auto; right: 20px; transform: none; width: 88px; }
            .sis20-institution-copy { top: 20px; left: 23px; }
            .sis20-accent { margin-bottom: 10px; }
            .sis20-motto { font-size: 25px; }
            .sis20-pillars { display: none; }
            .sis20-institution-footer { bottom: 15px; left: 23px; font-size: 11px; }
            .sis20-form-side { flex: 1; padding: 30px 22px 40px; }
            .sis20-system { font-size: 39px; }
            .sis20-system-description { font-size: 15px; }
            .sis20-welcome { font-size: 23px; }
            .sis20-welcome-note { font-size: 15px; }
            .sis20-input { min-height: 56px; }
            .sis20-field { height: 54px; font-size: 16px; }
            .sis20-submit { min-height: 60px; }
            .sis20-footnote { gap: 12px; white-space: normal; text-align: center; }
        }
        @media (prefers-reduced-motion: reduce) {
            .sis20-input, .sis20-submit { transition: none; }
        }
    </style>
</head>
<body>
<main class="sis20-login" aria-label="Acesso ao SIS20">
    <section class="sis20-institution" aria-label="CEJAM">
        <img class="sis20-cejam" src="{{ asset('login-premium/cejam-logo-white.png') }}"
             alt="CEJAM" width="116" height="110">
        <div class="sis20-institution-copy">
            <div class="sis20-accent" aria-hidden="true"></div>
            <h2 class="sis20-motto">Prevenir<br>é viver com<br><strong>qualidade</strong></h2>
            <p class="sis20-pillars">SAÚDE<br>EDUCAÇÃO<br>PESQUISA<br>GESTÃO</p>
        </div>
        <div class="sis20-institution-footer">Mais saúde<br>para um futuro melhor.</div>
    </section>

    <section class="sis20-form-side" aria-labelledby="sis20-form-title">
        <div class="sis20-form-wrap">
            <h1 id="sis20-form-title" class="sis20-system">SIS20</h1>
            <p class="sis20-system-description">Sistema Integrado de Gestão em Saúde</p>
            <span class="sis20-short-line" aria-hidden="true"></span>
            <h2 class="sis20-welcome">Bem-vindo(a)!</h2>
            <p class="sis20-welcome-note">Acesse sua conta para continuar</p>

            @if (session('status'))
                <p class="sis20-status" role="status">{{ session('status') }}</p>
            @endif
            @if ($errors->has('throttle') || $errors->has('auth'))
                <div class="sis20-error-box" role="alert">{{ $errors->first('throttle') ?: $errors->first('auth') }}</div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <label for="login" class="sr-only">Usuário (CPF, 11 números)</label>
                <div class="sis20-input @error('login') is-error @enderror">
                    <span class="sis20-input-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="7.7" r="3.5"></circle>
                            <path d="M4.5 21v-3.1c0-3.1 2.3-5.5 5.3-5.5h4.4c3 0 5.3 2.4 5.3 5.5V21H4.5Z"></path>
                        </svg>
                    </span>
                    <input id="login" class="sis20-field" type="text" name="login"
                           autocomplete="username" inputmode="numeric" maxlength="11"
                           pattern="[0-9]{11}" title="Digite seu CPF com 11 números, sem pontuação"
                           value="{{ old('login') }}" placeholder="Usuário" required autofocus
                           @error('login') aria-invalid="true" aria-describedby="login-error" @enderror>
                </div>
                @error('login')
                    <p id="login-error" class="sis20-field-error" role="alert">{{ $message }}</p>
                @enderror

                <label for="password" class="sr-only">Senha</label>
                <div class="sis20-input @error('password') is-error @enderror">
                    <span class="sis20-input-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="currentColor">
                            <path d="M17.5 9.8h-1V7a4.5 4.5 0 0 0-9 0v2.8h-1A1.5 1.5 0 0 0 5 11.3v9.2A1.5 1.5 0 0 0 6.5 22h11a1.5 1.5 0 0 0 1.5-1.5v-9.2a1.5 1.5 0 0 0-1.5-1.5ZM9.5 7a2.5 2.5 0 0 1 5 0v2.8h-5V7Z"></path>
                        </svg>
                    </span>
                    <input id="password" class="sis20-field" type="password" name="password"
                           autocomplete="current-password" placeholder="Senha" required
                           @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                    <button id="sis20-show-password" class="sis20-password-toggle" type="button"
                            aria-label="Mostrar senha" aria-controls="password" aria-pressed="false">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 3l18 18"></path>
                            <path d="M10.6 5.3A10.6 10.6 0 0 1 12 5.2c5.3 0 9 6.8 9 6.8a14.6 14.6 0 0 1-3.2 3.8"></path>
                            <path d="M6.2 7.1A14 14 0 0 0 3 12s3.7 6.8 9 6.8c1.1 0 2.2-.3 3.3-.8"></path>
                            <path d="M10 10a2.8 2.8 0 0 0 4 4"></path>
                        </svg>
                    </button>
                </div>
                @error('password')
                    <p id="password-error" class="sis20-field-error" role="alert">{{ $message }}</p>
                @enderror

                <div class="sis20-form-extras">
                    <label class="sis20-remember" for="remember">
                        <input id="remember" class="sis20-checkbox" type="checkbox" name="remember"
                               value="1" {{ old('remember') ? 'checked' : '' }}>
                        <span>Lembrar meu acesso</span>
                    </label>
                    {{-- @if (Route::has('password.request'))
                        <a class="sis20-reset" href="{{ route('password.request') }}">Esqueci minha senha</a>
                    @endif --}}
                </div>

                <button class="sis20-submit" type="submit">Entrar</button>
            </form>
            <div class="sis20-footnote">Tecnologia a serviço da vida</div>
        </div>
    </section>
</main>
<script>
(function () {
    'use strict';
    var toggle = document.getElementById('sis20-show-password');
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
