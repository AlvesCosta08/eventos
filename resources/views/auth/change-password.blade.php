@extends('layouts.app')
@section('title', 'Alterar minha senha')
@section('page_title', 'Alterar minha senha')
@section('content')
    <section class="adtc-card max-w-lg p-6">
        <h1 class="text-2xl font-extrabold text-slate-900">Alterar minha senha</h1>
        <p class="mt-2 mb-6 text-sm text-slate-500">Confirme sua senha atual. Após a alteração, entre novamente no sistema.</p>
        @include('auth.password-messages')
        <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
            @csrf
            @method('PUT')
            <div>
                <label for="current_password" class="mb-2 block text-sm font-semibold text-slate-700">Senha atual</label>
                <input id="current_password" name="current_password" type="password" required autocomplete="current-password" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm">
            </div>
            @include('auth.new-password-fields')
            <button type="submit" class="adtc-button-primary w-full justify-center">Salvar nova senha</button>
            <a href="{{ route('dashboard') }}" class="block text-center text-sm font-semibold text-slate-600">Cancelar</a>
        </form>
    </section>
@endsection
