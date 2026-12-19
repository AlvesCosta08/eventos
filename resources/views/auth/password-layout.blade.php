<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="referrer" content="no-referrer">
    <title>@yield('title') — ADTC2 Eventos</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 antialiased">
    <main class="flex min-h-screen items-center justify-center px-5 py-10">
        <section class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-lg sm:p-8">
            <p class="mb-2 text-sm font-bold text-blue-600">ADTC2 Eventos</p>
            <h1 class="text-2xl font-extrabold text-slate-900">@yield('title')</h1>
            <p class="mt-3 mb-6 text-sm text-slate-600">@yield('description')</p>
            @include('auth.password-messages')
            @yield('form')
            <a class="mt-6 block text-sm font-semibold text-blue-600 hover:underline" href="{{ route('login') }}">Voltar para o login</a>
        </section>
    </main>
</body>
</html>
