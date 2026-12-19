
@extends('layouts.app')

@section('title', 'Vídeo Muito Grande')
@section('page_title', 'Limite de Upload Excedido')

@section('content')
<div class="flex min-h-[60vh] flex-col items-center justify-center space-y-6 text-center p-4">

    {{-- Ícone de arquivo excedido --}}
    <div class="rounded-full bg-amber-100 p-4">
        <svg xmlns="http://www.w3.org/2000/svg"
             class="h-12 w-12 text-amber-600"
             fill="none"
             viewBox="0 0 24 24"
             stroke="currentColor"
             stroke-width="2">
            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M9 13h6m-3-3v6m-7 4h14a2 2 0 002-2V8l-6-6H5a2 2 0 00-2 2v14a2 2 0 002 2z" />
        </svg>
    </div>

    {{-- Mensagem principal --}}
    <div class="space-y-3">
        <h1 class="text-3xl font-bold text-slate-800">
            Vídeo acima do limite permitido
        </h1>

        <p class="mx-auto max-w-md text-sm text-gray-600">
            Não foi possível enviar seu vídeo porque o arquivo ultrapassa
            o tamanho máximo permitido pelo sistema.
        </p>

        {{-- Limite permitido --}}
        <div class="mx-auto max-w-md rounded-xl border border-amber-200 bg-amber-50 p-4">
            <p class="text-sm text-amber-800">
                Tamanho máximo permitido:
            </p>

            <p class="mt-1 text-3xl font-bold text-amber-700">
                100 MB
            </p>
        </div>

        <p class="mx-auto max-w-md text-xs text-gray-500">
            Reduza o tamanho do vídeo ou utilize uma versão compactada
            e tente realizar o envio novamente.
        </p>
    </div>

    {{-- Ações --}}
    <div class="flex flex-wrap justify-center gap-3 mt-4">

        <a href="{{ url()->previous() }}"
           class="rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors"
           style="text-decoration: none;">
            Voltar
        </a>

        <a href="{{ route('eventos.index') }}"
           class="rounded-lg px-5 py-2.5 text-sm font-medium transition-opacity hover:opacity-90"
           style="background-color: #1e293b; color: #ffffff; text-decoration: none; border: none;">
            Ir para Eventos
        </a>

    </div>

</div>
@endsection
