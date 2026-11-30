@extends('layouts.app')

@section('title', 'Вхід — ContainerLab')

@section('content')
<div class="max-w-md mx-auto bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8">
    <h1 class="text-2xl font-bold text-white mb-2">Вхід в акаунт</h1>
    <p class="text-sm text-slate-400 mb-6">Увійдіть, щоб записуватися на воркшопи або відкрити адмін-панель.</p>

    @if($errors->any())
        <div class="mb-5 p-3.5 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm text-slate-300 mb-1.5">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus
                   class="w-full px-3.5 py-2 rounded-lg bg-slate-950 border border-slate-700 text-sm focus:border-sky-500 focus:outline-none">
        </div>

        <div>
            <label class="block text-sm text-slate-300 mb-1.5">Пароль</label>
            <input type="password" name="password" required
                   class="w-full px-3.5 py-2 rounded-lg bg-slate-950 border border-slate-700 text-sm focus:border-sky-500 focus:outline-none">
        </div>

        <label class="flex items-center gap-2 text-xs text-slate-400">
            <input type="checkbox" name="remember" class="rounded bg-slate-950 border-slate-700">
            Запам’ятати мене
        </label>

        <button type="submit" class="w-full py-2.5 rounded-lg bg-sky-500 hover:bg-sky-400 text-slate-950 font-semibold text-sm transition">
            Увійти
        </button>
    </form>

    <p class="mt-5 text-center text-xs text-slate-400">
        Немає акаунту?
        <a href="{{ route('register') }}" class="text-sky-400 hover:underline">Зареєструватися</a>
    </p>
</div>
@endsection