@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Visão geral')

@section('content')

<div class="min-w-0 max-w-full">

{{-- Cabeçalho de boas-vindas --}}
<section class="mb-6 flex flex-col gap-4 sm:mb-8 sm:flex-row sm:items-center sm:justify-between">
    <div class="min-w-0">
        <div class="mb-2 flex items-center gap-2">
            <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
            <span class="text-xs font-semibold uppercase tracking-widest text-slate-500">
                Painel de controle
            </span>
        </div>

        <h1 class="break-words text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
            Olá, {{ auth()->user()->name }}!
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            Acompanhe os eventos e as atividades da sua congregação.
        </p>
    </div>

    @if(auth()->user()->podeGerenciarEventos())
        <a href="{{ route('eventos.create') }}"
           class="adtc-button-primary flex min-h-[44px] w-full shrink-0 items-center justify-center gap-2 sm:w-auto sm:self-start">
            <svg class="h-4 w-4" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            Novo evento
        </a>
    @endif
</section>

{{-- Indicadores --}}
<section class="mb-6 sm:mb-8">
    <div class="mb-3 flex flex-wrap items-center justify-between gap-2 sm:mb-4">
        <h2 class="text-base font-bold text-slate-800">
            Resumo dos eventos
        </h2>

        <span class="text-xs text-slate-400">
            Visão atual
        </span>
    </div>

    <div class="grid min-w-0 grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-3 2xl:grid-cols-5">

        {{-- Total --}}
        <div class="adtc-card min-w-0 p-3 sm:p-4 xl:p-5">
            <div class="mb-3 flex flex-col-reverse items-start gap-2 sm:flex-row sm:items-center sm:justify-between">
                <span class="break-words text-xs font-semibold text-slate-600">
                    Total de eventos
                </span>

                <span class="shrink-0 rounded-xl bg-blue-50 p-2 text-blue-600">
                    <svg class="h-5 w-5" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="1.8" stroke-linecap="round"
                         stroke-linejoin="round">
                        <rect x="3" y="5" width="18" height="16" rx="2"/>
                        <path d="M7 3v4M17 3v4M3 10h18"/>
                    </svg>
                </span>
            </div>

            <div class="adtc-stat-value break-words tabular-nums">
                {{ $totais['total'] }}
            </div>

            <p class="mt-1.5 break-words text-xs leading-relaxed text-slate-500">
                Eventos cadastrados
            </p>
        </div>

        {{-- Próximos 30 dias --}}
        <div class="adtc-card min-w-0 p-3 sm:p-4 xl:p-5">
            <div class="mb-3 flex flex-col-reverse items-start gap-2 sm:flex-row sm:items-center sm:justify-between">
                <span class="break-words text-xs font-semibold text-slate-600">
                    Próximos 30 dias
                </span>

                <span class="shrink-0 rounded-xl bg-indigo-50 p-2 text-indigo-600">
                    <svg class="h-5 w-5" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="1.8" stroke-linecap="round"
                         stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 7v5l3 2"/>
                    </svg>
                </span>
            </div>

            <div class="adtc-stat-value break-words tabular-nums">
                {{ $totais['proximos30'] }}
            </div>

            <p class="mt-1.5 break-words text-xs leading-relaxed text-slate-500">
                Eventos no período
            </p>
        </div>

        {{-- Agendados --}}
        <div class="adtc-card min-w-0 p-3 sm:p-4 xl:p-5">
            <div class="mb-3 flex flex-col-reverse items-start gap-2 sm:flex-row sm:items-center sm:justify-between">
                <span class="break-words text-xs font-semibold text-slate-600">
                    Agendados
                </span>

                <span class="shrink-0 rounded-xl bg-sky-50 p-2 text-sky-600">
                    <svg class="h-5 w-5" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="1.8" stroke-linecap="round"
                         stroke-linejoin="round">
                        <rect x="3" y="5" width="18" height="16" rx="2"/>
                        <path d="M7 3v4M17 3v4M3 10h18M8 15h8"/>
                    </svg>
                </span>
            </div>

            <div class="adtc-stat-value break-words tabular-nums">
                {{ $totais['agendado'] }}
            </div>

            <p class="mt-1.5 break-words text-xs leading-relaxed text-slate-500">
                Aguardando realização
            </p>
        </div>

        {{-- Realizados --}}
        <div class="adtc-card min-w-0 p-3 sm:p-4 xl:p-5">
            <div class="mb-3 flex flex-col-reverse items-start gap-2 sm:flex-row sm:items-center sm:justify-between">
                <span class="break-words text-xs font-semibold text-slate-600">
                    Realizados
                </span>

                <span class="shrink-0 rounded-xl bg-emerald-50 p-2 text-emerald-600">
                    <svg class="h-5 w-5" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="1.8" stroke-linecap="round"
                         stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="m8 12 3 3 5-6"/>
                    </svg>
                </span>
            </div>

            <div class="adtc-stat-value break-words tabular-nums">
                {{ $totais['realizado'] }}
            </div>

            <p class="mt-1.5 break-words text-xs leading-relaxed text-slate-500">
                Eventos concluídos
            </p>
        </div>

        {{-- Cancelados --}}
        <div class="adtc-card col-span-2 min-w-0 p-3 sm:p-4 lg:col-span-1 xl:p-5">
            <div class="mb-3 flex flex-col-reverse items-start gap-2 sm:flex-row sm:items-center sm:justify-between">
                <span class="break-words text-xs font-semibold text-slate-600">
                    Cancelados
                </span>

                <span class="shrink-0 rounded-xl bg-rose-50 p-2 text-rose-600">
                    <svg class="h-5 w-5" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="1.8" stroke-linecap="round"
                         stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="m9 9 6 6M15 9l-6 6"/>
                    </svg>
                </span>
            </div>

            <div class="adtc-stat-value break-words tabular-nums">
                {{ $totais['cancelado'] }}
            </div>

            <p class="mt-1.5 break-words text-xs leading-relaxed text-slate-500">
                Eventos cancelados
            </p>
        </div>

    </div>
</section>

{{-- Eventos dos próximos sete dias --}}
<section class="adtc-card mb-6 min-w-0 overflow-hidden sm:mb-8">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 p-4 sm:p-6">
        <div>
            <h2 class="text-base font-bold text-slate-800">
                Próximos 7 dias
            </h2>

            <p class="mt-1 text-xs text-slate-500">
                Acompanhe os eventos mais próximos.
            </p>
        </div>

        <span class="rounded-full bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700">
            {{ $proximos7->count() }} evento(s)
        </span>
    </div>

    @if($proximos7->isEmpty())
        <div class="px-4 py-10 text-center sm:px-6 sm:py-12">
            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                <svg class="h-7 w-7" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor"
                     stroke-width="1.5" stroke-linecap="round"
                     stroke-linejoin="round">
                    <rect x="3" y="5" width="18" height="16" rx="2"/>
                    <path d="M7 3v4M17 3v4M3 10h18"/>
                </svg>
            </div>

            <p class="text-sm font-semibold text-slate-700">
                Nenhum evento nos próximos 7 dias
            </p>

            <p class="mt-1 text-xs text-slate-400">
                Os eventos programados aparecerão aqui.
            </p>
        </div>
    @else
        {{-- Celular e tablet: cartões com campos identificados, sem rolagem horizontal. --}}
        <ul class="space-y-3 bg-slate-50 p-3 sm:p-4 xl:hidden">
            @foreach($proximos7 as $ev)
                <li class="min-w-0 rounded-xl border border-slate-200 bg-white p-4">
                    <div class="flex min-w-0 items-start gap-3">
                        <div aria-hidden="true" class="flex h-12 w-12 shrink-0 flex-col items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                            <strong class="text-lg leading-none">{{ $ev->dt_evento->format('d') }}</strong>
                            <span class="mt-1 text-[10px] font-semibold">{{ $ev->dt_evento->format('m/Y') }}</span>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="break-words text-sm font-bold leading-snug text-slate-900">
                                {{ $ev->evento }}
                            </h3>
                            <p class="mt-1 break-words text-sm text-slate-600">
                                {{ $ev->congregacao->nome }}
                            </p>
                        </div>
                    </div>

                    <dl class="mt-3 flex flex-wrap items-end justify-between gap-3 border-t border-slate-100 pt-3">
                        <div>
                            <dt class="text-xs font-medium text-slate-500">Data</dt>
                            <dd class="mt-1 text-sm font-semibold tabular-nums text-slate-700">
                                <time datetime="{{ $ev->dt_evento->format('Y-m-d') }}">{{ $ev->dt_evento->format('d/m/Y') }}</time>
                            </dd>
                        </div>
                        <div class="min-w-0">
                            <dt class="text-xs font-medium text-slate-500">Situação</dt>
                            <dd class="mt-1">
                                <span class="inline-block max-w-full break-words rounded-full px-3 py-1 text-xs font-semibold {{ $ev->situacao->cor() }}">
                                    {{ $ev->situacao->label() }}
                                </span>
                            </dd>
                        </div>
                    </dl>
                </li>
            @endforeach
        </ul>

        {{-- Desktop: tabela semântica com texto que quebra em nomes longos. --}}
        <div class="hidden max-w-full overflow-x-auto xl:block">
            <table aria-label="Eventos dos próximos 7 dias" class="w-full min-w-[580px] table-fixed text-left text-sm">
                <thead class="bg-slate-50 text-xs font-semibold text-slate-600">
                    <tr>
                        <th scope="col" class="w-[36%] px-4 py-3">Evento</th>
                        <th scope="col" class="w-[30%] px-4 py-3">Congregação</th>
                        <th scope="col" class="w-[17%] px-4 py-3">Data</th>
                        <th scope="col" class="w-[17%] px-4 py-3">Situação</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($proximos7 as $ev)
                        <tr class="align-middle transition-colors hover:bg-slate-50">
                            <th scope="row" class="break-words px-4 py-4 font-semibold text-slate-800">{{ $ev->evento }}</th>
                            <td class="break-words px-4 py-4 text-slate-600">{{ $ev->congregacao->nome }}</td>
                            <td class="px-4 py-4 text-slate-600">
                                <time class="whitespace-nowrap tabular-nums" datetime="{{ $ev->dt_evento->format('Y-m-d') }}">{{ $ev->dt_evento->format('d/m/Y') }}</time>
                            </td>
                            <td class="px-4 py-4">
                                <span class="inline-block max-w-full break-words rounded-full px-3 py-1 text-xs font-semibold {{ $ev->situacao->cor() }}">
                                    {{ $ev->situacao->label() }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>

{{-- Próximos eventos e congregações --}}
<section class="grid min-w-0 grid-cols-1 gap-4 sm:gap-6 2xl:grid-cols-3">

    {{-- Próximos eventos --}}
    <div class="adtc-card min-w-0 overflow-hidden 2xl:col-span-2">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 p-4 sm:p-6">
            <div>
                <h2 class="text-base font-bold text-slate-800">
                    Próximos eventos
                </h2>

                <p class="mt-1 text-xs text-slate-500">
                    Programação futura
                </p>
            </div>

            <a href="{{ route('eventos.index') }}"
               class="inline-flex min-h-[44px] shrink-0 items-center rounded-lg px-2 text-sm font-semibold text-blue-700 transition-colors hover:bg-blue-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-600">
                Ver todos
            </a>
        </div>

        @if($proximosEventos->isEmpty())
            <div class="px-4 py-10 text-center sm:px-6 sm:py-12">
                <p class="text-sm text-slate-500">
                    Nenhum evento futuro encontrado.
                </p>
            </div>
        @else
            <ul class="space-y-3 bg-slate-50 p-3 sm:p-4 xl:hidden">
                @foreach($proximosEventos as $ev)
                    <li class="min-w-0 rounded-xl border border-slate-200 bg-white p-4">
                        <h3 class="break-words text-sm font-bold leading-snug text-slate-900">{{ $ev->evento }}</h3>
                        <p class="mt-1 break-words text-sm text-slate-600">{{ $ev->congregacao->nome }}</p>
                        <div class="mt-3 flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 pt-3">
                            <span class="text-xs font-medium text-slate-500">Data</span>
                            <time class="rounded-lg bg-slate-100 px-3 py-1.5 text-sm font-semibold tabular-nums text-slate-700" datetime="{{ $ev->dt_evento->format('Y-m-d') }}">{{ $ev->dt_evento->format('d/m/Y') }}</time>
                        </div>
                    </li>
                @endforeach
            </ul>

            <div class="hidden max-w-full overflow-x-auto xl:block">
                <table aria-label="Próximos eventos" class="w-full min-w-[580px] table-fixed text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold text-slate-600">
                        <tr>
                            <th scope="col" class="w-[42%] px-4 py-3">Evento</th>
                            <th scope="col" class="w-[34%] px-4 py-3">Congregação</th>
                            <th scope="col" class="w-[24%] px-4 py-3">Data</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($proximosEventos as $ev)
                            <tr class="transition-colors hover:bg-slate-50">
                                <th scope="row" class="break-words px-4 py-4 font-semibold text-slate-800">{{ $ev->evento }}</th>
                                <td class="break-words px-4 py-4 text-slate-600">{{ $ev->congregacao->nome }}</td>
                                <td class="px-4 py-4 text-slate-600">
                                    <time class="whitespace-nowrap tabular-nums" datetime="{{ $ev->dt_evento->format('Y-m-d') }}">{{ $ev->dt_evento->format('d/m/Y') }}</time>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- Ranking de congregações --}}
    <div class="adtc-card min-w-0 overflow-hidden">
        <div class="border-b border-slate-100 p-4 sm:p-6">
            <h2 class="text-base font-bold text-slate-800">
                Top congregações
            </h2>

            <p class="mt-1 text-xs text-slate-500">
                Quantidade de eventos cadastrados
            </p>
        </div>

        @if($congregacoes->isEmpty())
            <div class="px-4 py-10 text-center sm:px-6 sm:py-12">
                <p class="text-sm text-slate-500">
                    Nenhuma congregação encontrada.
                </p>
            </div>
        @else
            <div class="space-y-5 p-4 sm:p-6">
                @foreach($congregacoes as $cong)
                    <div>
                        <div class="mb-2 flex items-center justify-between gap-3">
                            <span class="min-w-0 break-words text-sm font-semibold text-slate-700">
                                {{ $cong->nome }}
                            </span>

                            <span class="shrink-0 text-sm font-bold tabular-nums text-blue-700">
                                {{ $cong->eventos_count }}
                            </span>
                        </div>

                        <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                            <div
                                class="h-full rounded-full bg-blue-500 transition-all duration-700"
                                style="width: {{ $congregacoes->max('eventos_count') > 0
                                    ? round(($cong->eventos_count / $congregacoes->max('eventos_count')) * 100)
                                    : 0 }}%"
                            ></div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

</section>

</div>

@endsection