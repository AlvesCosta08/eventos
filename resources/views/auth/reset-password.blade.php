@extends('auth.password-layout')
@section('title', 'Redefinir senha')
@section('description', 'Escolha uma nova senha para acessar sua conta.')
@section('form')
    <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div>
            <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">E-mail cadastrado</label>
            <input id="email" name="email" type="email" value="{{ old('email', $email) }}" required autocomplete="email" maxlength="150" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm">
        </div>
        @include('auth.new-password-fields')
        <button type="submit" class="adtc-button-primary w-full justify-center">Redefinir senha</button>
        <a href="{{ route('password.request') }}" class="block text-sm font-semibold text-blue-600 hover:underline">Solicitar novo link</a>
    </form>
@endsection
