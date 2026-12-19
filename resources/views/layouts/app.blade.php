<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Painel') | ADTC2 Eventos</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="adtc-body min-h-screen">

@auth
<div class="adtc-shell" data-app-shell>

    {{-- Sobreposição do menu no celular --}}
    <button
        type="button"
        class="adtc-sidebar-overlay"
        data-sidebar-close
        aria-label="Fechar menu"
        tabindex="-1"
    ></button>

    {{-- Menu lateral --}}
    <aside class="adtc-sidebar" id="adtc-sidebar" data-sidebar>

        {{-- Identidade institucional com a logo --}}
        <div class="adtc-brand">

            <a
                href="{{ route('dashboard') }}"
                class="adtc-brand-link"
                aria-label="AD Maranguape II - Página inicial"
            >
                <img
                    src="{{ asset('images/logo1.png') }}"
                    alt="AD Maranguape II - Ministério Templo Central"
                    class="adtc-brand-logo"
                >
            </a>

            <button
                type="button"
                class="adtc-sidebar-close"
                data-sidebar-close
                aria-label="Fechar menu"
            >
                &times;
            </button>

        </div>

        <div class="adtc-sidebar-content">

            <p class="adtc-nav-heading">MENU PRINCIPAL</p>

            <nav class="adtc-nav" aria-label="Navegação principal">

                {{-- Dashboard --}}
                <a
                    href="{{ route('dashboard') }}"
                    class="adtc-nav-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}"
                    @if(request()->routeIs('dashboard')) aria-current="page" @endif
                >

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                        <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                        <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                        <rect x="14" y="14" width="7" height="7" rx="1.5"/>
                    </svg>

                    <span>Dashboard</span>
                </a>

                {{-- Eventos --}}
                <a
                    href="{{ route('eventos.index') }}"
                    class="adtc-nav-link {{ request()->routeIs('eventos.*') ? 'is-active' : '' }}"
                    @if(request()->routeIs('eventos.*')) aria-current="page" @endif
                >

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <rect x="3" y="5" width="18" height="16" rx="2"/>
                        <path d="M7 3v4M17 3v4M3 10h18"/>
                    </svg>

                    <span>Eventos</span>
                </a>

                {{-- RN-001: Controle da Agenda Anual --}}
                @if(auth()->user()->isAdminGeral())

                    <a
                        href="{{ route('controle-agenda.index') }}"
                        class="adtc-nav-link {{ request()->routeIs('controle-agenda.*') ? 'is-active' : '' }}"
                        @if(request()->routeIs('controle-agenda.*')) aria-current="page" @endif
                    >

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <rect x="3" y="5" width="18" height="16" rx="2"/>
                            <path d="M7 3v4M17 3v4M3 10h18"/>
                            <path d="M8 15h8M12 11v8"/>
                        </svg>

                        <span>Controle da Agenda</span>
                    </a>

                    {{-- Usuários --}}
                    <a
                        href="{{ route('users.index') }}"
                        class="adtc-nav-link {{ request()->routeIs('users.*') ? 'is-active' : '' }}"
                        @if(request()->routeIs('users.*')) aria-current="page" @endif
                    >

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>

                        <span>Usuários</span>
                    </a>

                    {{-- Auditoria do Sistema --}}
                    <a
                        href="{{ route('auditoria.index') }}"
                        class="adtc-nav-link {{ request()->routeIs('auditoria.*') ? 'is-active' : '' }}"
                        @if(request()->routeIs('auditoria.*')) aria-current="page" @endif
                    >

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                            <path d="m9 12 2 2 4-4"/>
                        </svg>

                        <span>Auditoria do Sistema</span>
                    </a>

                @endif

            </nav>

            {{-- Acesso rápido --}}
            <p class="adtc-nav-heading adtc-nav-heading-secondary">
                ACESSO RÁPIDO
            </p>

            <nav class="adtc-nav" aria-label="Acesso rápido">
                <button
                    type="button"
                    class="adtc-nav-link w-full text-left"
                    data-profile-open
                    aria-haspopup="dialog"
                    aria-controls="adtc-profile-dialog"
                >
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 7h4l2-3h4l2 3h4a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2Z"/>
                        <circle cx="12" cy="14" r="3"/>
                    </svg>
                    <span>Minha foto de perfil</span>
                </button>

                <a href="{{ route('password.edit') }}" class="adtc-nav-link {{ request()->routeIs('password.edit') ? 'is-active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="5" y="10" width="14" height="11" rx="2"/>
                        <path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3"/>
                    </svg>
                    <span>Alterar minha senha</span>
                </a>

                @if(auth()->user()->podeGerenciarEventos())

                    <a
                        href="{{ route('eventos.create') }}"
                        class="adtc-nav-link"
                    >

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path d="M12 5v14M5 12h14"/>
                        </svg>

                        <span>Novo evento</span>
                    </a>

                @endif

                @if(auth()->user()->isAdminGeral())

                    <a
                        href="{{ route('users.create') }}"
                        class="adtc-nav-link"
                    >

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M19 8v6M16 11h6"/>
                        </svg>

                        <span>Novo usuário</span>
                    </a>

                @endif

            </nav>

        </div>

        {{-- Identificação do usuário --}}
        <div class="adtc-sidebar-footer">

            <div class="adtc-sidebar-user">

                <x-avatar
                    :usuario="auth()->user()"
                    size="h-11 w-11"
                    class="text-base"
                />

                <div class="adtc-user-details min-w-0">
                    <strong class="break-words">{{ auth()->user()->name }}</strong>
                    <small>{{ auth()->user()->role->label() }}</small>
                </div>

            </div>

        </div>

    </aside>

    {{-- Conteúdo principal --}}
    <div class="adtc-main-area min-w-0">

        <header class="adtc-topbar">

            <div class="adtc-topbar-left min-w-0 flex-1">

                <button
                    type="button"
                    class="adtc-menu-toggle shrink-0"
                    data-sidebar-toggle
                    aria-label="Abrir menu"
                    aria-controls="adtc-sidebar"
                    aria-expanded="false"
                >

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                    >
                        <path d="M4 7h16M4 12h16M4 17h16"/>
                    </svg>

                </button>

                <div class="adtc-page-identity min-w-0">
                    <span class="adtc-topbar-eyebrow">ADTC2 EVENTOS</span>
                    <strong class="block truncate">@yield('page_title', 'Painel de controle')</strong>
                </div>

            </div>

            <div class="adtc-topbar-right shrink-0">

                <div class="hidden lg:block">
                    <span class="adtc-topbar-role">
                        {{ auth()->user()->role->label() }}
                    </span>
                </div>

                {{-- Atalho do perfil, disponível também no celular --}}
                <button
                    type="button"
                    data-profile-open
                    aria-haspopup="dialog"
                    aria-controls="adtc-profile-dialog"
                    aria-label="Abrir meu perfil e alterar fotografia"
                    title="Meu perfil"
                    class="inline-flex min-h-[44px] shrink-0 items-center justify-center gap-1.5 rounded-lg p-1 text-slate-600 transition-colors hover:bg-slate-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-600"
                >
                    <x-avatar
                        :usuario="auth()->user()"
                        size="h-9 w-9"
                        class="text-xs"
                    />
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m6 9 6 6 6-6"/>
                    </svg>
                </button>

                {{-- O botão Sair continua no desktop e no painel de perfil --}}
                <form action="{{ route('logout') }}" method="POST" class="hidden sm:block">
                    @csrf

                    <button
                        type="submit"
                        class="adtc-logout-button"
                    >
                        Sair
                    </button>
                </form>

            </div>

        </header>

        <main class="adtc-content" id="conteudo-principal">

            {{-- Mensagem de sucesso --}}
            @if(session('success'))
                <div class="adtc-alert adtc-alert-success" role="status">
                    <span aria-hidden="true">✓</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            {{-- Mensagens de validação --}}
            @if($errors->any())
                <div class="adtc-alert" role="alert">
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            @yield('content')

        </main>

        {{-- Rodapé --}}
        <footer class="adtc-footer">
            <span>ADTC2 Eventos</span>
            <span>Gestão organizada, eventos conectados.</span>
        </footer>

    </div>

</div>

{{-- Perfil: diálogo nativo, independente do menu lateral e sem novas rotas --}}
<dialog
    id="adtc-profile-dialog"
    aria-labelledby="adtc-profile-title"
    class="fixed inset-0 m-auto max-h-[90dvh] w-[calc(100%_-_2rem)] max-w-md overflow-y-auto rounded-2xl border border-slate-200 bg-white p-0 text-slate-900 shadow-2xl backdrop:bg-slate-900/60"
    @if($errors->has('foto') && old('_perfil_modal') === '1') data-photo-error @endif
>
    <div class="sticky top-0 z-10 flex items-center justify-between gap-3 border-b border-slate-100 bg-white px-4 py-3 sm:px-5">
        <div class="min-w-0">
            <h2 id="adtc-profile-title" class="text-lg font-bold text-slate-900">
                Meu perfil
            </h2>
            <p class="break-words text-xs text-slate-500">
                {{ auth()->user()->role->label() }}
            </p>
        </div>

        <button
            type="button"
            data-profile-close
            autofocus
            class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg text-slate-600 hover:bg-slate-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-600"
            aria-label="Fechar meu perfil"
        >
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <path d="m6 6 12 12M18 6 6 18"/>
            </svg>
        </button>
    </div>

    <div class="space-y-3 p-3 sm:p-5">

        {{-- O componente contém os formulários de upload e exclusão --}}
        <x-form-foto-usuario :usuario="auth()->user()" />

        <a href="{{ route('password.edit') }}"
           class="flex min-h-[44px] items-center justify-center gap-2 rounded-lg border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">
            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="5" y="10" width="14" height="11" rx="2"/>
                <path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3"/>
            </svg>
            Alterar minha senha
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit"
                    class="flex min-h-[44px] w-full items-center justify-center gap-2 rounded-lg border border-red-200 px-4 py-3 text-sm font-semibold text-red-700 hover:bg-red-50">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M10 17l5-5-5-5m5 5H3M14 3h5a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-5"/>
                </svg>
                Sair da conta
            </button>
        </form>

    </div>
</dialog>

<script>
    (() => {
        const dialog = document.getElementById('adtc-profile-dialog');

        if (!dialog) {
            return;
        }

        let opener = null;

        // Identifica somente o formulário de foto aberto neste diálogo.
        const photoInput = dialog.querySelector('input[name="foto"]');

        if (photoInput && photoInput.form) {
            const origin = document.createElement('input');
            origin.type = 'hidden';
            origin.name = '_perfil_modal';
            origin.value = '1';
            photoInput.form.appendChild(origin);
        }

        function openProfile(trigger = null) {
            if (dialog.open) {
                return;
            }

            opener = trigger;
            dialog.showModal();
        }

        document.querySelectorAll('[data-profile-open]').forEach((button) => {
            button.addEventListener('click', () => openProfile(button));
        });

        dialog.querySelector('[data-profile-close]').addEventListener('click', () => {
            dialog.close();
        });

        dialog.addEventListener('close', () => {
            if (opener && opener.isConnected) {
                opener.focus();
            }
        });

        // Mantém a opção de corrigir a fotografia após erro de validação.
        if (dialog.hasAttribute('data-photo-error')) {
            openProfile();
        }
    })();
</script>

@else

    {{-- Conteúdo para visitantes não autenticados --}}
    <main class="min-h-screen">
        @yield('content')
    </main>

@endauth

</body>
</html>