@extends('layouts.app')

@section('title', 'Acesso Negado')
@section('page_title', 'Acesso Restrito')

@section('content')
<div class="flex min-h-[60vh] flex-col items-center justify-center space-y-6 text-center p-4">

    {{-- Ícone de bloqueio --}}
    <div class="rounded-full bg-red-100 p-4">
        <svg xmlns="http://www.w3.org/2000/svg"
             class="h-12 w-12 text-red-600"
             fill="none"
             viewBox="0 0 24 24"
             stroke="currentColor"
             stroke-width="2">
            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
        </svg>
    </div>

    {{-- Mensagem Principal --}}
    <div class="space-y-3">
        <h1 class="text-3xl font-bold text-slate-800">
            403 - Acesso Negado
        </h1>

        {{-- Mensagem dinâmica vinda da exceção --}}
        <p class="mx-auto max-w-md text-sm text-gray-600">
            {{ $exception->getMessage() ?: 'Você não possui permissão para acessar esta área.' }}
        </p>

        {{-- Orientação contextual apenas para líderes --}}
        @if(auth()->check() && auth()->user()->isLiderCongregacao())
            <p class="mx-auto max-w-md text-xs text-gray-500">
                Se a agenda do ano desejado ainda não foi aberta,
                solicite a liberação ao <strong>Administrador Geral</strong>.
            </p>
        @endif
    </div>

    {{-- Ações --}}
    <div class="flex flex-wrap justify-center gap-3 mt-4">
        <a href="{{ url()->previous() }}"
           class="rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors"
           style="text-decoration: none;">
            Voltar
        </a>

        {{-- ✅ Botão com estilo inline para evitar conflito com o CSS global do layout --}}
        <a href="{{ route('dashboard') }}"
           class="rounded-lg px-5 py-2.5 text-sm font-medium transition-opacity hover:opacity-90"
           style="background-color: #1e293b; color: #ffffff; text-decoration: none; border: none;">
            Ir para o Dashboard
        </a>
    </div>

</div>
@endsection