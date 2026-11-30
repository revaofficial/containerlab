@extends('layouts.app')

@section('title', 'Реєстрація — ContainerLab')

@section('content')
<div class="max-w-md mx-auto bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8">
    <h1 class="text-2xl font-bold text-white mb-2">Реєстрація</h1>
    <p class="text-sm text-slate-400 mb-6">Створіть акаунт учасника для запису на воркшопи.</p>

    @if($errors->any())
        <div class="mb-5 p-3.5 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('register') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm text-slate-300 mb-1.5">Ім’я</label>
            <input type="text" name="name" value="{{ old('name') }}" required autofocus
                   class="w-full px-3.5 py-2 rounded-lg bg-slate-950 border border-slate-700 text-sm focus:border-sky-500 focus:outline-none">
        </div>

        <div>
            <label class="block text-sm text-slate-300 mb-1.5">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                   class="w-full px-3.5 py-2 rounded-lg bg-slate-950 border border-slate-700 text-sm focus:border-sky-500 focus:outline-none">
        </div>

        <div>
            <label class="block text-sm text-slate-300 mb-1.5">Пароль</label>
            <input type="password" name="password" required
                   class="w-full px-3.5 py-2 rounded-lg bg-slate-950 border border-slate-700 text-sm focus:border-sky-500 focus:outline-none">
        </div>

        <div>
            <label class="block text-sm text-slate-300 mb-1.5">Підтвердження пароля</label>
            <input type="password" name="password_confirmation" required
                   class="w-full px-3.5 py-2 rounded-lg bg-slate-950 border border-slate-700 text-sm focus:border-sky-500 focus:outline-none">
        </div>

        <button type="submit" class="w-full py-2.5 rounded-lg bg-sky-500 hover:bg-sky-400 text-slate-950 font-semibold text-sm transition">
            Створити акаунт
        </button>
    </form>

    <p class="mt-5 text-center text-xs text-slate-400">
        Вже є акаунт?
        <a href="{{ route('login') }}" class="text-sky-400 hover:underline">Увійти</a>
    </p>
</div>
@endsection