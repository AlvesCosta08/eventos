@extends('auth.password-layout')
@section('title', 'Esqueci minha senha')
@section('description', 'Informe o e-mail da sua conta para receber um link de recuperação.')
@section('form')
    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf
        <div>
            <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">E-mail cadastrado</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" maxlength="150" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm">
        </div>
        <button type="submit" class="adtc-button-primary w-full justify-center">Enviar link de recuperação</button>
    </form>
@endsection
