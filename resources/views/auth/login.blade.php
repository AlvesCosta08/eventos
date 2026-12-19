<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#101d35">
    <title>Autenticação — ADTC2 Eventos</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo1.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Estilos exclusivos desta tela: não é necessário recompilar o Vite. --}}
    <style>
        .auth-page {
            --auth-blue: #2458d8;
            --auth-ink: #14223a;
            --auth-muted: #526175;
            --auth-border: #d2dbe6;
            margin: 0;
            background: #f3f6fb;
            color: var(--auth-ink);
            font-family: "Instrument Sans", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            -webkit-font-smoothing: antialiased;
            line-height: 1.5;
        }
        .auth-page *, .auth-page *::before, .auth-page *::after { box-sizing: border-box; }
        .auth-shell {
            display: grid;
            grid-template-columns: minmax(0, 44%) minmax(0, 56%);
            min-height: 100vh;
            min-height: 100svh;
        }
        .auth-brand-panel {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            isolation: isolate;
            overflow: hidden;
            padding: clamp(28px, 4.2vw, 64px);
            background: radial-gradient(ellipse at 95% 5%, #24467f 0%, transparent 44%),
                        linear-gradient(155deg, #101d35 0%, #132441 64%, #101a32 100%);
            color: white;
        }
        .auth-brand-panel::after {
            content: "";
            pointer-events: none;
            position: absolute;
            z-index: -1;
            width: 400px;
            height: 400px;
            bottom: -225px;
            right: -180px;
            border: 1px solid rgba(162, 191, 255, .13);
            border-radius: 50%;
            box-shadow: 0 0 0 58px rgba(162, 191, 255, .045), 0 0 0 116px rgba(162, 191, 255, .035);
        }
        .auth-brand-logo {
            display: block;
            width: min(100%, 264px);
            height: auto;
            max-height: 142px;
            object-fit: contain;
            object-position: left center;
        }
        .auth-brand-copy {
            max-width: 500px;
            margin: clamp(24px, 5vh, 64px) 0;
        }
        .auth-brand-copy h2 {
            font-size: clamp(32px, 3.25vw, 49px);
            font-weight: 750;
            line-height: 1.13;
            letter-spacing: -.04em;
            margin: 0 0 22px;
            color: #fff;
        }
        .auth-brand-copy h2 span {
            display: block;
            color: #9bbcff;
        }
        .auth-brand-copy p {
            max-width: 420px;
            margin: 0;
            font-size: clamp(15px, 1.25vw, 17px);
            line-height: 1.8;
            color: #d0dbef;
        }
        .auth-brand-footer {
            margin: 0;
            border-top: 1px solid rgba(255, 255, 255, .15);
            padding-top: 18px;
            font-size: 13px;
            color: #c7d3e8;
        }
        .auth-content {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 0;
            padding: clamp(20px, 3.2vw, 48px);
        }
        .auth-card {
            width: 100%;
            max-width: 478px;
            min-width: 0;
            margin: auto;
            background: white;
            border: 1px solid #e0e7f0;
            border-radius: 24px;
            padding: clamp(22px, 3.2vw, 40px);
            box-shadow: 0 16px 50px rgba(26, 46, 83, .075);
        }
        .auth-mobile-logo {
            display: none;
            width: min(100%, 210px);
            height: auto;
            max-height: 104px;
            object-fit: contain;
            margin: 0 auto 24px;
        }
        .auth-heading { margin-bottom: 26px; }
        .auth-heading h1 {
            margin: 0 0 8px;
            font-size: clamp(28px, 3vw, 34px);
            font-weight: 760;
            line-height: 1.15;
            letter-spacing: -.035em;
        }
        .auth-heading p { margin: 0; color: var(--auth-muted); font-size: 14px; }
        .auth-form { display: flex; flex-direction: column; gap: 20px; }
        .auth-field { min-width: 0; }
        .auth-label {
            display: block;
            margin-bottom: 7px;
            font-weight: 650;
            font-size: 14px;
            color: var(--auth-ink);
        }
        .auth-input {
            display: block;
            background: #fff;
            border: 1px solid var(--auth-border);
            border-radius: 11px;
            padding: 12px 14px;
            color: var(--auth-ink);
            font: inherit;
            font-size: 16px;
            line-height: 1.4;
            width: 100%;
            min-height: 49px;
            transition: border-color .16s, box-shadow .16s;
        }
        .auth-input::placeholder { color: #68768a; opacity: 1; }
        .auth-input:hover { border-color: #9aacc2; }
        .auth-input:focus {
            outline: none;
            border-color: var(--auth-blue);
            box-shadow: 0 0 0 3px rgba(36, 88, 216, .15);
        }
        .auth-input[aria-invalid="true"] { border-color: #b42318; }
        .auth-input[aria-invalid="true"]:focus { box-shadow: 0 0 0 3px rgba(180, 35, 24, .13); }
        .auth-password { position: relative; }
        .auth-password .auth-input { padding-right: 54px; }
        .auth-icon-button {
            position: absolute;
            right: 3px;
            top: 3px;
            bottom: 3px;
            width: 44px;
            min-height: 40px;
            display: grid;
            place-items: center;
            border: 0;
            background: transparent;
            border-radius: 8px;
            color: #53657d;
            cursor: pointer;
        }
        .auth-icon-button svg { width: 21px; height: 21px; }
        .auth-icon-button:hover { color: var(--auth-blue); background: #eff4fe; }
        .auth-error-text { margin: 6px 0 0; font-size: 13px; color: #a51d17; overflow-wrap: anywhere; }
        .auth-extra { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; column-gap: 12px; row-gap: 6px; }
        .auth-check {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-height: 44px;
            cursor: pointer;
            font-size: 13px;
            color: var(--auth-muted);
        }
        .auth-check input {
            margin: 0;
            width: 18px;
            height: 18px;
            flex: none;
            accent-color: var(--auth-blue);
            cursor: pointer;
        }
        .auth-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            min-height: 44px;
            font-size: 13px;
            font-weight: 680;
            color: #1e4cbe;
            text-decoration: none;
        }
        .auth-link:hover { text-decoration: underline; text-underline-offset: 3px; }
        .auth-page :is(button, a, input[type="checkbox"]):focus-visible {
            outline: 3px solid #2f67e8;
            outline-offset: 3px;
        }
        .auth-submit {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            width: 100%;
            min-height: 50px;
            border: 1px solid transparent;
            border-radius: 11px;
            padding: 12px 18px;
            font: inherit;
            font-weight: 700;
            color: white;
            background: var(--auth-blue);
            box-shadow: 0 5px 13px rgba(36, 88, 216, .19);
            cursor: pointer;
            transition: background .16s;
        }
        .auth-submit:hover { background: #1c46b4; }
        .auth-submit svg { width: 18px; height: 18px; }
        .auth-alert {
            margin: 0 0 18px;
            padding: 12px 15px;
            border: 1px solid #b9d5f9;
            border-radius: 10px;
            font-size: 14px;
            background: #eff6ff;
            color: #193f82;
            overflow-wrap: anywhere;
        }
        .auth-alert--error { border-color: #f4beba; background: #fff3f2; color: #8b2019; }
        .auth-alert--error p { margin: 0 0 5px; font-weight: 700; }
        .auth-alert--error ul { list-style: disc; padding-left: 18px; margin: 0; }
        .auth-card-footer {
            display: flex;
            justify-content: center;
            border-top: 1px solid #e5eaf1;
            margin-top: 24px;
            padding-top: 9px;
            text-align: center;
        }
        .auth-card-footer svg { width: 16px; height: 16px; }
        @media (max-width: 900px) {
            .auth-shell { grid-template-columns: 1fr; }
            .auth-brand-panel { display: none; }
            .auth-mobile-logo { display: block; }
            .auth-content { padding: 24px 18px; }
        }
        @media (max-width: 480px) {
            .auth-content { align-items: flex-start; padding: 18px 14px; }
            .auth-card { padding: 25px 20px; border-radius: 17px; }
            .auth-mobile-logo { width: 178px; max-height: 96px; margin-bottom: 20px; }
            .auth-heading { margin-bottom: 22px; }
            .auth-form { gap: 17px; }
            .auth-card-footer { margin-top: 20px; }
        }
        @media (min-width: 901px) and (max-height: 720px) {
            .auth-brand-panel { padding-top: 28px; padding-bottom: 28px; }
            .auth-brand-logo { max-height: 110px; }
            .auth-brand-copy { margin: 24px 0; }
            .auth-content { padding-top: 20px; padding-bottom: 20px; }
            .auth-card { padding-top: 26px; padding-bottom: 20px; }
            .auth-heading { margin-bottom: 20px; }
            .auth-form { gap: 16px; }
            .auth-card-footer { margin-top: 20px; }
        }
        @media (prefers-reduced-motion: reduce) {
            .auth-page *, .auth-page *::before, .auth-page *::after { transition: none !important; }
        }
    </style>
</head>
<body class="auth-page">
    <main class="auth-shell">
        <aside class="auth-brand-panel" aria-label="AD Maranguape II">
            <img
                class="auth-brand-logo"
                src="{{ asset('images/Captura_de_tela_de_2026-11-28_14-57-25-removebg-preview.png') }}"
                alt="AD Maranguape II — Ministério Templo Central"
                width="642" height="341"
            >
            <div class="auth-brand-copy">
                <h2>Organização e controle <span>em um só lugar.</span></h2>
                <p>Acompanhe eventos e organize as atividades das congregações com praticidade.</p>
            </div>
            <p class="auth-brand-footer">ADTC2 Eventos · Sistema de Gestão</p>
        </aside>

        <section class="auth-content" aria-labelledby="login-heading">
            <div class="auth-card">
                <img
                    class="auth-mobile-logo"
                    src="{{ asset('images/logo1.png') }}"
                    alt="AD Maranguape II — Ministério Templo Central"
                    width="749" height="473"
                >

                <header class="auth-heading">
                    <h1 id="login-heading">Bem-vindo!</h1>
                    <p>Entre com seu e-mail e senha para acessar o sistema.</p>
                </header>

                @if(session('status'))
                    <div class="auth-alert" role="status">{{ session('status') }}</div>
                @endif

                @if($errors->any())
                    <div class="auth-alert auth-alert--error" role="alert">
                        <p>Não foi possível entrar.</p>
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="auth-form">
                    @csrf
                    <div class="auth-field">
                        <label for="email" class="auth-label">E-mail</label>
                        <input
                            id="email" name="email" type="email"
                            value="{{ old('email') }}"
                            class="auth-input"
                            placeholder="Digite seu e-mail"
                            autocomplete="username"
                            inputmode="email"
                            maxlength="150" required
                            @error('email')
                                aria-invalid="true" aria-describedby="email-error"
                            @enderror
                        >
                        @error('email')
                            <p id="email-error" class="auth-error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="auth-field">
                        <label for="password" class="auth-label">Senha</label>
                        <div class="auth-password">
                            <input
                                id="password" name="password" type="password"
                                class="auth-input"
                                placeholder="Digite sua senha"
                                autocomplete="current-password" required
                                @error('password')
                                    aria-invalid="true" aria-describedby="password-error"
                                @enderror
                            >
                            <button type="button" class="auth-icon-button" id="toggle-password"
                                    aria-controls="password" aria-label="Mostrar senha" aria-pressed="false">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p id="password-error" class="auth-error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="auth-extra">
                        <label class="auth-check">
                            <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                            <span>Lembrar-me</span>
                        </label>
                        <a class="auth-link" href="{{ route('password.request') }}">Esqueci minha senha</a>
                    </div>

                    <button type="submit" class="auth-submit">
                        Entrar no sistema
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14m-6-6 6 6-6 6"/>
                        </svg>
                    </button>
                </form>

                <footer class="auth-card-footer">
                    <a class="auth-link" href="{{ route('calendario.publico') }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M19 12H5m6-6-6 6 6 6"/>
                        </svg>
                        Voltar ao calendário
                    </a>
                </footer>
            </div>
        </section>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const password = document.getElementById('password');
            const button = document.getElementById('toggle-password');

            if (!password || !button) return;

            button.addEventListener('click', () => {
                const reveal = password.type === 'password';
                password.type = reveal ? 'text' : 'password';
                button.setAttribute('aria-pressed', String(reveal));
                button.setAttribute('aria-label', reveal ? 'Ocultar senha' : 'Mostrar senha');
            });
        });
    </script>
</body>
</html>